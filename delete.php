<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT photo FROM students WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

unlink('uploads/' . $row['photo']); // hapus file foto

$deleteSql = "DELETE FROM students WHERE id=$id";
if (mysqli_query($conn, $deleteSql)) {
    header('Location: index.php');
} else {
    echo 'Gagal menghapus data!';
}
?>