
<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

    <!-- SESSION, COOKIES AND MYSQL BUTTONS -->

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?action=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?action=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?action=mysql"
           class="btn btn-secondary">
            MySQL
        </a>

    </div>

    <!-- DISPLAY MESSAGE -->

    <?php if (!empty($message)) { ?>

        <div class="alert alert-<?php echo $messageType; ?>">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>

    <!-- FORM TITLE -->

    <h3 class="text-center mb-4">
        BORANG PERMOHONAN
    </h3>

    <!-- APPLICATION FORM -->

    <form action="proses.php" method="POST">

        <div class="mb-3">

            <label class="form-label">
                Nama Penuh
            </label>

            <input
                type="text"
                name="nama"
                class="form-control"
                placeholder="Masukkan nama penuh"
                required
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                No. Kad Pengenalan
            </label>

            <input
                type="text"
                name="ic"
                class="form-control"
                placeholder="Masukkan nombor kad pengenalan"
                required
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Alamat Email
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                required
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                No. Telefon
            </label>

            <input
                type="text"
                name="telefon"
                class="form-control"
                placeholder="Masukkan nombor telefon"
                required
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Tujuan Permohonan
            </label>

            <textarea
                name="tujuan"
                class="form-control"
                rows="4"
                placeholder="Nyatakan tujuan permohonan"
                required
            ></textarea>

        </div>

        <!-- SUBMIT BUTTON -->

        <button type="submit" class="btn btn-primary w-100">

            Submit

        </button>

    </form>

</div>

</body>
</html>
