<?php
// app/controllers/OAuthController.php
declare(strict_types=1);

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/auth.php';

// Autoload các SDK của Google / Facebook (cài qua Composer)
require_once __DIR__ . '/../../vendor/autoload.php';

use Google\Client as GoogleClient;
use Google\Service\Oauth2 as GoogleOauth2;
use Facebook\Facebook;

class OAuthController {
	/**
	 * Bắt đầu OAuth login với provider = google / facebook
	 * Route: /oauth_start?provider=google hoặc /oauth_start?provider=facebook
	 */
	public function start(): void {
		$provider = $_GET['provider'] ?? '';

		if (!in_array($provider, ['google', 'facebook'], true)) {
			http_response_code(400);
			echo 'Unknown provider';
			return;
		}

		// Đảm bảo session đã chạy (config.php đã start, nhưng gọi lại cũng không sao)
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		// Tạo state chống CSRF (dùng cho Google, Facebook SDK tự xử lý riêng)
		$_SESSION['oauth_state'] = bin2hex(random_bytes(16));

		$scheme       = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
		$host         = $_SERVER['HTTP_HOST'] ?? 'localhost';
		$redirectBase = $scheme . '://' . $host . rtrim(BASE_URL, '/');

		if ($provider === 'google') {
			$client = new GoogleClient();
			$client->setClientId(GOOGLE_CLIENT_ID);
			$client->setClientSecret(GOOGLE_CLIENT_SECRET);
			$client->setRedirectUri($redirectBase . '/oauth_callback?provider=google');
			$client->setAccessType('offline');
			$client->addScope(['email', 'profile']);

			$authUrl = $client->createAuthUrl();

			// Google SDK không tự attach state, ta nối thêm
			$sep     = (strpos($authUrl, '?') === false) ? '?' : '&';
			$authUrl = $authUrl . $sep . 'state=' . urlencode($_SESSION['oauth_state']);

			header('Location: ' . $authUrl);
			exit;
		}

		if ($provider === 'facebook') {
			$fb = new Facebook([
				'app_id'                => FACEBOOK_APP_ID,
				'app_secret'            => FACEBOOK_APP_SECRET,
				'default_graph_version' => 'v19.0',
			]);

			$helper     = $fb->getRedirectLoginHelper();
			$redirect   = $redirectBase . '/oauth_callback?provider=facebook';
			$permissions = ['email']; // yêu cầu email

			// Facebook tự quản lý state trong session
			$loginUrl = $helper->getLoginUrl($redirect, $permissions);

			header('Location: ' . $loginUrl);
			exit;
		}
	}

	/**
	 * Callback sau khi login OAuth
	 * Route: /oauth_callback?provider=google|facebook
	 */
	public function callback(): void {
		// Google đôi khi không trả provider nếu không gắn trong redirectUri, nên mình ưu tiên query provider
		$provider = $_GET['provider'] ?? $_GET['scope'] ?? '';

		if (!$provider && isset($_GET['state'], $_GET['code'])) {
			// fallback: nếu có state + code mà không có provider, nhiều khả năng là Google
			$provider = 'google';
		}

		if (!in_array($provider, ['google', 'facebook'], true)) {
			http_response_code(400);
			echo 'Unknown provider';
			return;
		}

		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$scheme       = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
		$host         = $_SERVER['HTTP_HOST'] ?? 'localhost';
		$redirectBase = $scheme . '://' . $host . rtrim(BASE_URL, '/');

		try {
			if ($provider === 'google') {
				if (empty($_GET['code'])) {
					throw new \RuntimeException('Missing authorization code.');
				}

				$client = new GoogleClient();
				$client->setClientId(GOOGLE_CLIENT_ID);
				$client->setClientSecret(GOOGLE_CLIENT_SECRET);
				$client->setRedirectUri($redirectBase . '/oauth_callback?provider=google');

				// Đổi code -> access token
				$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

				if (isset($token['error'])) {
					// Ghi log cho dev nếu cần
					error_log('Google OAuth token error: ' . $token['error']);
					header('Location: ' . BASE_URL . 'login?oauth=failed');
					exit;
				}

				$client->setAccessToken($token['access_token'] ?? '');

				// Lấy profile user
				$oauth2 = new GoogleOauth2($client);
				$info   = $oauth2->userinfo->get();

				$googleId = $info->id ?? '';
				$email    = $info->email ?? '';
				$name     = $info->name ?? ($info->givenName ?? 'User');

				if (!$googleId || !$email) {
					throw new \RuntimeException('Missing Google profile data');
				}

				// Ghi/ghép user trong DB (role_id mặc định 4: candidate)
				$uid = upsert_oauth_user('google', $googleId, $email, $name);
				$_SESSION['uid'] = $uid;

				// Cập nhật avatar nếu có
				if (!empty($info->picture)) {
					$stmt = db()->prepare('UPDATE users SET image_url = ? WHERE id = ?');
					$stmt->execute([$info->picture, $uid]);
				}

				header('Location: ' . BASE_URL);
				exit;
			}

			if ($provider === 'facebook') {
				$fb = new Facebook([
					'app_id'                => FACEBOOK_APP_ID,
					'app_secret'            => FACEBOOK_APP_SECRET,
					'default_graph_version' => 'v19.0',
				]);

				$helper = $fb->getRedirectLoginHelper();

				// Đổi code -> access token
				$accessToken = $helper->getAccessToken();
				if (!$accessToken) {
					throw new \RuntimeException('Facebook access token missing');
				}

				// Lấy profile cơ bản
				$response  = $fb->get('/me?fields=id,name,email', $accessToken);
				$graphUser = $response->getGraphUser();

				$fbId  = $graphUser->getId();
				$name  = $graphUser->getName() ?? 'User';
				$email = $graphUser->getField('email') ?? '';

				// Nếu user ẩn email trên Facebook → chế email giả để map
				if (!$email) $email = $fbId.'@facebook.local';
				else $email = $email . '@facebook.local';

				// Lấy avatar (nếu có)
				$respPic = $fb->get('/me/picture?redirect=false&width=240&height=240', $accessToken);
				$picBody = $respPic->getDecodedBody();
				$picUrl  = $picBody['data']['url'] ?? null;

				// Upsert user; nếu email đã tồn tại, auth.php sẽ map provider vào user đó
				$uid = upsert_oauth_user('facebook', $fbId, $email, $name);
				$_SESSION['uid'] = $uid;

				if ($picUrl) {
					$stmt = db()->prepare('UPDATE users SET image_url = ? WHERE id = ?');
					$stmt->execute([$picUrl, $uid]);
				}

				header('Location: ' . BASE_URL);
				exit;
			}
		} catch (\Throwable $e) {
			// Ghi log cho dev
			error_log('OAuth callback failed: ' . $e->getMessage());
			header('Location: ' . BASE_URL . 'login?oauth=failed');
			exit;
		}
	}
}
