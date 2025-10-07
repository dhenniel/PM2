<?php
// Since this file is directly accessed, we manually start the session.
// In a proper router setup, the index.php would handle this, but here we enforce it.
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logistics 1 System Login</title> 
    <link rel="stylesheet" href="css/logistics_styles.css"> 
    <style>
        /* Simple inline style for the login box (move to css/logistics_styles.css later) */
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f4; }
        /* Using a more fitting color for logistics/supply chain, like a deep blue/green */
        .login-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0, 0, 0, 0.2); width: 320px; }
        .login-container h2 { text-align: center; margin-bottom: 20px; color: #334e68; } /* Darker heading color */
        .login-container input[type="text"], .login-container input[type="password"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .login-container button { 
            width: 100%; 
            padding: 10px; 
            background-color: #007bff; /* Primary action color */
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            transition: background-color 0.3s;
        }
        .login-container button:hover { background-color: #0056b3; }
        .error-message { color: #dc3545; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Logistics 1: SCPM Login</h2>

    <?php
    // Display error message if set during a failed login attempt
    if (isset($_SESSION['login_error'])) {
        echo '<p class="error-message">❌ ' . htmlspecialchars($_SESSION['login_error']) . '</p>';
        // IMPORTANT: Unset the error immediately after displaying it
        unset($_SESSION['login_error']);
    }
    ?>

    <form action="index.php?controller=Auth&action=login" method="POST">
        
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autocomplete="username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <button type="submit">Secure Log In</button>
    </form>
</div>

</body>
</html>