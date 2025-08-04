# plasu Hostel Management System - Enhanced Setup Guide

## Overview
This enhanced version of the plasu Hostel Management System includes:
- Role-based authentication (Admin/Student)
- Complete CRUD operations for hostels, rooms, and students
- Paystack payment integration
- Enhanced dashboards for both admin and students
- Room allocation system with 1-year duration
- Gender-specific room allocation

## Features

### Admin Features
- **Dashboard**: View statistics, recent students, and bookings
- **Hostel Management**: Create, edit, delete hostels (Male/Female)
- **Room Management**: Create, edit, delete rooms (Room/Chalet, Inner/Outer)
- **Student Management**: View and manage all registered students
- **Booking Management**: Confirm or cancel student bookings
- **Revenue Tracking**: Monitor total revenue from confirmed bookings

### Student Features
- **Dashboard**: View payment status, room allocation, and booking history
- **Room Booking**: Browse available rooms and make bookings
- **Payment**: Pay with Paystack for secure online payments
- **Room Details**: View allocated room information and duration

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd plasu-hostel-management-system
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Update your `.env` file with database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_hostel
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Configure Paystack**
   Add your Paystack credentials to `.env`:
   ```
   PAYSTACK_PUBLIC_KEY=your_paystack_public_key
   PAYSTACK_SECRET_KEY=your_paystack_secret_key
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Create storage link**
   ```bash
   php artisan storage:link
   ```

8. **Create admin user**
   ```bash
   php artisan tinker
   ```
   Then run:
   ```php
   $user = new App\Models\User();
   $user->first_name = 'Admin';
   $user->surname = 'User';
   $user->email = 'admin@plasu.edu.ng';
   $user->reg_no = 'ADMIN001';
   $user->phone = '08000000000';
   $user->department = 'Administration';
   $user->campus = 'ifite';
   $user->gender = 'male';
   $user->role = 'admin';
   $user->password = Hash::make('password');
   $user->save();
   ```

## Usage

### Admin Access
- URL: `/admin/login`
- Email: `admin@plasu.edu.ng`
- Password: `password`

### Student Registration
- URL: `/register`
- Students can register with their details
- Default role: `student`

### Key Routes

#### Admin Routes
- Dashboard: `/admin`
- Hostels: `/admin/hostels`
- Rooms: `/admin/rooms`
- Students: `/admin/students`
- Bookings: `/admin/bookings`

#### Student Routes
- Dashboard: `/dashboard`
- Book Room: `/reserve`
- My Room: `/myroom`

## Database Structure

### Users Table
- Added `role` field (admin/student)
- Added room allocation fields
- Added payment status tracking

### Rooms Table
- Added `room_type` (room/chalet)
- Added `location` (inner/outer)
- Added `gender` (male/female)
- Added `is_available` status

### Bookings Table
- Enhanced with payment tracking
- Added booking duration (1 year)
- Added Paystack reference

## Payment Integration

The system integrates with Paystack for secure online payments:

1. **Payment Flow**:
   - Student selects room
   - System creates booking record
   - Paystack payment is initialized
   - Student completes payment
   - System verifies payment
   - Room is allocated to student

2. **Payment Methods**:
   - Paystack (Online payment)
   - Cash (Proof of payment upload)

## Security Features

- Role-based middleware protection
- Input validation and sanitization
- CSRF protection
- Secure file uploads
- Payment verification

## Customization

### Adding New Hostel Types
Edit the `type` field in the hostels table migration.

### Modifying Room Types
Update the `room_type` enum in the rooms table migration.

### Payment Duration
Modify the booking duration in `PaymentController.php` and `DashboardController.php`.

## Troubleshooting

### Common Issues

1. **Migration Errors**
   - Ensure database exists and credentials are correct
   - Run `php artisan migrate:fresh` to reset database

2. **Payment Issues**
   - Verify Paystack credentials in `.env`
   - Check Paystack webhook configuration

3. **File Upload Issues**
   - Ensure storage link is created
   - Check file permissions on storage directory

### Support
For technical support, please contact the development team.

## License
This project is proprietary software for plasu University. 
