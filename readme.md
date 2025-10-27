# Blog Application - Setup Instructions

## Prerequisites
- XAMPP installed (Apache + MySQL)
- Web browser
- Text editor (optional, for viewing code)

## Installation Steps

### Step 1: Start XAMPP Services
1. Open XAMPP Control Panel
2. Start **Apache** service
3. Start **MySQL** service

### Step 2: Database Setup

#### Method 1: Using phpMyAdmin (Recommended)
1. Open your web browser
2. Navigate to: http://localhost/phpmyadmin
3. Click on the **SQL** tab at the top
4. zfrom this folder
5. Copy its entire content
6. Paste it into the SQL query box in phpMyAdmin
7. Click **Go** to execute

#### Method 2: Using MySQL Command Line
1. Open XAMPP Control Panel
2. Click **Shell** button
3. Run these commands:
   ```bash
   mysql -u root -p
   ```
   (Press Enter if no password is set)

4. Then execute:
   ```bash
   source C:/xampp/htdocs/blog_app/complete_database_setup.sql
   ```

### Step 3: Verify Database Setup
1. Go back to phpMyAdmin: http://localhost/phpmyadmin
2. Look for `blog_app` database in the left sidebar
3. Click on it
4. You should see two tables:
   - `users` (contains registered users)
   - `blogs` (contains blog posts)

### Step 4: Access the Application
1. Open your web browser
2. Navigate to: http://localhost/blog_app/
3. You'll be redirected to the login page

## Test Accounts
The database setup includes sample accounts you can use:

- **Email:** john@example.com
  **Password:** password123

- **Email:** jane@example.com
  **Password:** password123

## Application Features

### Authentication
- **Register:** Create a new account with username, email, and password
- **Login:** Access your account using email and password
- **Logout:** End your session securely

### Blog Management
- **View Blogs:** See all blog posts on the home page
- **Create Blog:** Write new blog posts using the Markdown editor
- **Edit Blog:** Update your own blog posts
- **Delete Blog:** Remove your own blog posts
- **Authorization:** Only blog authors can edit or delete their posts

### Markdown Support
- Create rich content using Markdown syntax
- Live preview while writing
- Syntax highlighting for code blocks
- Support for:
  - Headings (# ## ###)
  - Bold (**text**) and Italic (*text*)
  - Lists (ordered and unordered)
  - Links and Images
  - Code blocks with syntax highlighting
  - Blockquotes
  - Tables

## File Structure
```
blog_app/
├── index.php                      # Entry point (redirects to login or home)
├── login.php                      # User login page
├── register.php                   # User registration page
├── logout.php                     # Logout handler
├── home.php                       # Main page showing all blogs
├── create_blog.php                # Create new blog post
├── edit_blog.php                  # Edit existing blog post
├── view_blog.php                  # View single blog post
├── db.php                         # Database connection
├── blog.css                       # Main stylesheet
├── login.css                      # Login page styles
├── register.css                   # Register page styles
├── complete_database_setup.sql    # Database setup script
└── setup_instructions.md          # This file
```

## Troubleshooting

### Cannot connect to database
- Make sure MySQL service is running in XAMPP
- Check that database name in `db.php` matches the one created (blog_app)
- Verify credentials: username=root, password=(empty)

### Page shows blank or errors
- Make sure Apache is running in XAMPP
- Check that all files are in the correct directory: `C:/xampp/htdocs/blog_app/`
- Enable PHP error display by checking XAMPP logs

### Cannot login
- Make sure you ran the database setup SQL file
- Try using the test accounts provided above
- Or register a new account

### Markdown not rendering
- Make sure you have internet connection (CDN libraries are used)
- Check browser console for JavaScript errors
- Clear browser cache and reload

## Security Notes
This application is designed for **local development and learning purposes only**.

For production use, you should:
- Implement password hashing (use PHP `password_hash()`)
- Add CSRF protection
- Use prepared statements (already implemented)
- Enable HTTPS
- Add input validation and sanitization
- Implement rate limiting
- Use environment variables for database credentials

## Support
If you encounter any issues:
1. Check the XAMPP Apache and MySQL logs
2. Enable PHP error reporting
3. Verify all files are in the correct directory
4. Make sure the database was set up correctly

Enjoy your blog application!


