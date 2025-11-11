<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];
    $photo = $row['photo'];

    if ($_FILES['photo']['name']) {
        $photo = $_FILES['photo']['name'];
        $target = 'uploads/' . basename($photo);
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    }

    $updateSql = "UPDATE students SET name='$name', email='$email', jurusan='$jurusan', photo='$photo' WHERE id=$id";
    if (mysqli_query($conn, $updateSql)) {
        header('Location: index.php');
    } else {
        echo 'Error: ' . mysqli_error($conn);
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
        <h2>Edit Mahasiswa</h2>
        <form method="POST" enctype="multipart/form-data">
            Nama: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>
            Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
            Jurusan: <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>" required><br>
            Foto Sekarang: <img src="uploads/<?php echo $row['photo']; ?>" width="80"><br><br>
            Ganti Foto: <input type="file" name="photo">
            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>

</html>