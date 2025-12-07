# Rainwater Convention 2025 Website

A complete website for the Rainwater Convention 2025 event, built with HTML, CSS, JavaScript, Bootstrap, MySQL, and PHP.

## Features

- **Homepage**: Hero section, event details, and about section
- **FAQs Page**: Accordion-style frequently asked questions
- **Registration Page**: Complete registration form with validation
- **Admin Portal**: View and manage registrations with search and filter functionality

## Technologies Used

- HTML5
- CSS3
- JavaScript (ES6+)
- Bootstrap 5.3.2
- MySQL
- PHP 7.4+

## Setup Instructions

### 1. Database Setup

1. Make sure MySQL is installed and running on your system
2. Open MySQL command line or phpMyAdmin
3. Import the database schema:

```bash
mysql -u root -p < database.sql
```

Or manually execute the SQL commands in `database.sql`

### 2. Database Configuration

Edit `api/config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password
define('DB_NAME', 'rainwater_convention');
```

### 3. Web Server Setup

#### Option A: Using XAMPP/WAMP/MAMP

1. Install XAMPP, WAMP, or MAMP
2. Copy the project folder to the web server directory:
   - XAMPP: `C:\xampp\htdocs\`
   - WAMP: `C:\wamp\www\`
   - MAMP: `/Applications/MAMP/htdocs/`
3. Start Apache and MySQL services
4. Access the website at: `http://localhost/wateraid/`

#### Option B: Using PHP Built-in Server

1. Navigate to the project directory in terminal/command prompt
2. Run: `php -S localhost:8000`
3. Access the website at: `http://localhost:8000`

### 4. File Structure

```
wateraid/
├── index.html              # Homepage
├── faqs.html              # FAQs page
├── registration.html      # Registration page
├── admin.html             # Admin portal
├── style.css              # Main stylesheet
├── registration.js        # Registration form handler
├── admin.js               # Admin portal handler
├── database.sql           # Database schema
├── api/
│   ├── config.php        # Database configuration
│   ├── register.php      # Registration API endpoint
│   └── get_registrations.php  # Get registrations API
└── README.md              # This file
```

## Usage

### Registration

1. Navigate to the Registration page
2. Fill in all required fields (marked with *)
3. Select participation type
4. Submit the form
5. You'll receive a confirmation message

### Admin Portal

1. Navigate to the Admin Portal
2. View registration statistics
3. Search registrations by name, email, or organization
4. Filter by participation type
5. View all registration details in a table

## API Endpoints

### POST `/api/register.php`
Register a new attendee

**Request Body:**
```json
{
  "fullName": "John Doe",
  "email": "john@example.com",
  "phone": "+880-1234-567890",
  "organization": "Water Solutions Inc.",
  "participationType": "General",
  "dietaryRestriction": "Vegetarian",
  "additionalComments": "Looking forward to the event"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Registration successful!"
}
```

### GET `/api/get_registrations.php?search=term&filter=type`
Get all registrations with optional search and filter

**Query Parameters:**
- `search`: Search term (optional)
- `filter`: Participation type filter - "all", "General", "Student", "Speaker", etc. (optional)

**Response:**
```json
{
  "success": true,
  "registrations": [...],
  "statistics": {
    "total": 10,
    "general": 5,
    "students": 3,
    "speakers": 2
  }
}
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Notes

- Make sure PHP has MySQLi extension enabled
- Ensure proper file permissions for the `api` directory
- For production, update CORS headers in PHP files for security
- Consider adding authentication for the Admin Portal

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `api/config.php`
- Ensure database `rainwater_convention` exists

### API Not Working
- Check PHP error logs
- Verify `api` directory permissions
- Ensure PHP MySQLi extension is enabled
- Check browser console for JavaScript errors

### CORS Issues
- Update CORS headers in PHP files if accessing from different domain
- For local development, current CORS settings should work

## License

This project is created for the Rainwater Convention 2025 event.

