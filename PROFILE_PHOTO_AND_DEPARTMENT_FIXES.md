# Profile Photo & Department Selection Fixes

## Issues Identified

### Issue 1: Profile Photo Not Saving During Initial Setup
**Problem**: Photo uploads during profile setup but doesn't appear in the profile.

**Investigation Added**:
Added detailed logging to track the photo upload process:
- Logs when checking for photo upload
- Logs the entire $_FILES array
- Logs successful upload path
- Logs when photo is added to profile data
- Logs the complete profile data being saved

**Log Points Added** (in `app/Controllers/ProfileController.php`):
```php
Line ~178: "Checking for profile photo upload..."
Line ~179: "FILES array: [full array dump]"
Line ~182: "Uploading profile photo for user X"
Line ~184: "Photo uploaded successfully: [path]"
Line ~187: "Photo upload failed: [error]"
Line ~189: "No photo uploaded or upload error: [code]"
Line ~217: "Adding profile photo to data: [path]"
Line ~219: "No profile photo to add"
Line ~222: "Creating profile with data: [full data dump]"
```

**How to Debug**:
1. Submit profile setup form with photo
2. Check error log: `C:\wamp64\logs\php_error.log`
3. Look for the log entries above
4. Verify:
   - Photo is being received in $_FILES
   - Upload succeeds and returns path
   - Path is added to profileData
   - Profile is created with photo path

**Possible Causes**:
1. File upload size limit exceeded
2. Upload directory permissions issue
3. File not being sent in form submission
4. Photo path not being saved to database

---

### Issue 2: Department Not Pre-Selected When Editing Profile
**Problem**: When editing profile, department dropdown is empty and user must select it again.

**Current Implementation**:
The edit page already has JavaScript to populate departments:

```javascript
// On page load
document.addEventListener('DOMContentLoaded', function() {
    const facultySelect = document.getElementById('faculty');
    const selectedFaculty = facultySelect.value;
    const selectedDepartment = '<?= htmlspecialchars($profile['department'] ?? '') ?>';
    
    if (selectedFaculty) {
        populateDepartments(selectedFaculty, selectedDepartment);
    }
});

// populateDepartments function
function populateDepartments(selectedFaculty, selectedDepartment = '') {
    const departmentSelect = document.getElementById('department');
    departmentSelect.innerHTML = '<option value="">Select Department</option>';
    
    const faculty = facultiesData.find(f => f.name === selectedFaculty);
    if (faculty && faculty.departments) {
        faculty.departments.forEach(dept => {
            const option = document.createElement('option');
            option.value = dept;
            option.textContent = dept;
            if (dept === selectedDepartment) {
                option.selected = true;  // This should select the department
            }
            departmentSelect.appendChild(option);
        });
    }
}
```

**Data Structure**:
```php
$faculties = [
    [
        'name' => 'Faculty of Science',
        'departments' => ['Computer Science', 'Mathematics', 'Physics']
    ],
    // ...
]
```

**Why It Should Work**:
1. Faculty is pre-selected in the dropdown
2. On page load, JavaScript gets the selected faculty
3. Gets the current department from PHP
4. Calls `populateDepartments()` with both values
5. Function finds matching faculty
6. Loops through departments
7. Marks matching department as selected

**Possible Issues**:
1. JavaScript not executing (check browser console)
2. Faculty name mismatch (case sensitivity)
3. Department name mismatch
4. facultiesData not properly encoded
5. Timing issue (DOM not ready)

---

## Debugging Steps

### For Profile Photo Issue:

1. **Check Upload Directory**:
```bash
# Check if directory exists and is writable
ls -la public/uploads/profiles/
# Should show: drwxr-xr-x (755 permissions)
```

2. **Check PHP Upload Settings**:
```php
// Add to check_setup_error.php
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";
```

3. **Check Form Encoding**:
```html
<!-- In setup.php, verify form has: -->
<form enctype="multipart/form-data">
```

4. **Check Database**:
```sql
SELECT id, user_id, profile_photo FROM profiles WHERE user_id = YOUR_USER_ID;
-- Check if profile_photo column has a value
```

5. **Check File System**:
```bash
# Check if file was actually uploaded
ls -la public/uploads/profiles/
# Look for files like: profile_13_1699368000.jpg
```

### For Department Selection Issue:

1. **Check Browser Console**:
   - Open DevTools (F12)
   - Go to Console tab
   - Look for JavaScript errors
   - Check if `facultiesData` is defined

2. **Check Data in Page Source**:
   - View page source
   - Search for `facultiesData`
   - Verify JSON is properly formatted

3. **Add Debug Logging**:
```javascript
// Add to edit.php after DOMContentLoaded
console.log('Selected Faculty:', selectedFaculty);
console.log('Selected Department:', selectedDepartment);
console.log('Faculties Data:', facultiesData);
```

4. **Check Database Values**:
```sql
SELECT faculty, department FROM profiles WHERE user_id = YOUR_USER_ID;
-- Verify exact values match faculties_departments table
```

---

## Quick Fixes to Try

### Fix 1: Ensure Upload Directory Exists
```php
// In ProfileController.php, before upload
$uploadDir = __DIR__ . '/../../public/uploads/profiles/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
```

### Fix 2: Add Console Logging for Department
```javascript
// In edit.php, add after populateDepartments call
console.log('Populated departments for:', selectedFaculty);
console.log('Should select:', selectedDepartment);
console.log('Department select value:', document.getElementById('department').value);
```

### Fix 3: Force Department Selection
```javascript
// In edit.php, add after populateDepartments
setTimeout(() => {
    const deptSelect = document.getElementById('department');
    const selectedDept = '<?= htmlspecialchars($profile['department'] ?? '') ?>';
    if (selectedDept) {
        deptSelect.value = selectedDept;
        console.log('Forced department selection:', selectedDept);
    }
}, 100);
```

---

## Testing Checklist

### Profile Photo:
- [ ] Upload photo during initial setup
- [ ] Check error log for upload messages
- [ ] Verify file exists in `public/uploads/profiles/`
- [ ] Check database `profiles.profile_photo` column
- [ ] Refresh profile page - photo should display
- [ ] Try different image formats (JPG, PNG)
- [ ] Try different file sizes

### Department Selection:
- [ ] Edit profile page loads
- [ ] Faculty is pre-selected
- [ ] Department dropdown populates
- [ ] Current department is selected
- [ ] Can change department
- [ ] Save works correctly
- [ ] Check browser console for errors

---

## Next Steps

1. **Submit profile setup with photo**
2. **Check error log** for the detailed logging
3. **Share the log output** showing:
   - FILES array content
   - Upload success/failure
   - Profile data being saved
4. **For department issue**:
   - Open browser console
   - Share any JavaScript errors
   - Check if facultiesData is defined

---

## Files Modified

1. `app/Controllers/ProfileController.php`
   - Added detailed logging for photo upload process
   - Added logging for profile data creation

---

**Status**: Diagnostic logging added, awaiting test results to identify root cause.
