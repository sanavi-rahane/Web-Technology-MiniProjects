<?php
$conn = new mysqli("localhost", "root", "@sdr2005#sanaviot7", "user_auth_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start(); // Start session globally
?>
<!-- 
1. Place the Files in the Correct Location
Go to your XAMPP installation folder (usually C:\xampp).

Open the htdocs folder.

Create a new folder named auth_system.

Save all the files we created (config.php, register.php, login.php, dashboard.php, logout.php) inside this auth_system folder.

2 Start the XAMPP Services
Open the XAMPP Control Panel.

Click the Start button next to Apache.

Click the Start button next to MySQL.

Wait until both labels turn green.

3. Create the Database via MySQL CLI
Open your Command Prompt (CMD).

Type: mysql -u root -p and press Enter (press Enter again if you don't have a password).

Copy and paste the database setup code:

SQL
CREATE DATABASE user_auth_system;
USE user_auth_system;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
4. Run the System in Your Browser
Now, open your web browser (Chrome, Edge, etc.) and follow this flow:

Register a User: Go to localhost/auth_system/register.php. Fill in a username and password, then click Register.

Login: Go to localhost/auth_system/login.php. Enter the credentials you just created.

Check the Dashboard: Once you login, you will be automatically redirected to dashboard.php.

Test the Cookie:

Close your browser tab.

Open it again and go directly to localhost/auth_system/dashboard.php.

Because of the Cookie we set, it should remember you and not ask for a login again!

Logout: Click the Logout link. This will clear the session and the cookie, taking you back to the login page. -->