<?php
require_once 'pdo.php';
include 'header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>About ShoeStore Secure Portal</h1>
        <p>A demonstration of modern, secure web development.</p>
    </div>
</section>

<section class="about-content">
    <div class="container">
        <div class="about-grid">
            <div class="about-section">
                <h2>Project Concept</h2>
                <p>The ShoeStore Secure Portal is a comprehensive web application designed to showcase a modern online retail experience focused on security and usability. It demonstrates the integration of a backend database with a responsive frontend interface.</p>
            </div>
            
            <div class="about-section">
                <h2>Technologies Used</h2>
                <ul class="tech-list">
                    <li><strong>PHP 8.x:</strong> Server-side logic and session management.</li>
                    <li><strong>MySQL:</strong> Relational database for product and user data.</li>
                    <li><strong>PDO:</strong> Secure database interaction using prepared statements.</li>
                    <li><strong>HTML5 & CSS3:</strong> Modern semantic layout and responsive design (Flexbox & Grid).</li>
                    <li><strong>JavaScript ES6:</strong> Enhanced interactivity and form validation.</li>
                    <li><strong>Password Hashing:</strong> Secure storage of user credentials using <code>password_hash()</code>.</li>
                </ul>
            </div>

            <div class="about-section">
                <h2>Assignment Objectives</h2>
                <ol>
                    <li>Implement a secure authentication system.</li>
                    <li>Practice modular PHP architecture (header, footer, database includes).</li>
                    <li>Demonstrate CRUD operations (Read) from a MySQL database.</li>
                    <li>Ensure mobile responsiveness and professional aesthetics.</li>
                    <li>Prevent common vulnerabilities like SQL Injection and XSS.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
