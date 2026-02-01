# User Registration Guide

## Sri Sankara Sevalayam - Multicare Community Welfare Management System

**Date**: February 1, 2026  
**Version**: 1.0

---

## Overview

The system now includes **self-service registration** for non-admin users. Instead of requiring admin to create all accounts, users can register themselves as:

- ✅ **Donors** - Make contributions and track impact
- ✅ **Visitors** - Book and manage visits
- ✅ **Staff** - Help manage operations

**Admin accounts** continue to be created by administrators only.

---

## 🎯 Registration Features

### 1. **Self-Service Sign-Up**

- Users can create accounts without admin approval
- Instant account activation after registration
- Role-based registration pages
- Simple, user-friendly interface

### 2. **Account Security**

- Password strength indicator
- Secure bcrypt password hashing
- Email format validation
- Username uniqueness verification
- Password confirmation requirement

### 3. **Role-Based Registration**

- Separate registration forms for each role
- Role-specific descriptions and expectations
- Clear indication of access levels
- Appropriate permissions assigned automatically

### 4. **Data Validation**

- ✅ Required fields validation
- ✅ Email format checking
- ✅ Username availability checking
- ✅ Password strength requirements
- ✅ Password confirmation matching
- ✅ Phone number format support

---

## 📋 Registration URLs

### Donor Registration

```
http://localhost/sankaradonate/register.php?role=donor
```

**Who Should Register**: Individuals who want to make donations

**Account Includes**:

- Donation dashboard
- Make donation form
- Track donation history
- View allocation breakdown
- Impact reports

---

### Visitor Registration

```
http://localhost/sankaradonate/register.php?role=visitor
```

**Who Should Register**: Individuals who want to visit members

**Account Includes**:

- Visitor dashboard with guidelines
- Book visit form
- Visit schedule management
- Approval status tracking
- Visit history

---

### Staff Registration

```
http://localhost/sankaradonate/register.php?role=staff
```

**Who Should Register**: Staff members managing operations

**Account Includes**:

- Staff dashboard
- Member detail management
- Donation usage tracking
- Visitor schedule management
- Report viewing

---

## 🔐 Password Requirements

### Minimum Requirements

- **Length**: Minimum 6 characters
- **Complexity**: Mix of uppercase, lowercase, numbers, and special characters recommended
- **Confirmation**: Must be confirmed to prevent typos

### Password Strength Levels

| Level      | Characteristics                                               | Recommendation     |
| ---------- | ------------------------------------------------------------- | ------------------ |
| **Weak**   | Less than 6 characters or only letters/numbers                | Not recommended    |
| **Medium** | 6-8 characters with mix of letters and numbers                | Acceptable         |
| **Strong** | 8+ characters with uppercase, lowercase, numbers, and symbols | Highly recommended |

---

## 📝 Registration Form Fields

All registration forms require the following information:

### 1. **Full Name** (Required)

- Your complete legal name
- Used for identification and communication
- Example: "Rajesh Kumar"

### 2. **Email Address** (Required, Unique)

- Valid email format required
- Used for account verification (future implementation)
- Cannot be same as another registered user
- Example: "rajesh@example.com"

### 3. **Phone Number** (Required)

- Contact number for updates and communication
- Used by staff for coordination
- Example: "9876543210"

### 4. **Username** (Required, Unique)

- Minimum 4 characters
- Used to login to the system
- Cannot be same as another registered user
- Should be memorable and unique
- Example: "rajesh_donor_2026"

### 5. **Password** (Required, 6+ characters)

- Minimum 6 characters required
- Confirm by re-entering
- Password strength indicator shown in real-time
- Example: "MyS3cur3Password!"

### 6. **Confirm Password** (Required)

- Must exactly match the password above
- Prevents accidental typos
- Validation occurs on form submission

---

## 🚀 Step-by-Step Registration

### For Donors

1. **Go to Registration Page**
   - Visit: http://localhost/sankaradonate/register.php
   - Or click "Create Account" link on login page

2. **Select Donor Role**
   - Click on "Donor" tab at the top
   - Read role description

3. **Fill Registration Form**
   - Enter Full Name: "Rajesh Kumar"
   - Enter Email: "rajesh@example.com"
   - Enter Phone: "9876543210"
   - Enter Username: "rajesh_donor"
   - Enter Password: "SecurePwd@123"
   - Confirm Password: "SecurePwd@123"

4. **Check Password Strength**
   - Watch the strength indicator
   - Aim for "Strong" password

5. **Review Information**
   - Ensure all fields are correct
   - Verify email address is accurate

6. **Submit Form**
   - Click "Create Account" button
   - Wait for confirmation message

7. **Login**
   - Go to login page
   - Use your new username and password
   - Access donor dashboard

---

### For Visitors

1. **Go to Registration Page**
   - Visit: http://localhost/sankaradonate/register.php?role=visitor

2. **Select Visitor Role**
   - Click on "Visitor" tab
   - Read role description and guidelines

3. **Fill Registration Form**
   - Enter your full name
   - Provide valid email address
   - Provide phone number
   - Create unique username
   - Set strong password

4. **Create Account**
   - Click "Create Account" button
   - Receive confirmation

5. **Login and Book Visit**
   - Login with your credentials
   - Go to "Book Visit" section
   - Fill visit request form
   - Wait for admin approval

---

### For Staff

1. **Go to Registration Page**
   - Visit: http://localhost/sankaradonate/register.php?role=staff

2. **Select Staff Role**
   - Click on "Staff" tab
   - Read staff responsibilities

