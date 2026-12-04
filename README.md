
# 💼 Job Genie

A complete Job Portal web application where Job Seekers can find jobs, apply online, build CVs, and Employers can post jobs and manage applicants.

Built with **PHP, MySQL, HTML, CSS, JavaScript, Bootstrap**.

## ✨ Features

### For Job Seekers
- Create account & login
- Browse jobs by category / search
- Apply for jobs in one click
- Build profile: Education, Experience, Training, Attachments
- Auto-generate CV / Resume (PDF)
- View applied jobs status

### For Employers
- Create company profile
- Post new jobs, Edit / Delete jobs
- View applicants for each job
- View applicant CV & attachments

### For Admin
- Manage Users, Employers, Job Seekers
- Manage Jobs & Job Applications
- Approve / Manage listings

## 🛠️ Tech Stack
- **Frontend:** HTML, CSS, Bootstrap, JavaScript, jQuery
- **Backend:** PHP
- **Database:** MySQL
- **PDF Viewer:** ViewerJS / PDF.js
- **CV Generator:** FPDF

## 🚀 How To Run Locally

### 1. Requirements
- XAMPP / WAMP / Laragon (PHP + MySQL)
- Browser

2. Start *Apache* and *MySQL* in XAMPP
3. Open *phpMyAdmin* -> Create DB `job_genie`
4. Import `database/job_genie.sql` (or `job.sql` / `jobgenie_tables.sql`)
5. Check DB config in `System/constants/db_config.php` and `database/connection.php`
$host = "localhost";
$user = "root";
$pass = "";
$db   = "job_genie";
### 3. Run
Open in browser:
http://localhost/job-genie/System/
Admin panel:
http://localhost/job-genie/admin/
