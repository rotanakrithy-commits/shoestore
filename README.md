# ShoeStore Secure Portal

A modern, secure online shoe store prototype built with PHP 8.x and MySQL.

## 🚀 Features
- **Secure Authentication:** Login system with password hashing (`password_hash`) and session management.
- **PDO Prepared Statements:** Complete protection against SQL injection.
- **Responsive Design:** Mobile-first layout using CSS Flexbox and Grid.
- **Interactive UI:** JavaScript-powered navigation, password toggles, and scroll animations.
- **Modular Architecture:** Clean PHP structure with reusable header, footer, and database components.
- **XSS Prevention:** Output sanitization using `htmlspecialchars`.

## 🛠️ Technologies
- **Backend:** PHP 8.x
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript (ES6)
- **Icons:** Font Awesome 6.0
- **Fonts:** Google Fonts (Poppins)

## 📋 Setup Instructions
1. **Environment:** Ensure you have a local server environment like XAMPP, WAMP, or MAMP installed.
2. **Database Setup:**
   - Open PHPMyAdmin or your MySQL client.
   - Create a new database named `secure_portal`.
   - Import the `setup.sql` file provided in the project root.
3. **Configuration:**
   - Open `pdo.php` and verify the database credentials (default is `root` with no password).
4. **Run Application:**
   - Move the project folder to your server's root directory (e.g., `htdocs` for XAMPP).
   - Navigate to `http://localhost/shoestore` in your browser.
5. **Login Credentials:**
   - **Username:** `admin`
   - **Password:** `admin1234`

## 📁 Project Structure
- `index.php`: Home page with hero banner and featured products.
- `products.php`: Secure product catalog (requires login).
- `login.php`: Secure login form with validation.
- `about.php`: Project information and objectives.
- `pdo.php`: Database connection and utility functions.
- `header.php` / `footer.php`: Reusable layout components.
- `style.css`: Modern styling and animations.
- `script.js`: Frontend interactivity.
- `setup.sql`: Database schema and sample data.

## 🔒 Security Measures
- **Password Hashing:** Uses `password_hash()` for storage and `password_verify()` for authentication.
- **Prepared Statements:** All database queries use PDO prepared statements to prevent SQL Injection.
- **Session Security:** `session_regenerate_id(true)` is called upon login to prevent session fixation.
- **Output Escaping:** Custom `h()` function used to sanitize all data rendered in HTML to prevent XSS.
