# Auto-Resend Verification Code on Login

## Feature Overview
When a user with an unverified email tries to login, the system now automatically:
1. Generates a new 6-digit verification code
2. Updates the verification code in the database (valid for 24 hours)
3. Sends the new code to the user's email
4. Redirects them to the verification page with a notification

## Changes Made

### 1. AuthController.php - Login Method
- Added logic to detect unverified users during login
- Generates new verification code automatically
- Sends verification email
- Redirects to verify-email page with `new_code=1` parameter

### 2. User Model - New Method
- Added `updateVerificationCode()` method to update verification codes

### 3. Verify Email View
- Added alert notification when `new_code=1` parameter is present
- Shows: "A new verification code has been sent to your email"

## User Flow

### Scenario: User Registers but Doesn't Verify
1. User registers account → receives verification email
2. User closes browser without verifying
3. **Later:** User tries to login with correct credentials
4. System detects email is not verified
5. System generates NEW verification code
6. System sends NEW code to user's email
7. User is **immediately redirected** to verification page (no delay)
8. Green alert shows: "New Code Sent! A fresh verification code has been sent to [email]. Please check your inbox."
9. User enters the new code and verifies

### Key Improvements
- **Immediate redirect**: No 3-second delay, user goes straight to verification page
- **Clear messaging**: Success-style alert (green) with email address shown
- **Seamless experience**: User doesn't see error message on login page

## Benefits
- Users don't need to search for old verification emails
- Fresh codes are always valid (24 hours from generation)
- Seamless user experience
- No manual "resend code" step needed

## Technical Details
- Verification codes: 6-digit random numbers
- Expiration: 24 hours from generation
- Email sent via EmailHelper
- Session stores `pending_verification` user ID
- Error handling for email sending failures
