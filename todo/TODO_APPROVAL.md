

## Task Summary
Siswa and Guru can register but cannot login until Admin approves their account.

## Implementation Plan - ALL COMPLETED

### Step 1: Database Migration - DONE
- [x] Add `is_approved` field to users table (boolean, default: false)
- [x] Add `approved_by` field (foreign key to users)
- [x] Add `approved_at` field (timestamp)

### Step 2: Update User Model - DONE
- [x] Add is_approved, approved_by, approved_at to fillable
- [x] Add isApproved(), approver(), approve() methods

### Step 3: Update RegisterController - DONE
- [x] Remove 'admin' option from registration (only guru/siswa)
- [x] Set `is_approved = false` by default
- [x] Show success message: "Akun berhasil didaftar, menunggu persetujuan admin"
- [x] Redirect to login page (not dashboard)

### Step 4: Update Login Logic - DONE
- [x] Check if `is_approved = true` before allowing login
- [x] Show error: "Akun belum disetujui admin"
- [x] Allow admin to login without approval

### Step 5: Update Admin UserController - DONE
- [x] Add `approve($id)` method
- [x] Add `reject($id)` method (delete user)

### Step 6: Update Routes - DONE
- [x] Add approve/reject routes in web.php

### Step 7: Update Views - DONE
- [x] Update register form (remove admin option, add info message)
- [x] Update admin users index (show status, add approve/reject buttons)

### Step 8: Database Seeder - DONE
- [x] Create admin user with is_approved = true
- [x] Create guru/siswa users with is_approved = true

## How to Use

1. **Run Migration**:
   
```
bash
   php artisan migrate
```

2. **Run Seeder**:
   
```
bash
   php artisan db:seed
```

3. **Admin Login** (pre-created):
   - Email: admin@smpnkutime.sch.id
   - Password: password

4. **User Registration Flow**:
   - Guru/Siswa can register at /register
   - After registration, they cannot login until admin approves
   - Admin sees pending users in Admin > Users menu
   - Admin can "Setuju" (approve) or "Tolak" (reject) new registrations

