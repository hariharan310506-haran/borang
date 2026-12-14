
<?php
session_start();

$message = "";
$messageType = "info";
$action = $_GET['action'] ?? "";

// MySQL connection settings
$host = "localhost";
$user = "root";
$password = "";
$database = "db_permohonan";

// Connect to the database when needed
function connectDatabase()
{
    global $host, $user, $password, $database;

    mysqli_report(MYSQLI_REPORT_OFF);

    $conn = new mysqli($host, $user, $password, $database);

    if ($conn->connect_error) {
        return false;
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}

// SESSION BUTTON
if ($action === "session") {
    if (isset($_SESSION['borang'])) {
        $message = "Data borang berjaya diambil daripada Session.";
        $messageType = "success";
    } else {
        $message = "Tiada data borang dalam Session. Sila hantar borang dahulu.";
        $messageType = "warning";
    }
}

// COOKIES BUTTON
if ($action === "cookies") {
    if (isset($_COOKIE['borang_ringkas'])) {
        $message = "Cookie berjaya dibaca.";
        $messageType = "success";
    } else {
        $message = "Tiada Cookie. Sila hantar borang dahulu.";
        $messageType = "warning";
    }
}

// MYSQL BUTTON
if ($action === "mysql") {
    $conn = connectDatabase();

    if ($conn === false) {
        $message = "Sambungan MySQL gagal. Pastikan MySQL aktif dan database db_permohonan telah dibuat.";
        $messageType = "danger";
    } else {
        $result = $conn->query(
            "SELECT * FROM permohonan ORDER BY id DESC"
        );

        if ($result) {
            $message = "Sambungan MySQL berjaya.";
            $messageType = "success";
        } else {
            $message = "Ralat mendapatkan data: " . $conn->error;
            $messageType = "danger";
        }
    }
}

// FORM SUBMISSION STATUS
if (isset($_GET['submitted'])) {
    $message = "Permohonan berjaya dihantar!";
    $messageType = "success";
}

// FORM VALIDATION ERROR
if (isset($_GET['error'])) {
    $message = "Sila lengkapkan semua maklumat dengan betul.";
    $messageType = "danger";
}

require 'borang.view.php';

// Close database connection if it was opened
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
