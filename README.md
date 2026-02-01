# Sri Sankara Sevalayam - Multicare Community Welfare Management System

## Project Overview

This is a complete production-ready web application for managing a community welfare organization that serves 50 members including:

- **20 Children** in an orphanage
- **20 Elderly individuals** in an old age home
- **10 Disabled persons** requiring special care

## Features

### 🏠 Public Pages

- **Home Page** - Attractive hero section with organization overview
- **About Us** - Mission, vision, and services description
- **Contact Us** - Contact form and facility information
- **Members Directory** - Browsable list of all members with filters

### 🔐 Authentication System

Role-based login and registration for 5 different user types:

1. **Admin** - Full system management (Login only)
2. **Staff** - Member and visitor management (Login or Register)
3. **Donors** - Make donations and track impact (Login or Register)
4. **Visitors** - Book and manage visits (Login or Register)
5. **Members** - View-only member portal (Login only)

**Account Creation:**

- Admin accounts are created by administrators only
- Donors, Visitors, and Staff can self-register via the registration page
- Member accounts are created by administrators
- Registration includes email validation and password strength checking

### 📊 Admin Module

- **Dashboard** - Statistics and overview
- **Member Management** - Add/Edit/Delete members
- **Donation Management** - Track and allocate donations
- **Visitor Management** - Approve/Reject visit requests
- **Staff Management** - Create and manage staff accounts
- **Contact Messages** - View and reply to messages

### 👥 Staff Module

- **Dashboard** - Overview of responsibilities
- **Member Management** - Update member details
- **Donation Usage** - View donation allocation breakdown
- **Visitor Schedule** - Manage visitor bookings

### 💝 Donor Module

- **Dashboard** - Track donations and impact
- **Make Donation** - Submit donations via form
- **Donation History** - View all donations and their usage
- **Donation Details** - See how donations were allocated

### 👤 Visitor Module

- **Dashboard** - Visit guidelines and information
- **Book Visit** - Request visit dates and times
- **Visit Tracking** - View approval status

### 👨‍👩‍👧 Member Module

- **Profile Portal** - View member information

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.3
- **Backend**: PHP 7+
- **Database**: MySQL 5.7+
- **Icons**: Font Awesome 6.4
- **Server**: XAMPP Apache

## Installation & Setup

### Prerequisites

- XAMPP installed on Windows/Mac/Linux
- MySQL database access
- Web browser (Chrome, Firefox, Safari, Edge)

### Step-by-Step Installation

#### 1. Extract Files

```
Extract the project to: c:\xampp\htdocs\sankaradonate
```

#### 2. Import Database

**Option A: Using phpMyAdmin (Recommended)**

- Open http://localhost/phpmyadmin
- Click "Import" tab
- Choose file: `database/sankaradonate.sql`
- Click "Go" to import

**Option B: Using Command Line**

```bash
mysql -u root -p < database/sankaradonate.sql
```

#### 3. Configure Database Connection (Optional)

Edit `includes/config.php` if needed:

```php
define('DB_HOST', 'localhost');  // Change if different
define('DB_USER', 'root');        // Change if different
define('DB_PASS', '');            // Add password if set
define('DB_NAME', 'sankaradonate');
```

#### 4. Set File Permissions (Linux/Mac)

```bash
chmod -R 755 c:/xampp/htdocs/sankaradonate
chmod -R 777 c:/xampp/htdocs/sankaradonate/assets/images
```

#### 5. Start XAMPP

- Start Apache and MySQL services
- Verify MySQL is running on port 3306

#### 6. Access the Application

Open in browser: **http://localhost/sankaradonate**

## Account Registration

Users can create new accounts for the following roles:

### Donor Registration

- **URL**: http://localhost/sankaradonate/register.php?role=donor
- **Requirements**: Full name, email, phone, username, password
- **Permissions**: Make donations, view donation history and allocation

### Visitor Registration

- **URL**: http://localhost/sankaradonate/register.php?role=visitor
- **Requirements**: Full name, email, phone, username, password
- **Permissions**: Book visits, view visit guidelines and approval status

### Staff Registration

- **URL**: http://localhost/sankaradonate/register.php?role=staff
- **Requirements**: Full name, email, phone, username, password
- **Permissions**: Update member details, view donations, manage visitor schedule

### Features

- ✅ Real-time password strength indicator
- ✅ Email format validation
- ✅ Username uniqueness check
- ✅ Password confirmation requirement
- ✅ Role-specific descriptions and requirements
- ✅ Automatic account activation upon registration

**Note:** Admin accounts are created by administrators through the staff management panel.

## Login Credentials

### Admin Account (Login Only)

- **Username**: admin
- **Password**: SankaraAdmin@2026
- **Email**: admin@sankaradonate.com
- **Access**: Full system control
- **Phone**: 9999999999

### Demo Accounts for Testing

**Staff Member 1**

- **Username**: staff1
- **Password**: StaffMgmt#456
- **Email**: staff1@sankaradonate.com

**Donor 1**

- **Username**: donor1
- **Password**: DonorHub$123
- **Email**: donor1@gmail.com

**Visitor 1**

- **Username**: visitor1
- **Password**: VisitPass@456
- **Email**: visitor1@gmail.com

**Member 1**

- **Username**: member1
- **Password**: MemberPortal#2026
- **Email**: member1@sankaradonate.com

