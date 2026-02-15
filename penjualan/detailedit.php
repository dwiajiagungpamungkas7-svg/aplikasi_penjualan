<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('penjualan');
require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

$stmt = mysqli_prepare($connection, "SELECT * FROM penjualan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$penjualan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$penjualan) redirect('index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status_bayar'] ?? 'TAGIHAN';
    if (!in_array($status, ['LUNAS', 'TAGIHAN'])) {
        $error = "Status tidak valid.";
    } else {
        $stmt = mysqli_prepare($connection, "UPDATE penjualan SET status_bayar = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        if (mysqli_stmt_execute($stmt)) {
            redirect("detail.php?id=$id");
        } else {
            $error = "Gagal memperbarui status.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<?php include '../views/' . $THEME . '/header.php'; ?>
<?php include '../views/' . $THEME . '/sidebar.php'; ?>
<?php include '../views/' . $THEME . '/topnav.php'; ?>
<?php include '../views/' . $THEME . '/upper_block.php'; ?>

<div class="container-fluid py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card border-0 shadow-cute" style="border-radius: 30px;">
        <div class="card-body p-5">
          <div class="text-center mb-4">
            <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
              <i class="bi bi-pencil-square fs-1" style="color: #e67700;"></i>
            </div>
            <h4 class="fw-bold" style="color: var(--text-heading); font-family:'Pacifico', cursive;">Edit Status Transaksi</h4>
            <p class="text-muted small">Nomor: <?= htmlspecialchars($penjualan['nomor_bukti']) ?></p>
          </div>

          <?php if ($error): ?>
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" style="background:#ffe5ec; color:#d63384;">
              <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-4">
              <label class="form-label small fw-bold text-muted ps-2">STATUS PEMBAYARAN *</label>
              <select name="status_bayar" class="form-select py-3" required>
                <option value="LUNAS" <?= $penjualan['status_bayar'] === 'LUNAS' ? 'selected' : '' ?>>LUNAS</option>
                <option value="TAGIHAN" <?= $penjualan['status_bayar'] === 'TAGIHAN' ? 'selected' : '' ?>>TAGIHAN</option>
              </select>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-warning py-3 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan
              </button>
              <!-- INI YANG DIPERBAIKI -->
              <a href="detail.php?id=<?= (int)$penjualan['id'] ?>" class="btn btn-light py-3 rounded-pill text-muted text-center">
                <i class="bi bi-arrow-left me-2"></i>Batal & Kembali
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../views/' . $THEME . '/lower_block.php'; ?>
<?php include '../views/' . $THEME . '/footer.php'; ?>