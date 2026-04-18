<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
require_once 'Database.php';
$project = new ProjectModel();

// Logika Simpan
if (isset($_POST['simpan'])) {
    $project->create($_POST['judul'], $_POST['deskripsi'], $_FILES['lampiran']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Kolaborasa</title>
</head>
<body>
    <h1>Selamat Datang, <?php echo $_SESSION['user']; ?>!</h1>
    <a href="logout.php">Logout</a>

    <hr>

    <h3>Tambah Data Baru</h3>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" name="judul" placeholder="Judul Proyek" required><br>
        <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>
        <input type="file" name="lampiran" required><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>

    <hr>

    <h3>Daftar Proyek</h3>
    <table border="1">
        <tr>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>File</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = $project->getAll();
        while($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['judul'] ?></td>
            <td><?= $row['deskripsi'] ?></td>
            <td><a href="<?= $row['file_path'] ?>" target="_blank">Lihat File</a></td>
            <td>
                <a href="delete.php?id=<?= $row['id'] ?>">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>