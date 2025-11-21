<!DOCTYPE html>
<html>
<head>
    <title>Nambah TP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<div class="container">
    <?php
    include "koneksi.php";

    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_TP = input($_POST["id_TP"]);
        $Judul = input($_POST["Judul"]);
        $Sub_Judul = input($_POST["Sub_Judul"]);
        $Kategori = input($_POST["Kategori"]);
        $Tanggal_Post = input($_POST["Tanggal_Post"]);
        $Deadline_TP = input($_POST["Deadline_TP"]);
        $Deskripsi_TP = input($_POST["Deskripsi_TP"]);

        $sql = "insert into tpmodul (id_TP, Judul, Sub_Judul, Kategori, Tanggal_Post, Deadline_TP, Deskripsi_TP)
                values
                ('$id_TP', '$Judul', '$Sub_Judul', '$Kategori', '$Tanggal_Post', '$Deadline_TP', '$Deskripsi_TP')";

        $hasil = mysqli_query($kon, $sql);

        if ($hasil) {
            header("Location: index.php");
        } else {
            echo "<div class='alert alert-danger'>Data gagal disimpan.</div>";
        }
    }
    ?>

    <h2>Tambah TP</h2>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <div class="mb-3">
            <label for="id_TP" class="form-label">ID TP:</label>
            <input type="text" class="form-control" id="id_TP" name="id_TP" required>
        </div>
        <div class="mb-3">
            <label for="Judul" class="form-label">Judul:</label>
            <input type="text" class="form-control" id="Judul" name="Judul" required>
        </div>
        <div class="mb-3">
            <label for="Sub_Judul" class="form-label">Sub Judul:</label>
            <input type="text" class="form-control" id="Sub_Judul" name="Sub_Judul" required>
        </div>
        <div class="mb-3">
            <label for="Kategori" class="form-label">Kategori:</label>
            <input type="text" class="form-control" id="Kategori" name="Kategori" required>
        </div>
        <div class="mb-3">
            <label for="Tanggal_Post" class="form-label">Tanggal Post:</label>
            <input type="date" class="form-control" id="Tanggal_Post" name="Tanggal_Post" required>
        </div>
        <div class="mb-3">
            <label for="Deadline_TP" class="form-label">Deadline TP:</label>
            <input type="date" class="form-control" id="Deadline_TP" name="Deadline_TP" required>
        </div>
        <div class="mb-3">
            <label for="Deskripsi_TP" class="form-label">Deskripsi TP:</label>
            <textarea class="form-control" id="Deskripsi_TP" name="Deskripsi_TP" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
