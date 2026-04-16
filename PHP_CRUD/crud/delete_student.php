<?php
include '../db_config/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get POST data
    $id = intval($_POST['id']);

    // Validate input
    if ($id <= 0) {
        header('Location: ../index.php?error=' . urlencode('Invalid student ID'));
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

    // Prepare and execute delete query
    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = mysqli_prepare($connection, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: ../index.php?success=' . urlencode('Student deleted successfully!'));
            exit;
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: ../index.php?error=' . urlencode('Error deleting student'));
            exit;
        }
    } else {
        mysqli_close($connection);
        header('Location: ../index.php?error=' . urlencode('Error preparing statement'));
        exit;
    }
} else {
    header('Location: ../index.php?error=' . urlencode('Invalid request method'));
    exit;
}
?>