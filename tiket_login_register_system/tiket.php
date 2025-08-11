<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
if (!isset($_SESSION['user_id'])) {
  die('User belum login.');
}


$pemesanan_berhasil = false;
$data_pemesanan = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama = $_POST['nama'];
    $stasiun_asal = $_POST['stasiun_asal'];
    $stasiun_tujuan = $_POST['stasiun_tujuan'];
    $tanggal = $_POST['tanggal'];
    $kursi = $_POST['kursi'];
    $jumlah_tiket = $_POST['jumlah_tiket'];
    $metode = $_POST['metode'];

    $harga_per_tiket = 25000;
    $jumlah_bayar = $jumlah_tiket * $harga_per_tiket;

    // Simpan ke tabel pemesanan
    $stmt = $conn->prepare("INSERT INTO pemesanan (user_id, tujuan, tanggal_keberangkatan, jumlah_tiket, status_pembayaran, tipe_kursi) VALUES (?, ?, ?, ?, 'lunas', ?)");
    $tujuan_kota = $stasiun_asal . " ke " . $stasiun_tujuan;
    $stmt->bind_param("issis", $user_id, $tujuan_kota, $tanggal, $jumlah_tiket, $kursi);
    $stmt->execute();
    $pemesanan_id = $stmt->insert_id;

    // Simpan penumpang
    $stmt_penumpang = $conn->prepare("INSERT INTO penumpang (pemesanan_id, nama_penumpang) VALUES (?, ?)");
    $stmt_penumpang->bind_param("is", $pemesanan_id, $nama);
    $stmt_penumpang->execute();

    // Simpan pembayaran
    $stmt_bayar = $conn->prepare("INSERT INTO pembayaran (pemesanan_id, metode_pembayaran, jumlah_bayar) VALUES (?, ?, ?)");
    $stmt_bayar->bind_param("isd", $pemesanan_id, $metode, $jumlah_bayar);
    $stmt_bayar->execute();

    // Siapkan data untuk ditampilkan
    $data_pemesanan = [
        'nama' => $nama,
        'stasiun_asal' => $stasiun_asal,
        'stasiun_tujuan' => $stasiun_tujuan,
        'tanggal' => $tanggal,
        'kursi' => $kursi,
        'metode' => $metode,
        'jumlah_tiket' => $jumlah_tiket,
        'total_harga' => $jumlah_bayar
    ];
    $pemesanan_berhasil = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesan Tiket</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    select, input[type="text"], input[type="date"], input[type="number"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 6px;
      border: 1px solid #aaa;
      font-size: 14px;
    }
    button {
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      width: 100%;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }
    button:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php if (!$pemesanan_berhasil): ?>
    <h2>Form Pemesanan Tiket</h2>
    <form method="POST">
      <label>Nama Penumpang</label>
      <input type="text" name="nama" required>

      <label>Kota Stasiun Asal</label>
      <select name="stasiun_asal" required>
        <option value="Bogor">Bogor</option>
        <option value="Jakarta">Jakarta</option>
        <option value="Bekasi">Bekasi</option>
        <option value="Bandung">Bandung</option>
      </select>

      <label>Kota Stasiun Tujuan</label>
      <select name="stasiun_tujuan" required>
        <option value="Surabaya">Surabaya</option>
        <option value="Semarang">Semarang</option>
        <option value="Yogyakarta">Yogyakarta</option>
        <option value="Malang">Malang</option>
      </select>

      <label>Tanggal Keberangkatan</label>
      <input type="date" name="tanggal" required>

      <label>Pilih Kursi</label>
      <select name="kursi" required>
        <option value="Reguler">Reguler</option>
        <option value="VIP">VIP</option>
      </select>

      <label>Jumlah Tiket</label>
      <input type="number" name="jumlah_tiket" min="1" required>

      <label>Metode Pembayaran</label>
      <select name="metode" required>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="E-Wallet">E-Wallet</option>
        <option value="Kartu Kredit">Kartu Kredit</option>
      </select>

      <button type="submit">Pesan Tiket</button>
    </form>
    <?php else: ?>
    <h2>Pemesanan Berhasil!</h2>
    <p><strong>Nama Penumpang:</strong> <?= htmlspecialchars($data_pemesanan['nama']) ?></p>
    <p><strong>Stasiun Asal:</strong> <?= htmlspecialchars($data_pemesanan['stasiun_asal']) ?></p>
    <p><strong>Stasiun Tujuan:</strong> <?= htmlspecialchars($data_pemesanan['stasiun_tujuan']) ?></p>
    <p><strong>Tanggal Keberangkatan:</strong> <?= htmlspecialchars($data_pemesanan['tanggal']) ?></p>
    <p><strong>Kursi:</strong> <?= htmlspecialchars($data_pemesanan['kursi']) ?></p>
    <p><strong>Jumlah Tiket:</strong> <?= htmlspecialchars($data_pemesanan['jumlah_tiket']) ?></p>
    <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($data_pemesanan['metode']) ?></p>
    <p><strong>Total Bayar:</strong> Rp <?= number_format($data_pemesanan['total_harga'], 0, ',', '.') ?></p>

    <div style="margin-top: 20px;">
      <h4>Barcode Tiket</h4>
      <img src="barcode.jpg" alt="Barcode Tiket" style="max-width:100%; border:1px solid #aaa; padding:10px;">
    </div>
    <?php endif; ?>
  </div>
</body>
</html>
