<?php
session_start();

$view = isset($_POST['view']) ? (int)$_POST['view'] : 1;
if ($view < 1 || $view > 4) $view = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($view === 2) {
    $_SESSION['nama'] = trim($_POST['nama'] ?? '');
  } elseif ($view === 3) {
    $_SESSION['umur'] = trim($_POST['umur'] ?? '');
  } elseif ($view === 4) {
    $_SESSION['hobi'] = trim($_POST['hobi'] ?? '');
  }
}

$nama = $_SESSION['nama'] ?? '';
$umur = $_SESSION['umur'] ?? '';
$hobi = $_SESSION['hobi'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAL 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="container py-4">
    <?php if ($view === 1): ?>
    <div>
        <form method="post">
            <label class="mb-3">Nama Anda</label>
            <input type="text" class="form-control mb-3" name="nama" autofocus>
            <input type="hidden" name="view" value="2">
            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>

    <?php elseif ($view === 2): ?>
    <div class="box">
        <form method="post">
            <label class="mb-3">Umur Anda</label>
            <input type="number" class="form-control mb-3" name="umur" min="0" max="150" autofocus>
            <input type="hidden" name="view" value="3">
            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>

    <?php elseif ($view === 3): ?>
    <div class="box">
        <form method="post">
            <label class="mb-3">Hobi Anda</label>
            <input type="text" class="form-control mb-3" name="hobi" autofocus>
            <input type="hidden" name="view" value="4">
            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>

    <?php else: ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">Data Diri</h5>
            <div class="row mb-2">
                <div class="col-md-3 fw-bold">Nama:</div>
                <div class="col-md-9"><?= htmlspecialchars($nama) ?></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-bold">Umur:</div>
                <div class="col-md-9"><?= htmlspecialchars($umur) ?> tahun</div>
            </div>
            <div class="row">
                <div class="col-md-3 fw-bold">Hobi:</div>
                <div class="col-md-9"><?= htmlspecialchars($hobi) ?></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
