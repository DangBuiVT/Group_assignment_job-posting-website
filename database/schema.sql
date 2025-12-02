CREATE SCHEMA IF NOT EXISTS job_posting;

USE job_posting;

CREATE TABLE IF NOT EXISTS roles (
	id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name              VARCHAR(15)  NOT NULL UNIQUE, -- 'admin','staff','employer','candidate'
	permissions       VARCHAR(100) NULL,
	created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
	id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name              VARCHAR(50)      NOT NULL,
	email             VARCHAR(70)      NOT NULL UNIQUE,
	password_hash     VARCHAR(70)      DEFAULT NULL,
	provider ENUM('google', 'facebook') DEFAULT NULL,
	provider_id VARCHAR(255) DEFAULT NULL,
	reset_token VARCHAR(255) DEFAULT NULL,
	reset_expires DATETIME DEFAULT NULL,
	role_id           BIGINT UNSIGNED   NOT NULL DEFAULT 4,         -- FK -> roles.id
	is_active         TINYINT(1)        NOT NULL DEFAULT 1,
	last_login_at     DATETIME          NULL,
	image_url         VARCHAR(1024)     DEFAULT "https://cdn-icons-png.flaticon.com/512/149/149071.png",
	degree            VARCHAR(50)       NULL,
	bio               TEXT              NULL,
	created_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
	updated_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_users_role_id FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS employers (
	id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	user_id           BIGINT UNSIGNED   NOT NULL,         -- FK -> users.id
	slug              VARCHAR(180)      NOT NULL UNIQUE,
	company_name      VARCHAR(255)      NOT NULL,
	contact_person    VARCHAR(150)      NOT NULL,
	contact_email     VARCHAR(255)      NOT NULL,
	contact_phone     VARCHAR(50)       NULL,
	logo_url          VARCHAR(1024)      NULL DEFAULT "https://cdn-icons-png.flaticon.com/512/8015/8015003.png",
	website_url       VARCHAR(1024)      NULL,
	description       TEXT              NULL,
	created_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
	updated_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_employers_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS job_categories (
	id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name              VARCHAR(150)      NOT NULL UNIQUE,
	slug              VARCHAR(180)      NOT NULL UNIQUE,
	created_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
	updated_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jobs (
	id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	employer_id       BIGINT UNSIGNED   NOT NULL,         -- FK -> employers.id
	category_id       BIGINT UNSIGNED   NOT NULL,         -- FK -> job_categories.id
	slug              VARCHAR(180)      NOT NULL UNIQUE,
	title             VARCHAR(255)      NOT NULL,
	location          VARCHAR(255)      NOT NULL,         -- city/address
	description       TEXT        NOT NULL,         -- duties, responsibilities
	requirements      TEXT        NULL,             -- degree, skills, years of exp...
	salary            DECIMAL(12,2) UNSIGNED NULL,        -- optional
	deadline          DATE              NULL,             -- application deadline
	status            ENUM('draft','pending','approved','rejected','inactive') NOT NULL DEFAULT 'pending',
	published_at      DATETIME          NULL,             -- khi approved & hiển thị
	created_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
	updated_at        DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_jobs_employer_id  FOREIGN KEY (employer_id) REFERENCES employers(id)     ON DELETE CASCADE ON UPDATE CASCADE,
	CONSTRAINT fk_jobs_category_id  FOREIGN KEY (category_id)  REFERENCES job_categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS staff_actions (
	id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	staff_id          BIGINT UNSIGNED   NOT NULL,         -- FK -> users.id (role = admin/staff)
	job_id            BIGINT UNSIGNED   NOT NULL,         -- FK -> jobs.id
	action_type       ENUM('approve','reject','deactivate','reactivate', 'edit') NOT NULL,
	action_date       DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_staff_actions_staff_id FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
	CONSTRAINT fk_staff_actions_job_id   FOREIGN KEY (job_id)   REFERENCES jobs(id)  ON DELETE CASCADE  ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS feedbacks (
	id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(255) NOT NULL,
	email VARCHAR(255) NOT NULL,
	subject VARCHAR(255) NOT NULL,
	message TEXT NOT NULL
);
