<?php
require 'config/config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['tambah_hewan'])) {

    $nama_hewan = trim($_POST['nama_hewan']);
    $jenis_hewan = trim($_POST['jenis_hewan']);
    $umur = trim($_POST['umur']);
    $keterangan = trim($_POST['keterangan']);

    if (!empty($nama_hewan) && !empty($jenis_hewan) && !empty($umur) && !empty($keterangan)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO hewan (nama_hewan, jenis_hewan, umur, keterangan) VALUES (:nama, :jenis, :umur, :ket)");
            $stmt->bindParam(':nama', $nama_hewan);
            $stmt->bindParam(':jenis', $jenis_hewan);
            $stmt->bindParam(':umur', $umur);
            $stmt->bindParam(':ket', $keterangan);
            $stmt->execute();
            header("Location: index.php?status=added");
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
    <title>Tambah Hewan</title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
</head>
<body>

<h2>Tambah Hewan</h2>

<form method="POST" action="">
    <label>Nama Hewan</label>
    <input type="text" name="nama_hewan" required>

    <label>Jenis Hewan</label>
    <select name="jenis_hewan" required>
        <option value="">Pilih Jenis Hewan</option>
        <option value="Mamalia">Mamalia</option>
        <option value="Reptil">Reptil</option>
        <option value="Burung">Burung</option>
        <option value="Ikan">Ikan</option>
        <option value="Amfibi">Amfibi</option>
    </select>

    <label>Umur</label>
    <input type="text" name="umur" required>

    <label>Keterangan</label>
    <textarea name="keterangan"></textarea>

    <button type="submit" name="tambah_hewan">Simpan</button>
    <a href="index.php" class="btn-back">Kembali</a>
</form>

</body>
</html>

