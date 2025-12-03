# Maiko Job Posting Website

A simple job posting and job-seeking platform built with **pure PHP (no framework)**.  
This project is developed for educational purposes as a group assignment.


## Technologies Used

- **Backend:** PHP (Native, no framework)
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL
- **Local Development Server:** PHP built-in server (`php -S`)

## Setup Instructions

Follow the steps below to run the project on your local machine:

### 1. Clone the Repository

```bash
git clone https://github.com/DangBuiVT/Group_assignment_job-posting-website.git
cd Group_assignment_job-posting-website
```

### 2. Setup the Database

Create a new MySQL database (example name: job_posting)

Import the SQL files located in the database/ folder:

```bash
mysql -u root -p job_posting < database/schema.sql
mysql -u root -p job_posting < database/seed.sql
```

You may also import them using phpMyAdmin or any MySQL GUI tool.

Make sure both schema.sql (database structure)
and seed.sql (sample data) are imported successfully.

### 3. Start the Local Development Server
```bash
php -S localhost:8000
```

### 4. Access the Website

Open your browser and visit:

```bash
http://localhost:8000/
```

If everything is set up correctly, the site will run immediately.
