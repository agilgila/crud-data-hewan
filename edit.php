<?php
require 'config/config.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM hewan WHERE id=:id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$data = $stmt->fetch();

if (!$data) {
    die("Data tidak ditemukan");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['edit_hewan'])) {

    $nama_hewan = trim($_POST['nama_hewan']);
    $jenis_hewan = trim($_POST['jenis_hewan']);
    $umur = trim($_POST['umur']);
    $keterangan = trim($_POST['keterangan']);

    if (!empty($nama_hewan) && !empty($jenis_hewan) && !empty($umur) && !empty($keterangan)) {
        try {
            $stmt = $pdo->prepare("UPDATE hewan SET 
                nama_hewan=:nama,
                jenis_hewan=:jenis,
                umur=:umur,
                keterangan=:ket
                WHERE id=:id");

            $stmt->bindParam(':nama', $nama_hewan);
            $stmt->bindParam(':jenis', $jenis_hewan);
            $stmt->bindParam(':umur', $umur);
            $stmt->bindParam(':ket', $keterangan);
            $stmt->bindParam(':id', $id);

            $stmt->execute();
            header("Location: index.php?status=edited");
            exit;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Hewan</title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
</head>
<body>

<h2>Edit Hewan</h2>

<form method="POST" action="">
    <label>Nama Hewan</label>
    <input type="text" name="nama_hewan" value="<?= $data['nama_hewan']; ?>" required>

    <label>Jenis Hewan</label>
    <select name="jenis_hewan" required>
        <option value="Mamalia" <?= $data['jenis_hewan']=="Mamalia"?"selected":""; ?>>Mamalia</option>
        <option value="Reptil" <?= $data['jenis_hewan']=="Reptil"?"selected":""; ?>>Reptil</option>
        <option value="Burung" <?= $data['jenis_hewan']=="Burung"?"selected":""; ?>>Burung</option>
        <option value="Ikan" <?= $data['jenis_hewan']=="Ikan"?"selected":""; ?>>Ikan</option>
        <option value="Amfibi" <?= $data['jenis_hewan']=="Amfibi"?"selected":""; ?>>Amfibi</option>
    </select>


    <label>Umur</label>
    <input type="text" name="umur" value="<?= $data['umur']; ?>" required>

    <label>Keterangan</label>
    <textarea name="keterangan"><?= $data['keterangan']; ?></textarea>

    <button type="submit" name="edit_hewan">Update</button>
    <a href="index.php" class="btn-back">Kembali</a>
</form>

</body>
</html>


