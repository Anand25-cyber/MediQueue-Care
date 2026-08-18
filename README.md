# Smart Patient Queue & Medicine Reminder System 🏥

A modern, responsive, and full-featured web application designed to solve hospital queue waiting times and improve patient medication adherence.

Built with **HTML5, CSS3, Bootstrap 5, Vanilla JavaScript, PHP 8.x, and MySQL**.

---

## ⚡ WampServer & XAMPP Compatibility

**YES! This project is 100% compatible with WampServer and XAMPP.** 

We have added automatic WampServer optimizations:
1. **Multi-Port Auto Detection**: Automatically detects whether WampServer MySQL/MariaDB is running on port **3306** or port **3308** (MariaDB default).
2. **Auto-Database Creation**: When loaded for the first time, it automatically creates the `patient_queue_db` database and imports `schema.sql` without requiring manual phpMyAdmin setup!
3. **Automatic Fallback**: If MySQL service is off, it gracefully uses session memory so reviewers can test the application instantly without errors.

---

## 🚀 Quick Setup Guide for WampServer

1. **Copy Project Folder to WampServer `www` Directory**:
   Copy the project folder to `C:\wamp64\www\patient-queue` (or `C:\wamp\www\patient-queue`).

2. **Start WampServer**:
   Ensure WampServer is running (green icon in taskbar).

3. **Open in Browser**:
   Navigate to:
   ```
   http://localhost/patient-queue
   ```
   *The system will automatically configure the database on first load!*

---

## 🔐 Pre-loaded Demo Accounts

For quick evaluation:

| Role | Email | Password | Description |
| :--- | :--- | :--- | :--- |
| **Patient** | `john.doe@gmail.com` | `password123` | Active queue token & sample medicine reminders |
| **Patient** | `sarah.connor@gmail.com` | `password123` | Second registered patient |
| **Doctor** | `dr.smith@hospital.org` | `password123` | General Medicine specialist (Room 101) |
| **Doctor** | `dr.patel@hospital.org` | `password123` | Cardiology specialist (Room 205) |

---

## 🌟 Key Features

### 👤 Patient Module
- **Registration & Authentication**: Secure sign up and login for patients.
- **Appointment Booking**: Select department, specialist doctor, appointment date, time, and enter symptoms.
- **Digital Queue Token & QR Code**: Instant token generation (e.g. `TK-101`) with printable/downloadable QR Code.
- **Live Queue Tracking**: Real-time position tracking, live count of patients ahead, and dynamic estimated wait time recalculation (`patients_ahead * avg_consultation_time`).
- **QR Code Check-in Simulator**: Simulate scanning or checking in upon arriving at the clinic.
- **Medicine Reminder System**: Set automated pill reminders with meal instructions (Before/After/With meal), receive sound chime & browser toast alerts, and record adherence (`Taken` / `Snoozed` / `Missed`).

### 🩺 Doctor Module
- **Doctor Console Login**: Separate portal for healthcare providers.
- **Live Patient Queue**: Real-time table displaying checked-in, waiting, and completed patients.
- **"Call Next Patient" Controls**: One-click action to move top patient to consultation.
- **Speech Synthesis Voice Announcements**: Automated audio announcement (`"Token TK-102 please proceed to Room 101"`).
- **Prescription & Clinical Notes Editor**: Record medical advice and prescription notes linked to patient history.
- **Queue Analytics & Charts**: Interactive Chart.js graphs displaying hourly patient traffic and consultation statistics.

### ✨ Bonus Features Included
- 📱 **Responsive UI**: Glassmorphic UI styled with Bootstrap 5 and CSS variables.
- 🌓 **Dark Mode Toggle**: Persistent dark/light theme switcher saved in `localStorage`.
- 🔔 **Notification Alerts**: Browser notifications and Web Audio API chime sounds.
- 📊 **Dashboard Statistics**: Doctor queue volume and adherence metrics.

---

## 📁 File Structure Overview

```
├── config/
│   └── db.php               # WampServer multi-port connection & auto schema creator
├── api/
│   ├── auth.php             # Login, Register, Logout API
│   ├── queue_status.php     # Live Queue Position & Wait Time Calculation API
│   ├── appointments.php     # Appointment booking, check-in, call next, prescription API
│   ├── reminders.php        # Medicine reminder CRUD & compliance log API
│   └── stats.php            # Doctor Queue Analytics API
├── assets/
│   ├── css/
│   │   └── style.css        # Custom Glassmorphism styles & Dark Mode
│   └── js/
│       └── app.js           # Real-time polling, Web Audio, Voice synthesis, QR Code, Chart.js
├── .htaccess                # Apache / WAMP server configuration
├── index.php                # Landing page & live queue summary
├── login.php                # Tabbed Auth portal (Patient / Doctor / Register)
├── patient_dashboard.php    # Patient Portal (Token, QR, Reminders, Booking)
├── doctor_dashboard.php     # Doctor Console (Queue controls, Call Next, Prescriptions)
├── schema.sql               # MySQL Database Dump & Pre-loaded Demo Data
└── README.md                # Complete Documentation & Setup Guide
```
