# Student Attendance Tracker
Application for tracking student attendance with daily marking and reporting features.

## Features
- Add, view, and delete students
- Mark daily attendance (Present/Absent)
- View attendance report for each student by date
- Filter attendance reports by date range
- Prevent duplicate attendance entries for the same student on the same date

## Project Setup Steps
1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure your database settings
4. Run `php artisan key:generate`
5. Run `php artisan migrate` to create the database tables
6. Run `php artisan serve` to start the development server

## Routes and Purpose

| Method | URI | Action | Purpose |
|--------|-----|--------|---------|
| GET | / | Welcome | Display welcome page |
| GET | /students | StudentController@index | List all students |
| POST | /students | StudentController@store | Create a new student |
| DELETE | /students/{student} | StudentController@destroy | Delete a student |
| GET | /attendance/today | AttendanceController@today | Show today's attendance form |
| POST | /attendance/today | AttendanceController@storeToday | Save today's attendance |
| GET | /attendance/{student} | AttendanceController@show | Show attendance report for a student |

## Validations
- Student name must be at least 3 characters
- Roll number must be unique
- Attendance cannot be marked twice for the same student on the same date

## Assumptions
- The system assumes one attendance record per student per day
- Attendance is marked for all students at once for a given day
- Date filtering in reports uses the server's current timezone

## Known Bugs
None at this time.
