<?php
include 'db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$countSql = "SELECT COUNT(*) AS total FROM students WHERE name LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$total = $countRow['total'];
$pages = ceil($total / $limit);

$sql = "SELECT * FROM students WHERE name LIKE '%$search%' LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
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
        <h2>Data Mahasiswa</h2>

        <form method="GET">
            <input type="text" name="search" placeholder="Cari nama..." value="<?php echo $search; ?>">
            <button type="submit">Cari</button>
        </form>

        <button><a href="add.php">Tambah Mahasiswa</a></button>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jurusan</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['jurusan']; ?></td>
                    <td><img src="uploads/<?php echo $row['photo']; ?>" width="80"></td>
                    <td>
                        <button><a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a></button>
                        <button><a href="delete.php?id=<?php echo $row['id']; ?>">Hapus</a></button>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <div class="pagination">
            <?php for ($i = 1; $i <= $pages; $i++) { ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
            <?php } ?>
        </div>
    </div>
</body>

</html>