### Register New Account

Instead of using demo credentials, you can create your own account:

- **Donor**: http://localhost/sankaradonate/register.php?role=donor
- **Visitor**: http://localhost/sankaradonate/register.php?role=visitor
- **Staff**: http://localhost/sankaradonate/register.php?role=staff

Or visit the login page and click "Create a New Account" link.

## File Structure

```
sankaradonate/
├── index.php                 # Home page
├── about.php                 # About us page
├── contact.php               # Contact form
├── members.php               # Members directory
├── login.php                 # Login page
├── register.php              # Registration page (NEW)
├── logout.php                # Logout script
├── includes/
│   ├── config.php           # Database configuration
│   ├── functions.php        # Helper functions
├── admin/
│   ├── dashboard.php        # Admin dashboard
│   ├── members.php          # Member management
│   ├── donations.php        # Donation allocation
│   ├── visitors.php         # Visitor approval
│   ├── staff.php            # Staff management
│   └── messages.php         # Contact messages
├── staff/
│   ├── dashboard.php        # Staff dashboard
│   ├── members.php          # Update members
│   ├── donations.php        # View donations
│   └── visitors.php         # View schedule
├── donor/
│   ├── dashboard.php        # Donor dashboard
│   ├── make-donation.php    # Donation form
│   └── donation-detail.php  # View donation
├── visitor/
│   ├── dashboard.php        # Visitor dashboard
│   └── book-visit.php       # Book visit form
├── members/
│   └── dashboard.php        # Member profile
├── database/
│   └── sankaradonate.sql    # Database schema
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   ├── js/
│   │   └── script.js        # JavaScript utilities
│   └── images/              # Image uploads
└── README.md                # This file
```

## Database Schema

### Tables

- **users** - All user accounts (5 roles)
- **members** - 50 member profiles
- **donations** - Donation records
- **donation_usage** - How donations are allocated
- **visitors** - Visit requests and schedules
- **contact_messages** - Contact form submissions

## Key Features Explained

### Donation Management

1. Donor submits donation amount
2. Admin allocates funds to categories (Food, Medicine, Maintenance, etc.)
3. Donor sees breakdown in their dashboard
4. Staff views allocation details
5. Organization tracks fund usage

### Visitor Management

1. Visitor fills booking form
2. Admin reviews and approves/rejects
3. Staff manages schedule
4. Visitor knows approval status

### Member Profiles

- 50 pre-loaded member profiles
- Categories: Children, Elderly, Disabled
- Health conditions and descriptions
- Photo support

## Important URLs

- **Home**: http://localhost/sankaradonate/
- **Admin Panel**: http://localhost/sankaradonate/admin/dashboard.php
- **Staff Panel**: http://localhost/sankaradonate/staff/dashboard.php
- **Donor Panel**: http://localhost/sankaradonate/donor/dashboard.php
- **Visitor Panel**: http://localhost/sankaradonate/visitor/dashboard.php
- **Member Portal**: http://localhost/sankaradonate/members/dashboard.php
- **Database**: http://localhost/phpmyadmin

## Troubleshooting

### Database Connection Error

- Verify MySQL service is running
- Check credentials in `includes/config.php`
- Ensure database is imported correctly

### Login Issues

- Clear browser cookies
- Verify user exists in database
- Check password is correct (all credentials above)

### File Upload Issues

- Ensure `assets/images/` folder exists
- Check folder permissions (777)
- Verify disk space available

### Session Timeout

- Default session timeout: 1 hour
- Can be changed in `includes/config.php`
- Session clears after logout

## Customization

### Change Organization Name

Edit `includes/config.php`:

```php
define('SITE_NAME', 'Your Organization Name');
```

### Change Contact Information

Edit `includes/config.php`:

```php
define('ORGANIZATION_EMAIL', 'your@email.com');
define('ORGANIZATION_PHONE', 'your-phone');
define('ORGANIZATION_ADDRESS', 'your-address');
```

### Change Colors

Edit `assets/css/style.css`:

```css
:root {
  --primary-color: #007bff;
  /* Change colors here */
}
```

## Security Notes

⚠️ **For Production Deployment**:

1. Change all demo passwords
2. Use HTTPS/SSL certificate
3. Enable database backups
4. Implement email notifications
5. Add CSRF protection
6. Sanitize all inputs (already done)
7. Use environment variables for credentials
8. Regular security audits

## Backup & Maintenance

### Database Backup (phpMyAdmin)

1. Open http://localhost/phpmyadmin
2. Select 'sankaradonate' database
3. Click "Export"
4. Click "Go" to download SQL file

### Regular Maintenance

- Review member records monthly
- Check donation allocations weekly
- Clear old visitor requests quarterly
- Update member health information regularly

## Support & Contact

For issues or customization needs:

- Email: sss.karuvalurtrust@gmail.com
- Phone: 6383659244
- Address: 6-216/160, Kallankadu Thottam, Ramanathapuram, Karuvalur, Avinashi, Tirupur

## License

This system is developed for Sri Sankara Sevalayam. All rights reserved.

## Version

- **Version**: 1.0.0
- **Created**: February 2026
- **Last Updated**: February 2026

---

**Thank you for choosing Sri Sankara Sevalayam Management System!**

For a complete walkthrough, please refer to the individual module documentation available in each section of the application.
