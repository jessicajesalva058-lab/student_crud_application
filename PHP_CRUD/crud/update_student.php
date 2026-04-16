<?php
include '../db_config/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get POST data
    $id = intval($_POST['id']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $age = intval($_POST['age']);

    // Validate input
    if (empty($first_name) || empty($last_name) || $age <= 0 || $id <= 0) {
        header('Location: pages/edit_page.php?id=' . $id . '&error=' . urlencode('Please fill in all fields with valid data'));
        exit;
    }

    // Check if student exists
    $check_sql = "SELECT id FROM students WHERE id = ?";
    $check_stmt = mysqli_prepare($connection, $check_sql);

    if ($check_stmt) {
        mysqli_stmt_bind_param($check_stmt, "i", $id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (!mysqli_fetch_assoc($check_result)) {
            mysqli_stmt_close($check_stmt);
            mysqli_close($connection);
            header('Location: ../index.php?error=' . urlencode('Student not found'));
            exit;
        }
        mysqli_stmt_close($check_stmt);
    }

    // Prepare and execute update query
    $sql = "UPDATE students SET first_name = ?, last_name = ?, age = ? WHERE id = ?";
    $stmt = mysqli_prepare($connection, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssii", $first_name, $last_name, $age, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: ../index.php?success=' . urlencode('Student updated successfully!'));
            exit;
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: pages/edit_page.php?id=' . $id . '&error=' . urlencode('Error updating student'));
            exit;
        }
    } else {
        mysqli_close($connection);
        header('Location: pages/edit_page.php?id=' . $id . '&error=' . urlencode('Error preparing statement'));
        exit;
    }
} else {
    header('Location: ../index.php?error=' . urlencode('Invalid request method'));
    exit;
}
?>