3. **Fill Registration Form**
   - Enter your full name
   - Provide organization email
   - Provide work phone number
   - Create work username
   - Set secure password

4. **Create Account**
   - Click "Create Account" button
   - Account activated immediately

5. **Access Staff Dashboard**
   - Login with new credentials
   - View member information
   - Start managing operations

---

## ✅ Account Activation

### Automatic Activation

- All new accounts are **automatically activated**
- No admin approval required for Donors, Visitors, or Staff
- Account is usable immediately after registration

### First Login

- User can login right after registration completes
- Should change password if required by organization
- Can update profile information in settings

---

## 🔧 Account Management

### Change Password

1. Login to your account
2. Go to Settings (if available) or contact admin
3. Request password change
4. Provide current password
5. Enter new password
6. Confirm new password

### Update Profile Information

- Email and phone can be updated in settings
- Contact admin for username changes

### Recover Lost Password

1. Go to login page
2. Click "Forgot Password" (if implemented)
3. Or contact organization for assistance

---

## 📞 Account Recovery

### Forgot Username

- Contact admin: sss.karuvalurtrust@gmail.com
- Provide: Full name and email address
- Admin will help recover or reset account

### Forgot Password

- Contact admin for password reset
- Admin can set temporary password
- Change temporary password after first login

### Account Locked

- After multiple failed login attempts, account may be locked
- Contact admin to unlock
- Provide identification proof

---

## 🔒 Security Best Practices

### For Users

✅ **DO:**

- Create unique usernames you can remember
- Use strong passwords with special characters
- Keep your password confidential
- Change password regularly (every 3 months recommended)
- Log out after using shared computers
- Verify email addresses are accurate

❌ **DON'T:**

- Share your username or password
- Use same password on multiple systems
- Write password on sticky notes
- Tell others your password over phone
- Use predictable passwords (123456, qwerty, etc.)
- Click login links in unsolicited emails

### For Administrators

✅ **DO:**

- Review new user registrations periodically
- Monitor for suspicious account activity
- Update user permissions as needed
- Archive inactive accounts
- Keep backup of user data
- Implement regular security audits

❌ **DON'T:**

- Store passwords in plain text
- Reuse user credentials
- Allow permanent admin access for all staff
- Ignore failed login attempts
- Skip security updates

---

## 📊 Registered User Statistics

| Role    | Can Register | Auto-Activate | Approval Required |
| ------- | ------------ | ------------- | ----------------- |
| Admin   | No           | N/A           | Yes (Admin only)  |
| Staff   | Yes          | Yes           | No                |
| Donor   | Yes          | Yes           | No                |
| Visitor | Yes          | Yes           | No                |
| Member  | No           | N/A           | Yes (Admin only)  |

---

## 🐛 Troubleshooting

### "Username already exists"

- **Cause**: Username is taken by another user
- **Solution**: Choose a different username
- **Example**: Try adding year: "rajesh_2026"

### "Invalid email address"

- **Cause**: Email format is incorrect
- **Solution**: Enter valid email (user@domain.com)
- **Example**: rajesh@gmail.com

### "Passwords do not match"

- **Cause**: Confirm password different from password
- **Solution**: Retype password carefully
- **Tip**: Copy-paste password to confirm field

### "Email already registered"

- **Cause**: Email used by another account
- **Solution**: Use different email address
- **Note**: Cannot have duplicate emails

### "Registration takes too long"

- **Cause**: Network or server issue
- **Solution**: Wait a moment and try again
- **Contact**: Email admin if problem persists

### "Can't login after registration"

- **Cause**: Browser cache or cookies
- **Solution**: Clear cookies and try again
- **Or**: Try different browser

---

## 📧 Email Verification (Future Enhancement)

Currently, email verification is not required, but the following may be added:

- **Email confirmation links**: Verify valid email address
- **Welcome emails**: Sent upon successful registration
- **Password reset emails**: For account recovery
- **Notification emails**: For important updates

---

## 🎓 Training & Support

### For New Donors

- Watch donation tutorial (if available)
- Read donation guidelines
- Start with small donation to test system
- Contact support for questions

### For New Visitors

- Review visit guidelines
- Understand visit hours and rules
- Check member availability
- Book first visit

### For New Staff

- Review member database
- Understand staff responsibilities
- Complete orientation training
- Ask questions to admin

---

## 📋 Admin Responsibilities

Administrators should:

1. **Monitor New Registrations**
   - Review registered accounts weekly
   - Verify user legitimacy
   - Check for suspicious patterns

2. **Maintain Account Security**
   - Monitor failed login attempts
   - Archive unused accounts
   - Reset compromised passwords
   - Update user roles as needed

3. **Provide Support**
   - Help users recover accounts
   - Answer registration questions
   - Assist with account modifications
   - Reset passwords when needed

4. **Data Management**
   - Keep backup of user data
   - Verify data accuracy
   - Remove test accounts
   - Archive old accounts

---

## 📞 Support Contact

For registration issues or questions:

- **Email**: sss.karuvalurtrust@gmail.com
- **Phone**: 6383659244
- **Address**: 6-216/160, Kallankadu Thottam, Ramanathapuram, Karuvalur, Avinashi, Tirupur

---

## 📜 Document Information

- **Version**: 1.0
- **Created**: February 1, 2026
- **Last Updated**: February 1, 2026
- **Status**: Active & Current
- **Next Review**: June 1, 2026

---

**Thank you for joining Sri Sankara Sevalayam!** 🙏

We look forward to your participation in our community welfare mission.
