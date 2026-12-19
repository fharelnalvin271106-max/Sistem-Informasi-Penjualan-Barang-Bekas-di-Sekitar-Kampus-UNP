<?php
require_once 'config.php';
require_login();
$page_title = 'Riwayat Transaksi - Marketplace UNP';
$me = $_SESSION['username'];
$admin = is_admin();

$status = $_GET['status'] ?? '';
$daftar = ['selesai', 'dibatalkan'];
$peran = $_GET['peran'] ?? ''; // khusus konsumen: '' (semua), 'beli', 'jual'

$where = [];
$types = '';
$params = [];

// Filter status transaksi (selesai / dibatalkan)
if (in_array($status, $daftar, true)) {
    $where[] = 'o.status = ?';
    $types .= 's';
    $params[] = $status;
} else {
    $status = '';
    $where[] = "o.status IN ('selesai', 'dibatalkan')";
}

// Batasi data jika bukan admin
if (!$admin) {
    if ($peran === 'beli') {
        $where[] = 'o.username_pembeli = ?';
        $types .= 's';
        $params[] = $me;
    } elseif ($peran === 'jual') {
        $where[] = 'p.username_penjual = ?';
        $types .= 's';
        $params[] = $me;
    } else {
        $peran = '';
        $where[] = '(o.username_pembeli = ? OR p.username_penjual = ?)';
        $types .= 'ss';
        $params[] = $me;
        $params[] = $me;
    }
}

$sql = SQL_PESANAN . ' WHERE ' . implode(' AND ', $where) . ' ORDER BY o.created_at DESC';
$rows = db_all($conn, $sql, $types, $params);

// Hitung ringkasan statistik sesuai role
if ($admin) {
    $jml_selesai = (int)db_one($conn, "SELECT COUNT(*) AS c FROM pesanan WHERE status = 'selesai'")['c'];
    $jml_batal   = (int)db_one($conn, "SELECT COUNT(*) AS c FROM pesanan WHERE status = 'dibatalkan'")['c'];
    $total_nilai = (float)db_one($conn, "SELECT COALESCE(SUM(total_harga), 0) AS t FROM pesanan WHERE status = 'selesai'")['t'];
} else {
    $jml_selesai = (int)db_one($conn,
        "SELECT COUNT(*) AS c FROM pesanan o JOIN produk p ON o.id_produk = p.id_produk
         WHERE o.status = 'selesai' AND (o.username_pembeli = ? OR p.username_penjual = ?)",
        'ss', [$me, $me])['c'];
    $jml_batal = (int)db_one($conn,
        "SELECT COUNT(*) AS c FROM pesanan o JOIN produk p ON o.id_produk = p.id_produk
         WHERE o.status = 'dibatalkan' AND (o.username_pembeli = ? OR p.username_penjual = ?)",
        'ss', [$me, $me])['c'];
    $total_nilai = (float)db_one($conn,
        "SELECT COALESCE(SUM(o.total_harga), 0) AS t FROM pesanan o JOIN produk p ON o.id_produk = p.id_produk
         WHERE o.status = 'selesai' AND (o.username_pembeli = ? OR p.username_penjual = ?)",
        'ss', [$me, $me])['t'];
}

$mode = $admin ? 'admin' : ($peran === 'jual' ? 'penjual' : 'pembeli');
$query_kembali = array_filter(['status' => $status, 'peran' => $peran]);
$kembali = 'riwayat.php' . ($query_kembali ? '?' . http_build_query($query_kembali) : '');
$pesan_kosong = 'Belum ada riwayat transaksi.';

include 'header.php';
?>
<div class="page-header">
  <h1>Riwayat Transaksi</h1>
  <p><?= $admin ? 'Semua transaksi selesai dan dibatalkan di marketplace.' : 'Daftar transaksi yang pernah kamu lakukan sebagai pembeli atau penjual.' ?></p>
</div>

<div class="stats-grid mb">
  <div class="stat-card"><div class="stat-icon green">✅</div><div><div class="stat-value"><?= $jml_selesai ?></div><div class="stat-label">Transaksi selesai</div></div></div>
  <div class="stat-card"><div class="stat-icon red">❌</div><div><div class="stat-value"><?= $jml_batal ?></div><div class="stat-label">Transaksi dibatalkan</div></div></div>
  <div class="stat-card"><div class="stat-icon blue">💰</div><div><div class="stat-value"><?= rupiah($total_nilai) ?></div><div class="stat-label"><?= $admin ? 'Total omzet selesai' : 'Total nilai selesai' ?></div></div></div>
</div>

<div class="chips">
  <?php if (!$admin): ?>
    <a href="riwayat.php<?= $status ? '?status=' . $status : '' ?>" class="chip <?= $peran === '' ? 'active' : '' ?>">Semua Peran</a>
    <a href="riwayat.php?peran=beli<?= $status ? '&status=' . $status : '' ?>" class="chip <?= $peran === 'beli' ? 'active' : '' ?>">Pembelian Saya</a>
    <a href="riwayat.php?peran=jual<?= $status ? '&status=' . $status : '' ?>" class="chip <?= $peran === 'jual' ? 'active' : '' ?>">Penjualan Saya</a>
    <span style="margin:0 4px;color:#ccc;">|</span>
  <?php endif; ?>
  <a href="riwayat.php<?= $peran ? '?peran=' . $peran : '' ?>" class="chip <?= $status === '' ? 'active' : '' ?>">Semua Status</a>
  <a href="riwayat.php?status=selesai<?= $peran ? '&peran=' . $peran : '' ?>" class="chip <?= $status === 'selesai' ? 'active' : '' ?>">Selesai</a>
  <a href="riwayat.php?status=dibatalkan<?= $peran ? '&peran=' . $peran : '' ?>" class="chip <?= $status === 'dibatalkan' ? 'active' : '' ?>">Dibatalkan</a>
</div>

<div class="card"><?php include '_pesanan_tabel.php'; ?></div>
<?php include 'footer.php'; ?>