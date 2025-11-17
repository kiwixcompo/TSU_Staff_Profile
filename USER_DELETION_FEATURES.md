# User Management & Bulk Operations Features

## Overview
Comprehensive user management system with deletion, verification, and bulk operations for the admin panel.

## Features Implemented

### 1. Email Verification Management
Admins can manually verify users who have issues with email verification:

#### Individual Verification
- Verify button for unverified users
- Bypasses email verification requirement
- Clears verification codes and expiry
- Grants immediate access
- Logs verification with admin attribution

#### Bulk Verification
- Select multiple unverified users
- Verify all at once
- Shows count of users to be verified
- Confirmation dialog
- Returns count of successfully verified users

### 2. Individual User Deletion
- Delete button added to each user row in the users table
- Confirmation dialog before deletion
- Prevents admin from deleting their own account
- Logs deletion activity with user email
- Cascades to delete all related data (profiles, publications, education, etc.)

### 3. Bulk Operations
Admins can now select multiple users and perform bulk actions:

#### Bulk Verify
- Manually verify multiple users' emails at once
- Useful for batch account approvals
- Clears all verification codes
- Logs all verifications for audit

#### Bulk Delete
- Select multiple users via checkboxes
- Delete all selected users at once
- Shows count of users to be deleted
- Confirmation dialog with count
- Returns count of successfully deleted users

#### Bulk Suspend
- Suspend multiple users simultaneously
- Prompts for suspension reason
- Logs reason for audit trail
- Returns count of suspended users

#### Bulk Activate
- Activate multiple pending/suspended users at once
- Sets email_verified to true
- Returns count of activated users

### 4. Advanced Filtering
Filter users before bulk operations:

#### Status Filter
- All Statuses
- Active
- Pending
- Suspended

#### Email Verification Filter
- All
- Verified
- Unverified

#### Faculty Filter
- Dynamically populated from existing users
- Shows all unique faculties

#### Date Range Filter
- Today
- Last 7 Days
- Last 30 Days
- Last 3 Months
- Last 6 Months
- Last Year

### 5. Enhanced Statistics Dashboard
- Total Users count
- Active Users count
- Pending Users count
- Unverified Emails count (NEW)

### 6. Safety Features
- Admin cannot delete/suspend their own account
- CSRF token validation on all operations
- Confirmation dialogs for destructive actions
- Activity logging for audit trail with admin attribution
- Database cascade delete ensures data integrity
- Verification logs include admin identifier

## Technical Implementation

### New Routes
```php
POST /admin/verify-user
POST /admin/delete-user
POST /admin/bulk-verify-users
POST /admin/bulk-delete-users
POST /admin/bulk-suspend-users
POST /admin/bulk-activate-users
```

### New Controller Methods
- `AdminController::verifyUser()` - Manually verify single user email
- `AdminController::bulkVerifyUsers()` - Verify multiple user emails
- `AdminController::deleteUser()` - Delete single user
- `AdminController::bulkDeleteUsers()` - Delete multiple users
- `AdminController::bulkSuspendUsers()` - Suspend multiple users
- `AdminController::bulkActivateUsers()` - Activate multiple users

### Database
All foreign keys use `ON DELETE CASCADE` to automatically clean up:
- profiles
- education
- experience
- publications
- skills
- certifications
- awards
- memberships

Activity logs use `ON DELETE SET NULL` to preserve audit trail.

## Usage

### Manual Email Verification
**Individual Verification:**
1. Navigate to Admin > Users Management
2. Identify users with "Unverified" badge
3. Click the envelope icon next to the user
4. Confirm verification in the dialog
5. User can now log in without email verification

**Bulk Verification:**
1. Use filters to find unverified users (Email Verification: Unverified)
2. Select users using checkboxes
3. Click "Verify Selected" button
4. Confirm bulk verification
5. All selected users are verified

### Individual Delete
1. Navigate to Admin > Users Management
2. Click the trash icon next to any user
3. Confirm deletion in the dialog

### Bulk Operations
1. Navigate to Admin > Users Management
2. Use filters to narrow down users (optional)
3. Select users using checkboxes
4. Click appropriate bulk action button:
   - **Verify Selected** - Manually verify emails
   - **Activate Selected** - Activate accounts
   - **Suspend Selected** - Suspend accounts
   - **Delete Selected** - Delete accounts
5. Confirm the operation

### Filtering
1. Select filter criteria:
   - Status (active/pending/suspended)
   - Email Verification (verified/unverified)
   - Faculty
   - Date range
2. Click "Apply" button
3. Table updates to show only matching users
4. Perform bulk operations on filtered results

## Common Use Cases

### Scenario 1: User Can't Receive Verification Email
1. Filter by "Email Verification: Unverified"
2. Find the user by name or email
3. Click verify button
4. User can now log in immediately

### Scenario 2: Batch Approve New Registrations
1. Filter by "Status: Pending" and "Last 7 Days"
2. Review the list of new users
3. Select all valid users
4. Click "Verify Selected" to verify emails
5. Click "Activate Selected" to grant access

### Scenario 3: Clean Up Old Unverified Accounts
1. Filter by "Email Verification: Unverified" and "Last 6 Months"
2. Select accounts that never verified
3. Click "Delete Selected" to remove them

## Security Notes
- All operations require admin authentication
- CSRF protection on all POST requests
- Current admin account protected from self-deletion
- All actions logged to activity_logs table with admin attribution
- User emails preserved in logs before deletion
- Verification logs include "verified_by: admin" for audit trail
