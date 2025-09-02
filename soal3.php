<?php
$mysqli = new mysqli("localhost", "root", "", "testdb");

$filters = [
    'nama'   => ['field' => 'person.nama', 'value' => $_GET['nama'] ?? ''],
    'alamat' => ['field' => 'person.alamat', 'value' => $_GET['alamat'] ?? ''],
    'hobi'   => ['field' => 'hobi.hobi', 'value' => $_GET['hobi'] ?? '']
];

$sql = "SELECT person.nama, person.alamat, hobi.hobi
        FROM person
        LEFT JOIN hobi ON person.id = hobi.person_id";

$where = [];
$params = [];
$types = '';

foreach ($filters as $filter) {
    if ($filter['value'] !== '') {
        $where[] = "{$filter['field']} LIKE ?";
        $params[] = "%{$filter['value']}%";
        $types .= 's';
    }
}

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$query = $mysqli->prepare($sql);
if ($params) {
    $query->bind_param($types, ...$params);
}
$query->execute();
$result = $query->get_result();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SOAL 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="container py-4">
    <!-- FORM SEARCH -->
  <form class="row g-2 mb-3" method="get">
    <div class="col-sm-4">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" value="<?= $filters['nama']['value'] ?>" class="form-control">
    </div>
    <div class="col-sm-4">
      <label class="form-label">Alamat</label>
      <input type="text" name="alamat" value="<?= $filters['alamat']['value'] ?>" class="form-control">
    </div>
    <div class="col-sm-4">
      <label class="form-label">Hobi</label>
      <input type="text" name="hobi" value="<?= $filters['hobi']['value'] ?>" class="form-control">
    </div>
    <div class="col-12 d-flex gap-2 mt-2">
      <button class="btn btn-primary" type="submit">Search</button>
      <a class="btn btn-outline-secondary" href="<?= htmlspecialchars(strtok($_SERVER['REQUEST_URI'],'?')) ?>">Reset</a>
    </div>
  </form>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th style="width:30%">Nama</th>
            <th style="width:30%">Alamat</th>
            <th>Hobi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
          <?php else: while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['alamat']) ?></td>
              <td><?= htmlspecialchars($row['hobi'] ?? '-') ?></td>
            </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>