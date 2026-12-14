
<?php
session_start();

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Get and trim form data
$nama = trim($_POST['nama'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');

// Server-side validation
if (
    $nama === '' ||
    $ic === '' ||
    $email === '' ||
    $telefon === '' ||
    $tujuan === ''
) {
    header("Location: index.php?error=1");
    exit();
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?error=1");
    exit();
}

// Store the complete form in the session
$_SESSION['borang'] = [
    'nama' => $nama,
    'ic' => $ic,
    'email' => $email,
    'telefon' => $telefon,
    'tujuan' => $tujuan
];

// Store only non-sensitive information in a cookie
$cookieData = json_encode([
    'nama' => $nama,
    'tujuan' => $tujuan
], JSON_UNESCAPED_UNICODE);

setcookie(
    'borang_ringkas',
    $cookieData,
    [
        'expires' => time() + 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]
);

// Connect to MySQL
mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "db_permohonan"
);

if ($conn->connect_error) {
    // Keep the session data but report the database error
    http_response_code(500);
    exit(
        "Sambungan MySQL gagal. Pastikan database db_permohonan telah dibuat."
    );
}

$conn->set_charset("utf8mb4");

// Save form data using a prepared statement
$sql = "INSERT INTO permohonan
        (nama, ic, email, telefon, tujuan)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $conn->close();
    http_response_code(500);
    exit("Ralat menyediakan arahan SQL.");
}

$stmt->bind_param(
    "sssss",
    $nama,
    $ic,
    $email,
    $telefon,
    $tujuan
);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    // Redirect after successful submission
    header("Location: index.php?submitted=1");
    exit();
}

$stmt->close();
$conn->close();

http_response_code(500);
exit("Data gagal disimpan ke dalam MySQL.");
?>
