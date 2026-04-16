<?php
include '../../db_config/dbconn.php';

// Add error handling for database connection issues
try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate input
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        header('Location: ../register.php?error=' . urlencode('Please fill in all fields'));
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../register.php?error=' . urlencode('Please enter a valid email address'));
        exit;
    }

    // Validate password length
    if (strlen($password) < 6) {
        header('Location: ../register.php?error=' . urlencode('Password must be at least 6 characters long'));
        exit;
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        header('Location: ../register.php?error=' . urlencode('Passwords do not match'));
        exit;
    }

    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = mysqli_prepare($connection, $check_sql);

    if ($check_stmt) {
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_fetch_assoc($result)) {
            mysqli_stmt_close($check_stmt);
            mysqli_close($connection);
            header('Location: ../register.php?error=' . urlencode('Email already exists. Please use a different email.'));
            exit;
        }
        mysqli_stmt_close($check_stmt);
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($connection, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed_password);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: ../register.php?success=' . urlencode('Registration successful! You can now login.'));
            exit;
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: ../register.php?error=' . urlencode('Error creating account: ' . mysqli_error($connection)));
            exit;
        }
    } else {
        mysqli_close($connection);
        header('Location: ../register.php?error=' . urlencode('Database error'));
        exit;
    }
} else {
    header('Location: ../register.php?error=' . urlencode('Invalid request method'));
    exit;
}
} catch (mysqli_sql_exception $e) {
    // Handle MySQL errors
    error_log("MySQL Error: " . $e->getMessage());
    header('Location: ../register.php?error=' . urlencode('Database connection error. Please try again.'));
    exit;
} catch (Exception $e) {
    // Handle other errors
    error_log("General Error: " . $e->getMessage());
    header('Location: ../register.php?error=' . urlencode('An error occurred. Please try again.'));
    exit;
}
?>