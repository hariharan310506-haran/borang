
<?php

session_start();

$message = "";
$messageType = "info";

// SESSION
if (isset($_GET['action']) && $_GET['action'] == "session") {

    $_SESSION['nama'] = "Hariharan";

    $message = "Session created successfully! Welcome, " . $_SESSION['nama'];
}

// COOKIES
if (isset($_GET['action']) && $_GET['action'] == "cookies") {

    if (isset($_COOKIE['username'])) {

        $message = "Cookie is working! Username: " . $_COOKIE['username'];

    } else {

        setcookie("username", "Hariharan", time() + 3600, "/");

        header("Location: index.php?action=cookies&saved=1");
        exit();
    }
}

// COOKIE CONFIRMATION
if (isset($_GET['saved'])) {

    $message = "Cookie created successfully!";
}

// MYSQL
if (isset($_GET['action']) && $_GET['action'] == "mysql") {

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = new mysqli("localhost", "root", "");

    if ($conn->connect_error) {

        $message = "MySQL Connection Failed: " . $conn->connect_error;
        $messageType = "danger";

    } else {

        $message = "MySQL Connected Successfully!";

        $conn->close();
    }
}

// FORM SUBMISSION MESSAGE
if (isset($_GET['submitted'])) {

    $message = "Permohonan berjaya dihantar!";
    $messageType = "success";
}

// FORM ERROR MESSAGE
if (isset($_GET['error'])) {

    $message = "Sila lengkapkan semua maklumat!";
    $messageType = "danger";
}

// LOAD VIEW FILE
require 'borang.view.php';

?>
