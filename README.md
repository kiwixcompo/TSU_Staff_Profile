# TSU Staff Profile Portal

A web-based staff profile management system for Taraba State University (TSU) that allows academic and administrative staff to create, manage, and showcase their professional profiles.

## Features

- **Self-service profile management** with photo upload
- **Email-based authentication** (@tsuniversity.edu.ng domain)
- **LinkedIn-inspired profile structure** with comprehensive sections
- **Public searchable directory** with advanced filtering
- **Mobile-responsive design** with modern UI/UX
- **Profile sections**: Education, Experience, Publications, Skills, Certifications, Awards, Memberships
- **File upload system** for profile photos and documents (2MB limit)
- **Admin panel** for user management and system analytics
- **Dynamic faculty/department selection** with real-time updates
- **Profile visibility controls** (Public, University-only, Private)
- **Activity logging** and user analytics

## Technology Stack

- **Backend:** PHP 8.1+
- **Database:** MySQL 8.0+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Framework:** Core PHP with MVC architecture
- **Email Service:** PHPMailer with SMTP

## Installation

1. Clone the repository
2. Configure your web server to point to the `public` directory
3. Import the database schema from `database/setup_database.sql`
4. Configure your `.env` file with database and email settings
5. Create upload directories: `public/uploads/profiles/` and `public/uploads/documents/`
6. Set proper file permissions (755 for directories, 644 for files)
7. Access the application and login with admin credentials

## Default Admin Account

- **Email**: admin@tsuniversity.edu.ng
- **Password**: Admin123!
- **Access**: Admin panel at `/admin/dashboard`

## Requirements

- PHP 8.1+ with PDO_MySQL, GD, OpenSSL extensions
- MySQL 8.0+
- Apache/Nginx with mod_rewrite
- SSL certificate (required for production)

## License

Proprietary - Taraba State University
## Recen
t Updates

### Version 2.0 Features Added:
- ✅ **Profile Photo Upload**: Drag & drop photo upload with validation
- ✅ **Admin Dashboard**: Complete user management system
- ✅ **Enhanced Profile Setup**: Improved form with dynamic faculty/department selection
- ✅ **File Upload System**: Secure file handling with size and type validation
- ✅ **Database Improvements**: Added departments table with 85 departments across 10 faculties
- ✅ **API Endpoints**: RESTful API for faculties and departments
- ✅ **User Management**: Admin can activate/suspend users
- ✅ **System Analytics**: Dashboard with user statistics and activity logs

### Current Status:
- ✅ Database setup complete with sample data
- ✅ All core features implemented and tested
- ✅ File upload directories created and configured
- ✅ Admin panel fully functional
- ✅ Development server running on localhost:8000

### Ready for Production:
- User registration and email verification
- Profile creation with photo upload
- Admin user management
- Faculty/department management
- File upload and validation
- Activity logging and analytics

## Usage

1. **For Staff Members**:
   - Register with your @tsuniversity.edu.ng email
   - Complete email verification
   - Set up your professional profile
   - Upload profile photo and documents
   - Manage your profile sections (education, experience, etc.)

2. **For Administrators**:
   - Login with admin credentials
   - Access admin panel at `/admin/dashboard`
   - Manage user accounts and activations
   - View system analytics and statistics
   - Monitor user activity and registrations

## Development

To continue development:
```bash
# Start development server
php -S localhost:8000 -t public

# Access the application
http://localhost:8000

# Admin panel
http://localhost:8000/admin/dashboard
```