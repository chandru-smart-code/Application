# Modern Registration Form with PHP Backend

This is a complete registration form with PHP backend integration using XAMPP.

## Setup Instructions

### 1. Start XAMPP
- Open XAMPP Control Panel
- Start Apache and MySQL services

### 2. Create Database
- Open phpMyAdmin (http://localhost/phpmyadmin)
- Create a new database named `resume`
- Import the `database_setup.sql` file or run the SQL commands manually

### 3. Place Files in htdocs
- Copy all files from this folder to `C:\xampp\htdocs\your-project-name\`
- Make sure the `uploads` folder has write permissions

### 4. Access the Form
- Open your browser and go to: `http://localhost/your-project-name/modern-form.html`

## Features

### Frontend (HTML/CSS/JavaScript)
- Modern, responsive design with gradient backgrounds
- Form validation with real-time error messages
- File upload with custom styling
- Dark mode toggle
- Smooth animations and transitions

### Backend (PHP/MySQL)
- Secure database connection
- Form data validation and sanitization
- File upload handling with type restrictions
- AJAX form submission
- Success/error response handling

## Database Structure

The `registrations` table includes:
- `id` - Auto-increment primary key
- `full_name` - User's full name
- `phone_number` - Contact number
- `email_address` - Email address
- `address` - Full address
- `file_path` - Path to uploaded file (optional)
- `created_at` - Timestamp of submission

## File Structure
```
your-project/
├── modern-form.html      # Main form page
├── process_form.php      # PHP backend processing
├── database_setup.sql    # Database setup script
├── uploads/              # File upload directory
└── README.md            # This file
```

## Security Notes
- Input data is sanitized using `mysqli_real_escape_string()`
- File uploads are restricted to safe file types
- Form uses prepared statements structure (ready for enhancement)
- Consider adding CSRF protection for production use

## Testing
1. Fill out the form with valid data
2. Upload a file (PDF, DOC, DOCX, JPG, PNG)
3. Submit the form
4. Check phpMyAdmin to verify data was saved
5. Check the uploads folder for uploaded files

## Troubleshooting
- Make sure XAMPP is running
- Verify database connection settings
- Check file permissions on uploads folder
- Ensure PHP file upload is enabled in php.ini