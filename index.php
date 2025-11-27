<?php
require 'config/config.php';


$stmt = $pdo->prepare("SELECT * FROM hewan ORDER BY id DESC");
$stmt->execute();
$hewan = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Padalarang Pet House</title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
</head>
<body>
<h1>Padalarang Pet House</h1>
<h2>Daftar Hewan</h2>
<a href="create.php" class="btn">Tambah Hewan</a>

<?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] == 'added'): ?>
        <div class="alert success">Data berhasil ditambahkan!</div>
    <?php elseif ($_GET['status'] == 'edited'): ?>
        <div class="alert info">Data berhasil diubah!</div>
    <?php elseif ($_GET['status'] == 'deleted'): ?>
        <div class="alert danger">Data berhasil dihapus!</div>
    <?php endif; ?>
<?php endif; ?>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Hewan</th>
        <th>Jenis</th>
        <th>Umur</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>
    <?php 
    $no = 1;
    foreach ($hewan as $row): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_hewan']; ?></td>
            <td><?= $row['jenis_hewan']; ?></td>
            <td><?= $row['umur']; ?></td>
            <td><?= $row['keterangan']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                <a href="delete.php?id=<?= $row['id']; ?>" class="btn-del" onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>

