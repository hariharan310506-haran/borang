<?php
session_start();

// Ambil data daripada session
$data = $_SESSION['permohonan'] ?? [];

// Ambil status simpanan
$sessionStatus = isset($_SESSION['permohonan']);
$cookieStatus = isset($_COOKIE['nama_permohonan']);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <!-- 3 Button di kanan atas -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="#"
           class="btn btn-primary btn-sm">
           Session
        </a>

        <a href="#"
           class="btn btn-success btn-sm">
           Cookies
        </a>

        <a href="#"
           class="btn btn-dark btn-sm">
           MySQL
        </a>

    </div>

    <!-- Tajuk Borang -->
    <h2 class="text-center mb-4">
        BORANG PERMOHONAN
    </h2>

    <!-- Borang Permohonan -->
    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Penuh</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?= htmlspecialchars($data['nama'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Kad Pengenalan</label>

            <input type="text"
                   name="no_ic"
                   class="form-control"
                   value="<?= htmlspecialchars($data['no_ic'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?= htmlspecialchars($data['email'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Telefon</label>

            <input type="text"
                   name="telefon"
                   class="form-control"
                   value="<?= htmlspecialchars($data['telefon'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tujuan Permohonan</label>

            <textarea name="tujuan"
                      class="form-control"
                      rows="4"
                      required><?= htmlspecialchars($data['tujuan'] ?? '') ?></textarea>
        </div>

        <!-- Submit -->
        <div class="d-grid">
            <button type="submit"
                    class="btn btn-primary">
                Submit
            </button>
        </div>

    </form>

</div>

</body>
</html>