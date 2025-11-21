<!DOCTYPE html>
<html>
<head>
    <title>Update TP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<div class="container">
    <?php
    // enable error reporting temporarily to help diagnose why the page may not load
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include "koneksi.php";

    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if (isset($_GET ['id_TP'])) {
        $id_TP = htmlspecialchars($_GET['id_TP']);
        
        $sql = "select * from tpmodul where id_TP='$id_TP'";
        // use $kon (the connection variable from koneksi.php), not $conn
        $hasil = mysqli_query($kon, $sql);
        $data = mysqli_fetch_assoc($hasil);

    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_TP =htmlspecialchars($_POST["id_TP"]);
        $Judul = input($_POST["Judul"]);
        $Sub_Judul = input($_POST["Sub_Judul"]);
        $Kategori = input($_POST["Kategori"]);
        $Tanggal_Post = input($_POST["Tanggal_Post"]);
        $Deadline_TP = input($_POST["Deadline_TP"]);
        $Deskripsi_TP = input($_POST["Deskripsi_TP"]);

        $sql = "update tpmodul set Judul='$Judul', Sub_Judul='$Sub_Judul', Kategori='$Kategori', Tanggal_Post='$Tanggal_Post', Deadline_TP='$Deadline_TP', Deskripsi_TP='$Deskripsi_TP' where id_TP='$id_TP'";

        $hasil = mysqli_query($kon, $sql);

        if ($hasil) {
            header("Location: index.php");
        } else {
            echo "<div class='alert alert-danger'>Data gagal diupdate.</div>";
        }
    }

    ?>
    <h2><center>Update TP</center></h2>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <div class="form-group">
            <label for="id_TP">ID TP:</label>
            <input type="text" class="form-control" id="id_TP" name="id_TP" value="<?php echo $data['id_TP']; ?>" readonly>
        </div>
        <div class="form-group">
            <label for="Judul">Judul:</label>
            <input type="text" class="form-control" id="Judul" name="Judul" value="<?php echo $data['Judul']; ?>" required>
        </div>
        <div class="form-group">
            <label for="Sub_Judul">Sub Judul:</label>
            <input type="text" class="form-control" id="Sub_Judul" name="Sub_Judul" value="<?php echo $data['Sub_Judul']; ?>" required>
        </div>
        <div class="form-group">
            <label for="Kategori">Kategori:</label>
            <input type="text" class="form-control" id="Kategori" name="Kategori" value="<?php echo $data['Kategori']; ?>" required>
        </div>
        <div class="form-group">
            <label for="Tanggal_Post">Tanggal Post:</label>
            <input type="date" class="form-control" id="Tanggal_Post" name="Tanggal_Post" value="<?php echo $data['Tanggal_Post']; ?>" required>
        </div>
        <div class="form-group">
            <label for="Deadline_TP">Deadline TP:</label>
            <input type="date" class="form-control" id="Deadline_TP" name="Deadline_TP" value="<?php echo $data['Deadline_TP']; ?>" required>
        </div>
        <div class="form-group">
            <label for="Deskripsi_TP">Deskripsi TP:</label>
            <textarea class="form-control" id="Deskripsi_TP" name="Deskripsi_TP" required><?php echo $data['Deskripsi_TP']; ?></textarea>
        </div>
        <br>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
</body>
</html>
