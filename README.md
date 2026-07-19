# University Course Equivalency System

A web-based system designed to automate and simplify the university course equivalency process. The system allows academic staff to submit course equivalency requests, upload academic transcripts, and manage the evaluation process through an intelligent workflow.

The system uses Artificial Intelligence to analyze uploaded transcripts, extract course information, credits, and grades, then compare extracted courses with the university's study plans to assist administrators in making equivalency decisions.

## Main Features

- User authentication and role-based access control.
- Two user roles:
  - **Admin:** Manages requests, study plans, and equivalency decisions.
  - **Editor:** Creates equivalency requests and submits student academic documents.
- Submit student transfer/equivalency requests with:
  - Student information.
  - Previous university details.
  - Previous major and college.
  - Target college and major.
  - Academic transcript upload.
- AI-powered transcript analysis:
  - Extracts courses, credit hours, grades, and academic information from PDF or image files.
  - Stores extracted courses for further processing.
- Study plan management:
  - Manage colleges, majors, and required courses.
- Course equivalency comparison:
  - Compare extracted student courses with university courses.
  - Generate similarity suggestions using AI.
  - Allow administrators to approve or reject equivalencies.
- Request tracking with different statuses:
  - Pending
  - Processing
  - Completed
  - Rejected

## Technologies Used

- Laravel 13
- Laravel Fortify Authentication
- MySQL Database
- Blade Templates
- Tailwind CSS
- OpenAI API Integration
- Eloquent ORM

## Project Goal

The goal of this project is to reduce manual effort in university transfer and course equivalency processes by combining structured academic data management with AI-assisted document analysis and course matching.
