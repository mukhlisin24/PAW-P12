<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    $photo = $_FILES['photo']['name'];
    $target = 'uploads/' . basename($photo);

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        $sql = "INSERT INTO students (name, email, jurusan, photo) VALUES ('$name', '$email', '$jurusan', '$photo')";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    } else {
        echo 'Upload gagal!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Tambah Mahasiswa</h2>
        <form method="POST" enctype="multipart/form-data">
            Nama: <input type="text" name="name" required><br>
            Email: <input type="email" name="email" required><br>
            Jurusan: <input type="text" name="jurusan" required><br>
            Foto: <input type="file" name="photo" required><br>
            <button type="submit" name="submit">Simpan</button>
        </form>
    </div>
</body>

</html>