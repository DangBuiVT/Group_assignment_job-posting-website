<?php
session_start();

require_once '../config/config.php';
require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/LoginController.php';
require_once '../app/controllers/RegisterController.php';
require_once '../app/controllers/LogoutController.php';
require_once '../app/controllers/JobController.php';
require_once '../app/controllers/EmployerController.php';
require_once '../app/controllers/PostJobController.php';
require_once '../app/controllers/EmployerJobController.php';
require_once '../app/controllers/EmployerEditController.php';
require_once '../app/controllers/StaffController.php';
require_once '../app/controllers/AdminController.php';
require_once '../app/controllers/AdminJobCategoriesController.php';
require_once '../app/controllers/AdminJobsController.php';
require_once '../app/controllers/StaffJobsController.php';
require_once '../app/controllers/StaffFeedbacksController.php';
require_once '../app/controllers/ContactController.php';
require_once '../app/controllers/JobDetailController.php';
require_once '../app/controllers/EmployerDetailController.php';
require_once '../app/controllers/ProfileController.php';
require_once '../app/controllers/EditCompanyController.php';
require_once '../app/controllers/OAuthController.php';
require_once '../app/controllers/AboutController.php';
require_once '../app/controllers/TermsController.php';
require_once '../app/controllers/PrivacyController.php';
require_once '../app/controllers/NotFoundController.php';
require_once '../app/controllers/ForgotController.php';
require_once '../app/controllers/ResetPasswordController.php';

$request = $_SERVER['REQUEST_URI'];
$request = parse_url($request, PHP_URL_PATH) ?? '/';
$request = rtrim($request, '/') ?: '/';

switch ($request) {
	case '/':
		$controller = new HomeController();
		$controller->index();
		break;

	case '/login':
		$controller = new LoginController();
		$controller->index();
		break;

	case '/register':
		$controller = new RegisterController();
		$controller->index();
		break;

	case '/logout':
		$controller = new LogoutController();
		$controller->index();
		break;

	case '/jobs':
		$controller = new JobController();
		$controller->index();
		break;

	case '/employer':
		$controller = new EmployerController();
		$controller->index();
		break;

	case '/post-job':
		$controller = new PostJobController();
		$controller->index();
		break;

	case '/employer-jobs':
		$controller = new EmployerJobController();
		$controller->index();
		break;

	case '/employer-jobs-delete':
		$controller = new EmployerJobController();
		$controller->delete();
		break;

	case '/employer-edit':
		$controller = new EmployerEditController();
		$controller->index();
		break;

	case '/staff':
		$controller = new StaffController();
		$controller->index();
		break;

	case '/staff-approve-job':
		$controller = new StaffController();
		$controller->approveJob();
		break;

	case '/staff-reject-job':
		$controller = new StaffController();
		$controller->rejectJob();
		break;

	case '/admin':
		$controller = new AdminController();
		$controller->index();
		break;

	case '/admin-job-categories':
		$controller = new AdminJobCategoriesController();
		$controller->index();
		break;

	case '/admin-job-categories-create':
		$controller = new AdminJobCategoriesController();
		$controller->create();
		break;

	case '/admin-job-categories-delete':
		$controller = new AdminJobCategoriesController();
		$controller->delete();
		break;

	// optional
	case '/admin-job-categories-edit':
		$controller = new AdminJobCategoriesController();
		$controller->edit();
		break;

	case '/admin-job-categories-update':
		$controller = new AdminJobCategoriesController();
		$controller->update();
		break;

	case '/admin-jobs':
		$controller = new AdminJobsController();
		$controller->index();
		break;

	case '/admin-jobs-status':
		$controller = new AdminJobsController();
		$controller->updateStatus();
		break;

	case '/staff-jobs':
		$controller = new StaffJobsController();
		$controller->index();
		break;

	case '/staff-jobs-edit':
		$controller = new StaffJobsController();
		$controller->edit();
		break;

	case '/staff-feedbacks':
		$controller = new StaffFeedbacksController();
		$controller->index();
		break;

	case '/staff-feedbacks-detail':
		$controller = new StaffFeedbacksController();
		$controller->detail();
		break;

	case '/contact':
		$controller = new ContactController();
		$controller->index();
		break;

	case '/job-detail':
		$controller = new JobDetailController();
		$controller->index();
		break;

	case '/employer-detail':
		$controller = new EmployerDetailController();
		$controller->index();
		break;

	case '/profile':
		$controller = new ProfileController();
		$controller->index();
		break;

	case '/edit-company':
		$controller = new EditCompanyController();
		$controller->index();
		break;

	case '/oauth_start':
		$controller = new OAuthController();
		$controller->start();
		break;

	case '/oauth_callback':
		$controller = new OAuthController();
		$controller->callback();
		break;

	case '/about':
		$controller = new AboutController();
		$controller->index();
		break;

	case '/terms':
		$controller = new TermsController();
		$controller->index();
		break;

	case '/privacy':
		$controller = new PrivacyController();
		$controller->index();
		break;

	case '/not-found':
		$controller = new NotFoundController();
		$controller->index();
		break;

	case '/forgot':
		$controller = new ForgotController();
		$controller->index();
		break;

	case '/reset-password':
		$controller = new ResetPasswordController();
		$controller->index();
		break;
	
	default:
		$controller = new NotFoundController();
		$controller->index();
		break;
}
?>
