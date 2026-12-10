
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = htmlspecialchars($_POST['nama']);
    $ic = htmlspecialchars($_POST['ic']);
    $email = htmlspecialchars($_POST['email']);
    $telefon = htmlspecialchars($_POST['telefon']);
    $tujuan = htmlspecialchars($_POST['tujuan']);

} else {

    header("Location: index.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <title>Maklumat Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card p-4">

        <h3 class="text-center text-success mb-4">
            Permohonan Berjaya Dihantar!
        </h3>

        <p><strong>Nama Penuh:</strong> <?php echo $nama; ?></p>

        <p><strong>No. Kad Pengenalan:</strong> <?php echo $ic; ?></p>

        <p><strong>Alamat Email:</strong> <?php echo $email; ?></p>

        <p><strong>No. Telefon:</strong> <?php echo $telefon; ?></p>

        <p><strong>Tujuan Permohonan:</strong> <?php echo nl2br($tujuan); ?></p>

        <a href="index.php" class="btn btn-primary">
            Back to Home
        </a>

    </div>

</div>

</body>
</html>
