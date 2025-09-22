# Hospital Management System (HMS)

A comprehensive web-based Hospital Management System built with PHP, MySQL, and modern web technologies. This system streamlines hospital operations including patient management, appointment scheduling, doctor management, billing, pharmacy, and reporting.

## 🏥 Features

### Core Modules
- **Patient Management** - Complete patient registration and profile management
- **Doctor Management** - Doctor profiles, specializations, and availability
- **Appointment Scheduling** - Book and manage patient appointments
- **Medical Records** - Digital medical records and prescription management
- **Billing & Payments** - Comprehensive billing and payment tracking
- **Pharmacy Management** - Medicine inventory and stock management
- **Reports & Analytics** - Detailed reports and data visualization

### User Roles
- **Administrator** - Full system access and management
- **Doctor** - Patient management and medical records
- **Nurse** - Patient care and vital signs tracking
- **Receptionist** - Appointment booking and billing
- **Patient** - Self-service portal for appointments and records

## 🚀 Quick Start

### Using Docker (Recommended)

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd hmsm-php
   ```

2. **Deploy with Docker:**
   ```bash
   ./deploy.sh
   ```

3. **Access the application:**
   - URL: http://localhost:8080
   - Admin: admin@hospital.com / admin123

### Using XAMPP

1. **Install XAMPP:**
   - Download and install XAMPP from https://www.apachefriends.org/
   - Start Apache and MySQL services

2. **Setup Database:**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `hospital_management`
   - Import the database schema from `database/schema.sql`

3. **Deploy Application:**
   - Copy the project files to `C:\xampp\htdocs\hmsm-php\`
   - Update database configuration in `config/database.php`

4. **Access the application:**
   - URL: http://localhost/hmsm-php
   - Login with default credentials

## 📋 System Requirements

### Minimum Requirements
- **OS:** Windows 10/11, macOS 10.14+, or Linux
- **RAM:** 4GB
- **Storage:** 2GB free space
- **Browser:** Chrome 90+, Firefox 88+, Safari 14+

### For XAMPP Installation
- **XAMPP:** Version 8.0+ (PHP 8.0+, MySQL 8.0+, Apache 2.4+)
- **PHP Extensions:** PDO, PDO_MySQL, GD, JSON, MBString

### For Docker Installation
- **Docker:** Version 20.0+
- **Docker Compose:** Version 2.0+

## 🗄️ Database Schema

The system uses a comprehensive MySQL database with the following key tables:

- **users** - System users and authentication
- **patients** - Patient information and medical history
- **doctors** - Doctor profiles and specializations
- **appointments** - Appointment scheduling and management
- **medical_records** - Digital medical records
- **billing** - Billing and payment information
- **medicines** - Pharmacy inventory
- **prescriptions** - Medicine prescriptions
- **departments** - Hospital departments

## 🔧 Configuration

### Database Configuration
Update `config/database.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'hospital_management');
```

### System Settings
Configure hospital information in the admin panel or directly in the database:

```sql
UPDATE system_settings SET setting_value = 'Your Hospital Name' WHERE setting_key = 'hospital_name';
```

## 👥 Default User Accounts

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| Admin | admin@hospital.com | admin123 | Full system access |
| Doctor | doctor@hospital.com | doctor123 | Patient management, medical records |
| Nurse | nurse@hospital.com | nurse123 | Patient care, vital signs |
| Receptionist | receptionist@hospital.com | receptionist123 | Appointments, billing |
| Patient | patient@hospital.com | patient123 | Self-service portal |

## 📱 User Guide

### For Administrators

#### Dashboard
- View system overview and statistics
- Monitor daily operations
- Access all system modules

#### Patient Management
1. Navigate to **Patients** in the sidebar
2. Click **Add New Patient** to register patients
3. Fill in patient information including medical history
4. Use search and filters to find specific patients
5. Edit or delete patient records as needed

#### Doctor Management
1. Go to **Doctors** section
2. Add new doctors with specializations
3. Set availability schedules
4. Manage doctor profiles and status

#### Appointment Scheduling
1. Access **Appointments** module
2. Schedule new appointments
3. Check doctor availability
4. Update appointment status
5. Send appointment confirmations

#### Billing Management
1. Navigate to **Billing** section
2. Create bills for consultations and services
3. Record payments
4. Track outstanding balances
5. Generate payment receipts

#### Pharmacy Management
1. Go to **Pharmacy** module
2. Add new medicines to inventory
3. Update stock levels
4. Monitor low stock alerts
5. Track expiring medicines

#### Reports & Analytics
1. Access **Reports** section
2. Generate various reports
3. View analytics and charts
4. Export reports to PDF/Excel
5. Monitor system performance

### For Doctors

#### Dashboard
- View assigned patients
- Check upcoming appointments
- Access medical records

#### Patient Management
1. View assigned patients
2. Access patient medical history
3. Update patient information
4. Add medical notes

#### Medical Records
1. Create new medical records
2. Add diagnoses and prescriptions
3. Record vital signs
4. Schedule follow-up appointments

### For Nurses

#### Patient Care
1. View patient assignments
2. Update vital signs
3. Record patient observations
4. Assist with patient care

### For Receptionists

#### Appointment Management
1. Book new appointments
2. Reschedule appointments
3. Check doctor availability
4. Send appointment reminders

#### Billing
1. Create patient bills
2. Process payments
3. Generate receipts
4. Track payment status

### For Patients

#### Self-Service Portal
1. View appointment history
2. Book new appointments
3. Access medical records
4. View billing information
5. Update personal information

## 🔒 Security Features

- **Password Hashing** - All passwords are securely hashed
- **Session Management** - Secure session handling
- **Role-Based Access** - Different access levels for different users
- **Input Validation** - All user inputs are validated and sanitized
- **SQL Injection Protection** - Prepared statements used throughout
- **XSS Protection** - Output escaping and validation

## 📊 Reports Available

### Overview Reports
- Patient statistics
- Appointment summaries
- Revenue reports
- System performance metrics

### Financial Reports
- Daily/monthly revenue
- Payment method analysis
- Outstanding balances
- Billing summaries

### Medical Reports
- Doctor workload analysis
- Common diagnoses
- Medicine usage patterns
- Patient flow analysis

### Inventory Reports
- Medicine stock levels
- Low stock alerts
- Expiring medicines
- Usage patterns

## 🛠️ Troubleshooting

### Common Issues

#### Database Connection Error
- Check database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database exists and is accessible

#### Permission Denied
- Check file permissions (755 for directories, 644 for files)
- Ensure web server has read/write access
- Check upload directory permissions

#### Session Issues
- Clear browser cookies and cache
- Check PHP session configuration
- Verify session directory permissions

#### Email Not Working
- Configure SMTP settings
- Check email server credentials
- Verify email templates exist

### Performance Optimization

#### Database Optimization
- Regular database maintenance
- Index optimization
- Query performance monitoring

#### Application Optimization
- Enable PHP OPcache
- Optimize images and assets
- Use CDN for static content

## 🔄 Backup and Maintenance

### Database Backup
```bash
mysqldump -u username -p hospital_management > backup.sql
```

### File Backup
- Regular backup of application files
- Backup of uploads directory
- Configuration file backup

### Maintenance Tasks
- Regular database cleanup
- Log file rotation
- Security updates
- Performance monitoring

## 📈 Future Enhancements

- **Mobile App** - Native mobile applications
- **Telemedicine** - Video consultation features
- **Lab Integration** - Laboratory management system
- **Ward Management** - Inpatient ward management
- **Advanced Analytics** - AI-powered insights
- **API Integration** - Third-party service integration

## 🤝 Support

### Documentation
- User manual: `docs/user_manual.pdf`
- API documentation: `docs/api_documentation.pdf`
- Database schema: `docs/database_schema.pdf`

### Contact
- Email: support@hospital.com
- Phone: +1-555-123-4567
- Website: https://hospital.com/support

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Bootstrap for UI framework
- Chart.js for data visualization
- Font Awesome for icons
- PHP community for excellent documentation

---

**Note:** This is a demo system for educational purposes. For production use, additional security measures and testing are recommended.
