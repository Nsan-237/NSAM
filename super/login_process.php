<?php
/**
 * Simple login process placeholder.
 * Redirects to the pledge wall upon "Sign In".
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // In a real application, you would verify credentials here.
    // For this demonstration, we'll just redirect as requested.

    // ob_start() to prevent header errors
    ob_start();
    header("Location: ../pledge_wall.php");
    echo '<script>window.location.href="../pledge_wall.php";</script>';
    ob_end_flush();
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>