<?php
// Enable error reporting for development (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set JSON response headers for better error handling
header('Content-Type: text/html; charset=utf-8');

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Validate and sanitize POST data using filter_input
    $firstName = filter_input(INPUT_POST, 'firstName', FILTER_SANITIZE_STRING);
    $lastName = filter_input(INPUT_POST, 'lastName', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    // Validate that all fields are not empty
    $errors = [];

    if (empty($firstName)) {
        $errors[] = 'First Name is required';
    }

    if (empty($lastName)) {
        $errors[] = 'Last Name is required';
    }

    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }

    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long';
    }

    // If there are validation errors, display them
    if (!empty($errors)) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registration Error</title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
            <div class="container">
                <div class="form-wrapper">
                    <div style="background-color: #ffebee; color: #c62828; padding: 20px; border-radius: 6px; border-left: 4px solid #c62828;">
                        <h2>Registration Failed</h2>
                        <ul style="margin-top: 10px; margin-left: 20px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <p style="text-align: center; margin-top: 20px;">
                        <a href="index.html" style="color: #667eea; text-decoration: none; font-weight: 600;">← Back to Registration Form</a>
                    </p>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }

    // If validation passes, display success message
    // Using htmlspecialchars to prevent XSS attacks
    $displayName = htmlspecialchars($firstName . ' ' . $lastName, ENT_QUOTES, 'UTF-8');
    $displayEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Successful</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <div class="form-wrapper">
                <div class="success-message">
                    <h2>✓ Registration Successful!</h2>
                    <p><strong>Name:</strong> <?php echo $displayName; ?></p>
                    <p><strong>Email:</strong> <?php echo $displayEmail; ?></p>
                </div>
                <p style="text-align: center; margin-top: 20px;">
                    <a href="index.html" style="color: #667eea; text-decoration: none; font-weight: 600;">← Back to Registration Form</a>
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;

} else {
    // If not a POST request, redirect to index.html
    header('Location: index.html');
    exit;
}
?>
