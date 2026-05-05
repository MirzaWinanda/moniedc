# 🚀 MONIEDC - Sistem Manajemen Merchant & Teknisi

Sistem web terintegrasi untuk manajemen merchant, admin, dan teknisi dengan fitur pelaporan masalah dan penugasan teknisi.

## 📋 Daftar Isi

- [Screenshots](#-screenshots)
- [Overview](#-overview)
- [Arsitektur Sistem](#️-arsitektur-sistem)
- [Alur Kerja](#-alur-kerja-sistem)
- [Fitur Per Role](#-fitur-per-role)
- [Struktur Database](#-struktur-database)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [API Endpoints](#-api-endpoints)
- [Technical Stack](#️-technical-stack)

## 📸 Screenshots

### Dashboard Admin
![Dashboard Admin](screenshots/Screenshot%202026-01-29%20120517.png)

### Halaman Daftar User
![Halaman Daftar User](screenshots/Screenshot%202026-01-29%20120133.png)

### Halaman Pelaporan Kerusakan
![Halaman Pelaporan Kerusakan](screenshots/Screenshot%202026-01-29%20120009.png)

### Penugasan Teknisi
![Penugasan Teknisi](screenshots/Screenshot%202026-01-29%20120626.png)

### Dashboard Manajement Teknisi
![Dashboard Manajement Teknisi](screenshots/Screenshot%202026-01-29%20120720.png)

---

## 🎯 Overview

MoniedC adalah sistem manajemen terintegrasi yang menghubungkan:
- **Merchant** (Pelanggan) - Melaporkan masalah dan track progress
- **Admin** (Administrator) - Mengelola merchant, laporan, dan penugasan
- **Teknisi** (Service Technician) - Menangani tugas dan dokumentasi

## 🏗️ Arsitektur Sistem

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│    MERCHANT     │    │      ADMIN      │    │    TEKNISI     │
│   (Frontend)    │◄──►│   (Backend)     │◄──►│   (Mobile)     │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Firebase      │    │   Laravel       │    │   Notifikasi   │
│ Authentication  │    │   Backend       │    │   System       │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 🔄 Alur Kerja Sistem

### A. Alur Merchant (Pelanggan)

#### 1. Registrasi & Verifikasi
```
Merchant Register → Form Input → Email Verification → Firebase Auth → Approval Admin
     ↓
Verification Email → Merchant Verifies → Status Pending → Admin Review
```

#### 2. Login & Dashboard
```
Login (Email/No HP + Password) → Firebase Auth → Dashboard Merchant
     ↓
View: Total Reports, Pending, Completed, Recent Reports
```

#### 3. Pelaporan Masalah
```
Create Report → Upload Foto + Deskripsi → Submit → Admin Notification
     ↓
Status: Pending → Dalam Penanganan → Selesai
     ↓
Track Progress → View Assignment Details → Receive Completion Notification
```

### B. Alur Admin (Administrator)

#### 1. Merchant Management
```
Dashboard → View Pending Merchants → Review Data → Approve/Reject
     ↓
Send Email Notification → Update Status → Export Data (Excel/PDF)
     ↓
Bulk Operations → Monitor Merchant Statistics
```

#### 2. Report Management
```
Receive New Report → View Details → Assign Technician → Monitor Progress
     ↓
Select Available Technician → Set Schedule → Create Assignment
     ↓
Track Assignment Status → Mark Complete → Generate Reports
```

#### 3. Technician Management
```
Add New Technician → Set Credentials → Monitor Assignments
     ↓
View Active Assignments → Track Performance → Manage Schedule
     ↓
Reset Passwords → Delete Inactive → Export Data
```

### C. Alur Teknisi (Service Technician)

#### 1. Assignment Management
```
Login → View Active Assignments → Accept Task → Visit Location
     ↓
Confirm Assignment → Document Before/After → Complete Task
     ↓
Upload Photos + Notes → Submit Completion → Notify Admin & Merchant
```

#### 2. Task Execution
```
Receive Assignment → View Report Details → Schedule Visit
     ↓
Perform Service → Document Process → Update Status
     ↓
Mark Complete → Submit Documentation → Receive Confirmation
```

## 📱 Fitur Per Role

### Merchant
- ✅ Registrasi & Verifikasi Email
- ✅ Login dengan Firebase/Local
- ✅ Dashboard dengan Statistik
- ✅ Buat Laporan Masalah
- ✅ Upload Foto & Deskripsi
- ✅ Track Progress Laporan
- ✅ Notifikasi Real-time
- ✅ Profile Management

### Admin
- ✅ Dashboard Analytics
- ✅ Merchant Approval System
- ✅ Report Management
- ✅ Technician Assignment
- ✅ Bulk Operations
- ✅ Export Data (Excel/PDF)
- ✅ Notification Center
- ✅ System Monitoring

### Teknisi
- ✅ Task Assignment View
- ✅ Accept/Confirm Tasks
- ✅ Document Before/After
- ✅ Submit Completion
- ✅ Photo Documentation
- ✅ Progress Updates
- ✅ Schedule Management

## 🗄️ Struktur Database

### Core Tables
```sql
merchants          → Data merchant (nama_toko, email, status, dll)
reports           → Laporan masalah dari merchant
assignments       → Penugasan teknisi ke laporan
technicians       → Data teknisi
admins            → Data administrator
notifications     → Sistem notifikasi
email_verifications → Verifikasi email merchant
```

### Relationships
```
Merchant (1) ←→ (N) Reports
Report (1) ←→ (1) Assignment
Assignment (N) ←→ (1) Technician
Assignment (N) ←→ (1) Admin
Admin (1) ←→ (N) Notifications
Merchant (1) ←→ (N) Notifications
```

## 🚀 Installation

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL >= 8.0
- Node.js & NPM
- Firebase Project

### Setup Steps

1. **Clone Repository**
```bash
git clone <repository-url>
cd moniedc
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Setup**
```bash
php artisan migrate
php artisan db:seed
```

5. **Firebase Configuration**
```bash
# Place Firebase service account JSON in storage/app/firebase/
# Update .env with Firebase credentials
```

6. **Storage Setup**
```bash
php artisan storage:link
```

7. **Build Assets**
```bash
npm run build
```

## ⚙️ Configuration

### Environment Variables
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=moniedc
DB_USERNAME=root
DB_PASSWORD=

# Firebase
FIREBASE_CREDENTIALS=storage/app/firebase/service-account.json
FIREBASE_PROJECT_ID=your-project-id

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### Firebase Setup
1. Buat project di [Firebase Console](https://console.firebase.google.com/)
2. Download service account JSON
3. Place file di `storage/app/firebase/service-account.json`
4. Update `.env` dengan project ID

## 📖 Usage

### Running the Application
```bash
# Development server
php artisan serve

# Queue worker (for notifications)
php artisan queue:work

# Schedule tasks
php artisan schedule:work
```

### Available Commands
```bash
# Merchant migration to Firebase
php artisan merchants:migrate-to-firebase

# Check Firebase configuration
php artisan route:list | grep firebase
```

## 🔌 API Endpoints

### Merchant Routes
```
POST   /merchant/register          → Merchant registration
POST   /merchant/login             → Merchant login
GET    /merchant/dashboard         → Merchant dashboard
POST   /merchant/report/store      → Create report
GET    /merchant/reports/history   → View report history
```

### Admin Routes
```
GET    /admin/dashboard            → Admin dashboard
GET    /admin/merchants           → View pending merchants
POST   /admin/merchants/{id}/approve → Approve merchant
GET    /admin/laporan             → View reports
POST   /admin/laporan/{id}/tugaskan → Assign technician
```

### Technician Routes
```
GET    /teknisi/dashboard         → Technician dashboard
GET    /teknisi/tugas/{id}        → View assignment details
POST   /teknisi/tugas/{id}/selesai → Complete assignment
```

## 🛠️ Technical Stack

### Backend
- **Framework:** Laravel 10
- **PHP Version:** 8.1+
- **Database:** MySQL 8.0+
- **Authentication:** Firebase + Laravel Guards
- **File Storage:** Laravel Storage

### Frontend
- **Templates:** Blade Templates
- **Styling:** CSS + JavaScript
- **Build Tool:** Vite
- **UI Framework:** Custom CSS

### Services
- **Email:** Laravel Mail + SMTP
- **Notifications:** Laravel Notifications
- **File Upload:** Image processing
- **Export:** CSV, PDF Generation

### Security
- **Multi-Guard Authentication**
- **CSRF Protection**
- **Input Validation**
- **File Upload Security**

## 📁 Project Structure

```
moniedc/
├── app/
│   ├── Console/Commands/          # Artisan commands
│   ├── Http/Controllers/          # Controllers
│   │   ├── Admin/                 # Admin controllers
│   │   └── Merchant/              # Merchant controllers
│   ├── Mail/                      # Email templates
│   ├── Models/                    # Eloquent models
│   ├── Notifications/             # Notification classes
│   └── Providers/                 # Service providers
├── database/
│   ├── migrations/                # Database migrations
│   └── seeders/                   # Database seeders
├── resources/
│   ├── views/                     # Blade templates
│   │   ├── admin/                 # Admin views
│   │   ├── merchant/              # Merchant views
│   │   └── teknisi/               # Technician views
│   └── css/                       # Stylesheets
├── routes/
│   └── web.php                    # Web routes
├── storage/
│   └── app/                       # File storage
└── public/                        # Public assets
```

## 🔧 Development

### Code Style
- PSR-12 coding standards
- Laravel best practices
- Consistent naming conventions

### Testing
```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter=TestName
```

### Database Migrations
```bash
# Create migration
php artisan make:migration migration_name

# Run migrations
php artisan migrate

# Rollback
php artisan migrate:rollback
```

## 📊 Monitoring & Logs

### Log Files
- `storage/logs/laravel.log` - Application logs
- `storage/logs/email.log` - Email logs

### Performance Monitoring
- Database query optimization
- File upload size limits
- Image compression

## 🚨 Troubleshooting

### Common Issues

1. **Firebase Connection Error**
   - Check service account file path
   - Verify Firebase project ID
   - Check credentials validity

2. **Email Not Sending**
   - Verify SMTP configuration
   - Check mail credentials
   - Review mail logs

3. **File Upload Issues**
   - Check storage permissions
   - Verify file size limits
   - Check disk space

### Debug Commands
```bash
# Check Firebase config
php artisan route:list | grep firebase

# Test email configuration
php artisan route:list | grep test-email

# View application logs
tail -f storage/logs/laravel.log
```

## 📞 Support

Untuk bantuan teknis atau pertanyaan:
- **Email:** support@moniedc.com
- **Documentation:** [Wiki](link-to-wiki)
- **Issues:** [GitHub Issues](link-to-issues)

## 📄 License

This project is proprietary software. All rights reserved.

---

**Version:** 1.0.0  
**Last Updated:** December 2024  
**Maintainer:** MoniedC Development Team
