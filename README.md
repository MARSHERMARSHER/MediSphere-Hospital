# 🏥 MediSphere Hospital Management System

A comprehensive Hospital Management System developed using Laravel to streamline healthcare operations including patient management, doctor management, appointment scheduling, and role-based access control.

## 📋 Project Overview

MediSphere Hospital Management System is designed to help healthcare facilities efficiently manage daily operations through a centralized web-based platform. The system improves administrative workflow, patient record management, and appointment scheduling while maintaining data integrity and security.

## ✨ Features

### 👨‍⚕️ Doctor Management
- Add new doctors
- Update doctor information
- View doctor profiles
- Delete doctor records

### 🧑‍🤝‍🧑 Patient Management
- Register patients
- Update patient information
- View patient details
- Manage patient records

### 📅 Appointment Management
- Create appointments
- View scheduled appointments
- Manage appointment records
- Link patients with doctors

### 🔐 Authentication & Authorization
- User registration
- Secure login and logout
- Password management
- Email verification
- Role-based access control

### 📊 Dashboard
- Centralized administration dashboard
- Quick access to system modules
- User-specific functionality

---

## 🛠️ Technologies Used

### Backend
- Laravel
- PHP

### Frontend
- Blade Templates
- Tailwind CSS
- JavaScript

### Database
- MySQL

### Version Control
- Git
- GitHub

---

## 📂 Project Structure

```text
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
tests/
```

---

## 🚀 Installation Guide

### Prerequisites

Ensure you have:

- PHP 8+
- Composer
- MySQL
- Node.js
- Git

### Clone the Repository

```bash
git clone https://github.com/MARSHERMARSHER/MediSphere-Hospital.git
```

### Navigate into the Project

```bash
cd MediSphere-Hospital
```

### Install PHP Dependencies

```bash
composer install
```

### Install Frontend Dependencies

```bash
npm install
```

### Configure Environment

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Configure Database

Update the `.env` file with your MySQL credentials:

```env
DB_DATABASE=medisphere
DB_USERNAME=root
DB_PASSWORD=
```

### Run Migrations

```bash
php artisan migrate
```

### Start Development Server

```bash
php artisan serve
```

Visit:

```text
http://127.0.0.1:8000
```

---

## 📸 System Screenshots

### Dashboard
![Dashboard Screenshot](docs/screenshots/dashboard.png)

### Patients Module
![Patients Screenshot](docs/screenshots/patients.png)

### Doctors Module
![Doctors Screenshot](docs/screenshots/doctors.png)

### Appointments Module
![Appointments Screenshot](docs/screenshots/appointments.png)

---

## 🔒 Security Features

- Authentication
- Authorization
- CSRF Protection
- Password Hashing
- Input Validation
- Middleware Protection

---

## 🎯 Learning Outcomes

Through this project, I gained practical experience in:

- Laravel Framework Development
- MVC Architecture
- CRUD Operations
- Authentication Systems
- Database Design
- Git Version Control
- GitHub Collaboration
- Healthcare Information Systems

---

## 👨‍💻 Developer

**Joseph Macharia Njuguna (Marsher)**

- ICT Professional
- Data Analytics Enthusiast
- Laravel Developer

GitHub:
https://github.com/MARSHERMARSHER

---

## 📜 License

This project is developed for educational and portfolio purposes.
