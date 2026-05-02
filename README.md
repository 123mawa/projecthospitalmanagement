# 🏥 ABC Hospital Management System

A complete Hospital Management System built with PHP, MySQL, and vanilla JavaScript. Manage patients, doctors, appointments, prescriptions, medicine orders, and lab reports.

---

## 📋 Table of Contents
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation](#installation)
- [User Roles](#user-roles)
- [System Features](#system-features)
- [Database Structure](#database-structure)
- [API Endpoints](#api-endpoints)
- [Troubleshooting](#troubleshooting)

---

## ✨ Features

### 👨‍⚕️ For Doctors
- ✅ Self-registration (awaits admin approval)
- ✅ View appointment requests from patients
- ✅ Accept/Reject appointments
- ✅ Create prescriptions with medicines
- ✅ View patient history
- ✅ Receive notifications

### 👤 For Patients
- ✅ Self-registration
- ✅ Book appointments with doctors
- ✅ View appointment status
- ✅ View prescriptions
- ✅ Order medicines from prescriptions (Cash on Delivery)
- ✅ Download lab reports
- ✅ Payment option for completed appointments (৳1,000 fixed fee)
- ✅ Receive notifications

### 👨‍💼 For Admin
- ✅ Approve/Reject doctor registrations
- ✅ Manage up to 5 shops/pharmacies
- ✅ Manage medicine inventory
- ✅ Upload lab reports for patients
- ✅ View all doctors and patients
- ✅ Monitor appointments and orders

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.2
- **Database:** MySQL (via XAMPP)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Server:** Apache (XAMPP)
- **Architecture:** REST API

---

## 📦 Installation

### Prerequisites
- XAMPP installed (Apache + MySQL + PHP 8.2)
- Web browser (Chrome, Firefox, Edge)
- Text editor (VS Code recommended)

### Step 1: Setup Files
1. Copy the `Hospital` folder to `D:\xampp\htdocs\`
2. Full path should be: `D:\xampp\htdocs\Hospital\`

### Step 2: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** module
3. Start **MySQL** module
4. Verify both are running (green status)

### Step 3: Setup Database

#### Option A: Using Setup Wizard (Recommended)
1. Open browser: `http://localhost/Hospital/setup.php`
2. Follow the setup wizard:
   - Database configuration
   - Admin account creation
   - Sample data (optional)
3. Click "Complete Setup"

#### Option B: Manual Import
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create database: `hospital_management`
3. Import SQL file: `hospital_database_backup.sql`
4. Click "Go"

### Step 4: Access System
- **Main Page:** `http://localhost/Hospital/`
- **Admin Login:** admin@hospital.com / admin123
- **Patient Registration:** Click "Register as Patient"
- **Doctor Registration:** Click "Register as Doctor"

---

## 👥 User Roles

### 1. Admin
**Login:** admin@hospital.com / admin123

**Dashboard:** `dashboard_admin.php`

**Capabilities:**
- Approve/reject doctor registrations
- View all doctors and patients
- Manage shops and medicine inventory
- Upload lab reports
- View statistics

### 2. Doctor
**Registration:** Self-register via `register_doctor.php`

**Dashboard:** `dashboard_doctor.php`

**Capabilities:**
- View appointment requests
- Accept/reject appointments
- Mark appointments as completed
- Create prescriptions for patients
- View patient history

**Note:** Doctor account requires admin approval before login

### 3. Patient
**Registration:** Self-register via `register_patient.php`

**Dashboard:** `dashboard_patient.php`

**Capabilities:**
- Book appointments with verified doctors
- View appointment status
- View and order medicines from prescriptions
- View lab reports
- Pay for completed appointments (৳1,000)

---

## 🎯 System Features

### Appointment System
1. **Patient books appointment** → Select doctor, date/time, reason
2. **Doctor receives notification** → Request appears in dashboard
3. **Doctor accepts/rejects** → Can schedule or decline
4. **Doctor marks completed** → After consultation
5. **Patient pays fee** → ৳1,000 fixed consultation fee (display only)

### Prescription System
1. **Doctor creates prescription** → Select patient and medicines
2. **Patient views prescription** → See medicines, dosage, frequency
3. **Patient orders medicines** → Select shop/pharmacy
4. **Shop fulfills order** → Cash on Delivery (COD)

### Medicine Inventory
- Admin adds shops (max 5)
- Admin adds medicines to shop inventory
- Stock and price management
- Availability checking for prescriptions

### Lab Reports
- Admin uploads PDF reports for patients
- Patients download reports from dashboard
- Secure file storage

---

## 🗄️ Database Structure

### Main Tables (13 total)

#### 1. **user**
- Stores all users (admin, doctors, patients)
- Columns: id, email, password, role, is_active, created_at

#### 2. **doctor**
- Doctor-specific information
- Columns: user_id, name, specialization, contact, verified_by_admin

#### 3. **patient**
- Patient-specific information
- Columns: user_id, name, contact, address, date_of_birth

#### 4. **appointment**
- Appointment records
- Columns: id, patient_id, doctor_id, status, requested_datetime, scheduled_datetime, reason

#### 5. **prescription**
- Prescription headers
- Columns: id, doctor_id, patient_id, appointment_id, type, notes, created_at

#### 6. **prescription_item**
- Individual medicines in prescription
- Columns: id, prescription_id, medicine_id, dosage, frequency, duration_days

#### 7. **medicine**
- Medicine master data
- Columns: medicine_id, name, generic_name, description

#### 8. **shop**
- Pharmacy/shop information
- Columns: shop_id, name, address, contact, is_active

#### 9. **shop_inventory**
- Links medicines to shops with stock and pricing
- Columns: id, shop_id, medicine_id, stock_qty, price

#### 10. **order**
- Medicine orders
- Columns: order_id, patient_id, shop_id, total_amount, status, created_at

#### 11. **order_item**
- Individual items in order
- Columns: id, order_id, medicine_id, quantity, price

#### 12. **lab_report**
- Lab report records
- Columns: id, patient_id, report_type, file_path, notes, created_at

#### 13. **notification**
- System notifications
- Columns: id, user_id, type, message, is_read, created_at

---

## 🔌 API Endpoints

### Authentication (`/api/auth.php`)
- `POST` - Login
- `GET ?action=check_session` - Check session
- `POST ?action=register_patient` - Register patient
- `POST ?action=register_doctor` - Register doctor
- `POST ?action=logout` - Logout

### Doctors (`/api/doctors.php`)
- `GET` - Get all doctors
- `GET ?verified_only=true` - Get verified doctors
- `PUT ?action=verify` - Verify doctor (Admin)
- `DELETE ?action=reject` - Reject doctor (Admin)

### Appointments (`/api/appointments.php`)
- `GET` - Get appointments
- `POST` - Create appointment
- `PUT ?action=update_status` - Update status
- `PUT ?action=mark_completed` - Mark completed

### Prescriptions (`/api/prescriptions.php`)
- `GET` - Get prescriptions
- `GET ?id=X` - Get prescription by ID
- `POST` - Create prescription

### Medicines (`/api/medicines.php`)
- `GET` - Get all medicines
- `POST` - Add medicine (Admin)

### Shops (`/api/shops.php`)
- `GET` - Get shops
- `POST` - Add shop (Admin)
- `POST ?action=add_inventory` - Add medicine to shop

### Orders (`/api/orders.php`)
- `GET` - Get orders
- `POST` - Create order

### Lab Reports (`/api/lab_reports.php`)
- `GET` - Get reports
- `POST` - Upload report (Admin)

### Notifications (`/api/notifications.php`)
- `GET` - Get notifications
- `PUT ?action=mark_read` - Mark as read

---

## 🎨 Key Features Details

### 1. Doctor Approval System
- Doctors self-register but cannot login until approved
- Admin sees pending doctors in dashboard with yellow highlight
- Admin can approve (✅) or reject (❌) doctors
- Rejected doctors cannot login (account deactivated)

### 2. Payment System
- Fixed consultation fee: ৳1,000
- Appears only for "Completed" appointments
- Click "💳 Pay Fee" → Modal shows details
- Click "✅ Confirm Payment" → Status changes to "✅ Payment Completed"
- Status persists using localStorage (display only, no actual processing)

### 3. Medicine Ordering
- Cash on Delivery (COD) only
- Patient views prescription → Clicks "Order"
- Selects shop → Confirms order
- Shop receives order notification
- Medicines delivered → Patient pays cash

### 4. Specializations Available
General Physician, Cardiologist, Dermatologist, Orthopedic, Pediatrician, Gynecologist, Neurologist, Psychiatrist, ENT Specialist, Ophthalmologist, Dentist, Oncologist, Gastroenterologist, Pulmonologist, Nephrologist, Endocrinologist, Urologist, Radiologist, Anesthesiologist, Surgeon, Other

### 5. Pre-loaded Medicines (10)
1. Paracetamol 500mg
2. Amoxicillin 250mg
3. Ibuprofen 400mg
4. Omeprazole 20mg
5. Cetirizine 10mg
6. Metformin 500mg
7. Aspirin 75mg
8. Azithromycin 500mg
9. Pantoprazole 40mg
10. Losartan 50mg

### 6. Default Shop
- Name: Main Pharmacy
- Location: Ground Floor, Building A
- All 10 medicines in stock (70-448 units)
- Prices: ৳13-49.7 per unit

---

## 🐛 Troubleshooting

### Issue: "Network error" when approving doctor
**Solution:** Already fixed with output buffering in `api/doctors.php`

### Issue: Medicine not available in any shop
**Solution:** Already fixed - Default shop created with inventory

### Issue: Patient dropdown empty in prescription
**Solution:** Already fixed - Shows all patients with appointments

### Issue: Cannot login after registration
**For Doctors:** Wait for admin approval
**For Patients:** Check email/password, try password reset

### Issue: Prescription creation fails
**Check:** 
1. Shop exists and is active
2. Medicine has stock in shop_inventory
3. Patient has appointments

### Issue: File upload fails
**Check:**
1. `uploads/` folder exists
2. Folder has write permissions
3. File size < 5MB
4. File type is PDF (for lab reports)

### Issue: Session timeout
**Solution:** Sessions expire after 24 hours of inactivity. Login again.

---

## 🔒 Security Features

- ✅ Password hashing (bcrypt)
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (input sanitization)
- ✅ Session management
- ✅ Role-based access control
- ✅ File upload validation

---

## 📁 Project Structure

```
Hospital/
├── api/                      # API endpoints
│   ├── auth.php
│   ├── doctors.php
│   ├── appointments.php
│   ├── prescriptions.php
│   ├── medicines.php
│   ├── shops.php
│   ├── orders.php
│   ├── lab_reports.php
│   └── notifications.php
├── includes/                 # PHP helpers
│   ├── config.php
│   ├── db.php
│   ├── auth_helpers.php
│   ├── validation_helpers.php
│   └── notification_helpers.php
├── assets/                   # Static files
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── common.js
├── uploads/                  # File storage
│   └── lab_reports/
├── index.php                 # Landing page
├── login.php                 # Login page
├── register_patient.php      # Patient registration
├── register_doctor.php       # Doctor registration
├── dashboard_admin.php       # Admin dashboard
├── dashboard_doctor.php      # Doctor dashboard
├── dashboard_patient.php     # Patient dashboard
├── setup.php                 # Setup wizard
├── database.sql              # Database schema
└── README.md                 # This file
```

---

## 📊 System Statistics

- **Total Users:** Admin + Doctors + Patients
- **Active Doctors:** Verified doctors only
- **Total Appointments:** All appointment records
- **Pending Approvals:** Unverified doctors
- **Active Shops:** Up to 5 pharmacies
- **Available Medicines:** 10 pre-loaded
- **Lab Reports:** PDF uploads

---

## 🚀 Future Enhancements

### Potential Features:
1. **Online Payment Integration**
   - bKash, Nagad, Rocket
   - Credit/Debit cards
   - SSL Commerz gateway

2. **Email Notifications**
   - Appointment confirmations
   - Prescription alerts
   - Lab report ready notifications

3. **SMS Integration**
   - Appointment reminders
   - OTP verification

4. **Video Consultation**
   - Online appointments
   - Zoom/Google Meet integration

5. **Advanced Reports**
   - Analytics dashboard
   - Revenue reports
   - Inventory tracking

6. **Mobile App**
   - React Native/Flutter
   - Push notifications

---

## 📞 Support

For issues or questions:
1. Check this README
2. Review error logs: `D:\xampp\php\logs\php_error_log`
3. Check browser console (F12) for JavaScript errors
4. Verify XAMPP modules are running

---

## 📝 Notes

### Important Points:
- ⚠️ Payment feature is **display only** (no actual processing)
- ⚠️ Medicine ordering uses **Cash on Delivery** only
- ⚠️ Admin must approve doctors before they can login
- ⚠️ Maximum 5 shops can be added
- ⚠️ Lab reports must be PDF format

### Default Credentials:
- **Admin:** admin@hospital.com / admin123
- **Test Patient:** (Register new account)
- **Test Doctor:** (Register and wait for approval)

---

## 📄 License

This project is for educational purposes. Free to use and modify.

---

## ✅ Version

**Current Version:** 1.0.0  
**Last Updated:** October 6, 2025  
**Status:** Production Ready ✅

---

## 🎉 Features Summary

| Feature | Admin | Doctor | Patient |
|---------|-------|--------|---------|
| Login/Logout | ✅ | ✅ | ✅ |
| Dashboard | ✅ | ✅ | ✅ |
| Approve Doctors | ✅ | ❌ | ❌ |
| Book Appointments | ❌ | ❌ | ✅ |
| Accept/Reject Appointments | ❌ | ✅ | ❌ |
| Create Prescriptions | ❌ | ✅ | ❌ |
| Order Medicines | ❌ | ❌ | ✅ |
| Manage Shops | ✅ | ❌ | ❌ |
| Upload Lab Reports | ✅ | ❌ | ❌ |
| Download Lab Reports | ❌ | ❌ | ✅ |
| Pay Consultation Fee | ❌ | ❌ | ✅ |
| Notifications | ✅ | ✅ | ✅ |

---

**🏥 ABC Hospital Management System - Complete Solution for Healthcare Management!** ✅

---

**Happy Coding!** 💻🎉
