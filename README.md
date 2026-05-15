# AI Exam Performance Dashboard Analysis System

A complete PHP + MySQL web application for analyzing student academic performance with AI-powered insights, leaderboards, comparisons and downloadable reports.

## Tech Stack
- HTML5, CSS3, JavaScript (vanilla)
- Chart.js for visualizations
- PHP 7.4+ / 8.x
- MySQL / MariaDB
- XAMPP (Apache + MySQL)

## Features
- Two login modules (Student, Staff) + Signup + Forgot Password
- Staff: classroom management, subject management, student CRUD, Excel/CSV bulk upload, manual mark entry, analytics dashboard, notifications
- Student: personal dashboard, AI insights (strengths/weaknesses), comparison vs class & topper, leaderboard, downloadable HTML/PDF report
- Performance prediction (At Risk / On Track / High Performer)
- Dark mode, mobile responsive
- Secure: bcrypt password hashing, prepared statements, session management

## Setup (XAMPP)

1. **Copy the project**
   - Extract this ZIP into `C:\xampp\htdocs\` so the path is `C:\xampp\htdocs\exam-dashboard\`

2. **Start XAMPP**
   - Start **Apache** and **MySQL** from the XAMPP control panel.

3. **Import the database**
   - Open http://localhost/phpmyadmin
   - Click **Import** tab → choose `database/exam_dashboard.sql` → **Go**
   - This auto-creates the `exam_dashboard` database with demo data.

4. **Verify config**
   - Open `config.php` — defaults are `host=localhost, user=root, password=(empty), db=exam_dashboard`. Change if your XAMPP MySQL has a password.

5. **Open the app**
   - Visit http://localhost/exam-dashboard/

## Default Demo Credentials

| Role    | Login                  | Password    |
|---------|------------------------|-------------|
| Staff   | `admin@college.com`    | `admin123`  |
| Student | `23CS001`              | `student123`|

Other demo students: `23CS002` … `23CS005` (same password).

## Excel/CSV Upload Format

The first row is the header. Required columns:
```
Register No, Student Name, <Subject Name 1>, <Subject Name 2>, ...
```
Subject names must match the names in the **Subjects** table for that classroom. A sample template is at `uploads/sample_marks.csv` and downloadable from the upload page. Both `.xlsx` and `.csv` are supported.

## Folder Structure
```
exam-dashboard/
├── assets/
├── css/style.css
├── js/app.js
├── database/exam_dashboard.sql
├── includes/         (header, sidebar, AI engine, XLSX reader)
├── staff/            (all staff pages)
├── student/          (all student pages)
├── uploads/          (uploaded files + sample CSV)
├── config.php
├── index.php         (login)
├── signup.php
├── forgot.php
├── logout.php
└── README.md
```

## Notes
- Reports can be downloaded as HTML and printed/saved as PDF directly from the browser (Ctrl+P → Save as PDF).
- The "AI" engine is a transparent rule-based analyzer that scores subjects, ranks strengths/weaknesses, and produces personalized study tips and a performance forecast.
