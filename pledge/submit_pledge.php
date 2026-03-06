<?php
/**
 * Simple placeholder for pledge submission.
 * Updated to save to JSON and redirect.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname']);
    $city = htmlspecialchars($_POST['city']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $social = htmlspecialchars($_POST['social']);
    $date = date("Y-m-d H:i:s");

    $new_pledge = [
        "fullname" => $fullname,
        "city" => $city,
        "email" => $email,
        "phone" => $phone,
        "social" => $social,
        "date" => $date
    ];

    $file = '../pledges.json';
    $current_data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    if (!is_array($current_data))
        $current_data = [];

    $current_data[] = $new_pledge;
    file_put_contents($file, json_encode($current_data, JSON_PRETTY_PRINT));

    // Redirect to the pledge wall
    ob_start();
    header("Location: ../pledge_wall.php");
    echo '<script>window.location.href="../pledge_wall.php";</script>';
    ob_end_flush();
    exit();
} else {
    header("Location: pledge.html");
    exit();
}
?>