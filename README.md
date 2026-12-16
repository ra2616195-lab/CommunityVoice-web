# CommunityVoice

**A Community Feedback Platform for Better Governance**

CommunityVoice is a student-level PHP web application that allows citizens to submit suggestions, vote on ideas, and have them reviewed by employees and administrators. This project demonstrates core web development concepts including PHP, MySQL, user authentication, CRUD operations, and data visualization.

---

## 📋 Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [System Requirements](#system-requirements)
- [Installation Guide](#installation-guide)
- [Project Structure](#project-structure)
- [User Roles](#user-roles)
- [Demo Credentials](#demo-credentials)
- [Usage Guide](#usage-guide)
- [Database Schema](#database-schema)
- [Screenshots](#screenshots)
- [Troubleshooting](#troubleshooting)
- [Future Enhancements](#future-enhancements)
- [Credits](#credits)

---

## ✨ Features

### For Citizens
- Register and create an account
- Submit suggestions with title, description, category, and image
- Browse all community suggestions with search and filter
- Vote on suggestions (one vote per suggestion)
- Track personal suggestions and their status
- View vote counts and suggestion status

### For Employees
- Review pending suggestions
- Update suggestion status (Reviewed, Forwarded, Rejected)
- Export suggestions to PDF format
- View dashboard with pending items

### For Administrators
- Access comprehensive dashboard with charts and analytics
- Manage users (Create, Read, Update, Delete)
- Manage suggestions (View, Update Status, Delete)
- Manage categories (Create, Read, Update, Delete)
- View system statistics and visualizations:
  - Suggestions by category (Bar chart)
  - Suggestions per month (Line chart)
  - Top voted suggestions (Horizontal bar chart)

---

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **CSS Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Charts**: Chart.js 4.4
- **Server**: Apache (XAMPP/WAMP/LAMP)

---

## 💻 System Requirements

- **Web Server**: Apache 2.4+
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher (or MariaDB 10.2+)
- **Browser**: Modern browser (Chrome, Firefox, Safari, Edge)
- **Disk Space**: At least 50MB free space

### Recommended Setup
- **XAMPP** (Windows/Mac/Linux) - Download from [apachefriends.org](https://www.apachefriends.org/)
- **WAMP** (Windows) - Download from [wampserver.com](https://www.wampserver.com/)
- **MAMP** (Mac) - Download from [mamp.info](https://www.mamp.info/)

---

## 📥 Installation Guide

### Step 1: Install XAMPP (or similar)

1. Download and install XAMPP from [apachefriends.org](https://www.apachefriends.org/)
2. Start Apache and MySQL services from the XAMPP Control Panel

### Step 2: Setup Project Files

1. **Copy project folder** to your web server directory:
   - **XAMPP (Windows)**: `C:\xampp\htdocs\`
   - **XAMPP (Mac/Linux)**: `/Applications/XAMPP/htdocs/`
   - **WAMP**: `C:\wamp64\www\`

2. The project folder should be:
   ```
   htdocs/CommunityVoice/
   ```

### Step 3: Create Database

1. Open your browser and go to: `http://localhost/phpmyadmin`

2. Click on "New" to create a new database

3. **Option A - Import SQL File (Recommended)**:
   - Click on "Import" tab
   - Click "Choose File" and select `database.sql` from the project folder
   - Click "Go" to import

4. **Option B - Manual Setup**:
   - Create a database named `communityvoice`
   - Click on the database
   - Click "SQL" tab
   - Copy and paste the contents of `database.sql`
   - Click "Go"

### Step 4: Configure Database Connection

1. Open `config/db.php` in a text editor

2. Update database credentials if needed (default XAMPP settings):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Leave empty for XAMPP default
   define('DB_NAME', 'communityvoice');
   ```

### Step 5: Configure Base URL

1. Open `config/constants.php`

2. Update the BASE_URL if your setup is different:
   ```php
   define('BASE_URL', 'http://localhost/CommunityVoice/');
   ```

### Step 6: Set Upload Folder Permissions

1. Make sure the `assets/uploads/` folder is writable
   - **Windows**: Right-click → Properties → Security → Edit → Allow "Full Control"
   - **Mac/Linux**: Run `chmod 755 assets/uploads/` from terminal

### Step 7: Add Logo Image

1. Place your logo image at `assets/images/logo.png`
2. Recommended size: 300x300 pixels (PNG format with transparent background)
3. If you don't have a logo, you can use any placeholder image

### Step 8: Access the Application

1. Open your browser and go to: `http://localhost/CommunityVoice/`

2. You should see the homepage with login/register options

---

## 📁 Project Structure

```
CommunityVoice/
├── admin/                      # Admin dashboard and CRUD pages
│   ├── dashboard.php          # Admin dashboard with charts
│   ├── users.php              # User management
│   ├── suggestions.php        # Suggestion management
│   └── categories.php         # Category management
│
├── employee/                  # Employee pages
│   ├── dashboard.php          # Employee dashboard
│   ├── review.php             # Review suggestions
│   └── export-pdf.php         # PDF export functionality
│
├── citizen/                   # Citizen pages
│   ├── dashboard.php          # Citizen dashboard
│   ├── suggestions.php        # Browse all suggestions
│   ├── my-suggestions.php     # View personal suggestions
│   ├── add-suggestion.php     # Submit new suggestion
│   └── vote.php               # AJAX voting endpoint
│
├── auth/                      # Authentication
│   ├── login.php              # Login page
│   ├── register.php           # Registration page
│   └── logout.php             # Logout script
│
├── includes/                  # Reusable components
│   ├── header.php             # HTML head section
│   ├── navbar.php             # Navigation bar
│   └── footer.php             # Footer section
│
├── config/                    # Configuration files
│   ├── db.php                 # Database connection
│   └── constants.php          # App constants and helpers
│
├── assets/                    # Static resources
│   ├── css/
│   │   └── style.css          # Custom styles
│   ├── js/
│   │   └── main.js            # Custom JavaScript
│   ├── images/
│   │   └── logo.png           # Application logo
│   └── uploads/               # User uploaded images
│
├── index.php                  # Public homepage
├── database.sql               # Database schema and sample data
└── README.md                  # This file
```

---

## 👥 User Roles

### 1. **Citizen** (Default Role)
- Register through the public registration form
- Submit and manage personal suggestions
- Vote on other suggestions
- Browse all suggestions with filters

### 2. **Employee**
- Review pending suggestions
- Update suggestion status
- Export suggestions to PDF
- View pending items dashboard

### 3. **Admin**
- Full system access
- User management (CRUD)
- Suggestion management (CRUD)
- Category management (CRUD)
- Analytics dashboard with charts

---

## 🔑 Demo Credentials

The database comes with pre-configured demo accounts:

### Admin Account
- **Email**: `admin@communityvoice.com`
- **Password**: `password123`
- **Access**: Full administrative control

### Employee Account
- **Email**: `employee@communityvoice.com`
- **Password**: `password123`
- **Access**: Review and manage suggestions

### Citizen Account
- **Email**: `alice@example.com`
- **Password**: `password123`
- **Access**: Submit and vote on suggestions

**Note**: It's recommended to change these passwords after initial setup.

---

## 📖 Usage Guide

### For Citizens

#### Register an Account
1. Click "Register" in the navigation
2. Fill in your name, email, and password
3. Click "Register" to create your account

#### Submit a Suggestion
1. Log in with your citizen account
2. Click "Add Suggestion" in the navigation
3. Enter title, select category, and write description
4. Optionally upload an image (JPG, PNG, GIF - max 2MB)
5. Click "Submit Suggestion"

#### Vote on Suggestions
1. Go to "All Suggestions"
2. Browse suggestions or use search/filter
3. Click "Vote" button on suggestions you support
4. You can vote once per suggestion

#### Track Your Suggestions
1. Go to "My Suggestions"
2. View all your submissions with:
   - Vote count
   - Current status
   - Submission date

### For Employees

#### Review Suggestions
1. Log in with employee account
2. Go to "Review Suggestions"
3. Select a suggestion from the pending list
4. Review details and images
5. Update status to:
   - **Reviewed**: Suggestion has been reviewed
   - **Forwarded**: Sent for implementation
   - **Rejected**: Not suitable for implementation

#### Export to PDF
1. While viewing a suggestion
2. Click "Export PDF" button
3. Print or save as PDF from browser

### For Administrators

#### Manage Users
1. Go to Admin → Users
2. Click "Add New User" to create accounts
3. Edit user details by clicking the edit icon
4. Delete users (cannot delete yourself)
5. Assign roles: Admin, Employee, or Citizen

#### Manage Suggestions
1. Go to Admin → Suggestions
2. Filter by status or category
3. View, update status, or delete suggestions
4. Monitor vote counts and authors

#### Manage Categories
1. Go to Admin → Categories
2. Add new categories for organizing suggestions
3. Edit or delete existing categories
4. View suggestion count per category

#### View Analytics
1. Go to Admin Dashboard
2. View statistics:
   - Total users, suggestions, votes
   - Pending review count
3. Analyze charts:
   - Suggestions by category
   - Monthly submission trends
   - Top voted suggestions

---

## 🗄️ Database Schema

### Tables

#### `users`
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `role` - User role (admin, employee, citizen)
- `created_at` - Registration timestamp

#### `categories`
- `id` - Primary key
- `name` - Unique category name
- `created_at` - Creation timestamp

#### `suggestions`
- `id` - Primary key
- `user_id` - Foreign key to users
- `title` - Suggestion title
- `description` - Detailed description
- `category_id` - Foreign key to categories
- `image_path` - Optional uploaded image
- `status` - Current status (pending, reviewed, forwarded, rejected)
- `created_at` - Submission timestamp

#### `votes`
- `id` - Primary key
- `user_id` - Foreign key to users
- `suggestion_id` - Foreign key to suggestions
- `created_at` - Vote timestamp
- **Unique constraint**: One vote per user per suggestion

---

## 📸 Screenshots

*(Add screenshots of your application here after setup)*

Recommended screenshots:
1. Homepage
2. Login page
3. Citizen dashboard
4. Add suggestion form
5. All suggestions page
6. Employee review page
7. Admin dashboard with charts
8. User management page

---

## 🔧 Troubleshooting

### Issue: Database connection failed

**Solution**:
- Verify MySQL is running in XAMPP Control Panel
- Check database credentials in `config/db.php`
- Ensure database `communityvoice` exists

### Issue: Images not uploading

**Solution**:
- Check `assets/uploads/` folder exists
- Verify folder has write permissions
- Confirm file size is under 2MB
- Ensure file type is JPG, PNG, or GIF

### Issue: Page shows blank/white screen

**Solution**:
- Enable PHP error reporting:
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```
- Check Apache error logs in XAMPP
- Verify PHP version is 7.4+

### Issue: CSS/JS not loading

**Solution**:
- Check BASE_URL in `config/constants.php`
- Clear browser cache (Ctrl+F5)
- Verify file paths are correct

### Issue: Charts not displaying

**Solution**:
- Check browser console for errors
- Ensure Chart.js CDN is accessible
- Verify data is being fetched from database

### Issue: Unable to login with demo accounts

**Solution**:
- Ensure database was imported correctly
- Verify passwords are: `password123`
- Check if users table has data

---

## 🚀 Future Enhancements

Potential features for expansion:

- **Email Notifications**: Notify users when their suggestion status changes
- **Advanced Search**: Full-text search with relevance scoring
- **Suggestion Comments**: Allow discussion on suggestions
- **User Profiles**: Extended profile pages with avatars
- **Tags System**: Multiple tags per suggestion
- **Priority Levels**: Mark urgent vs normal suggestions
- **Reporting**: Generate monthly/quarterly reports
- **API Integration**: RESTful API for mobile apps
- **Social Sharing**: Share suggestions on social media
- **Moderation System**: Flag inappropriate content
- **Multi-language Support**: Arabic and English interface
- **Real-time Notifications**: WebSocket-based notifications
- **File Attachments**: Support PDF and document uploads
- **Voting Analytics**: Track voting patterns
- **Suggestion Merging**: Combine duplicate suggestions

---

## 📝 Credits

### Developed By
- **Student Project**: CommunityVoice
- **Purpose**: Educational demonstration of PHP/MySQL web application

### Technologies & Resources
- **PHP**: Server-side scripting language
- **MySQL**: Relational database management
- **Bootstrap 5**: CSS framework by Twitter
- **Chart.js**: JavaScript charting library
- **Bootstrap Icons**: Official icon library

### Educational Use
This project is designed for educational purposes to demonstrate:
- PHP programming fundamentals
- MySQL database design and queries
- User authentication and sessions
- CRUD operations
- File upload handling
- AJAX requests
- Data visualization
- Responsive web design

---

## 📄 License

This project is created for educational purposes. Feel free to use it for learning and academic projects.

---

## 📞 Support

For issues or questions:
1. Check the [Troubleshooting](#troubleshooting) section
2. Review code comments for implementation details
3. Verify all installation steps were followed correctly

---

## 🎓 Learning Outcomes

By studying this project, students will learn:

1. **PHP Basics**: Variables, functions, control structures
2. **Database Operations**: CRUD with prepared statements
3. **Security**: Password hashing, SQL injection prevention
4. **Sessions**: User authentication and authorization
5. **File Handling**: Image upload and validation
6. **AJAX**: Asynchronous voting without page reload
7. **Data Visualization**: Creating charts with Chart.js
8. **Responsive Design**: Mobile-friendly layouts with Bootstrap
9. **Code Organization**: Modular structure with includes
10. **Best Practices**: Code comments, error handling, validation

---
