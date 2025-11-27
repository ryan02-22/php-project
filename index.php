<?php
date_default_timezone_set('Asia/Jakarta');
$ageResult = '';
$salary = '';
$name = '';
$job = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $birth = $_POST['birthdate'] ?? '';
    $job = $_POST['job'] ?? '';

    if ($birth) {
        try {
            $dob = new DateTime($birth);
            $today = new DateTime();
            $diff = $today->diff($dob);
            $years = $diff->y;
            $months = $diff->m;
            $days = $diff->d;
            $ageResult = "Umur: {$years} tahun, {$months} bulan, {$days} hari";
        } catch (Exception $e) {
            $ageResult = 'Tanggal lahir tidak valid.';
        }
    } else {
        $ageResult = 'Tanggal lahir wajib diisi.';
    }

    $salaries = [
        'manager' => 10000000,
        'developer' => 8000000,
        'designer' => 6000000,
        'intern' => 2000000,
    ];

    if (isset($salaries[$job])) {
        $salary = 'Gaji: Rp ' . number_format($salaries[$job], 0, ',', '.');
    } else {
        $salary = 'Gaji: -';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hitung Umur & Gaji</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        label { display:block; margin-top:10px; }
        input, select { width:100%; padding:8px; box-sizing:border-box; }
        .result { margin-top:20px; padding:12px; background:#f5f5f5; border-radius:6px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Hitung Umur & Gaji</h1>
    <form method="post" action="">
        <label>Nama</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Nama lengkap">

        <label>Tanggal Lahir</label>
        <input type="date" name="birthdate" value="<?= isset($_POST['birthdate']) ? htmlspecialchars($_POST['birthdate']) : '' ?>">

        <label>Pekerjaan</label>
        <select name="job">
            <option value="">-- Pilih Pekerjaan --</option>
            <option value="manager" <?= ($job === 'manager') ? 'selected' : '' ?>>Manager</option>
            <option value="developer" <?= ($job === 'developer') ? 'selected' : '' ?>>Developer</option>
            <option value="designer" <?= ($job === 'designer') ? 'selected' : '' ?>>Designer</option>
            <option value="intern" <?= ($job === 'intern') ? 'selected' : '' ?>>Intern</option>
        </select>

        <button type="submit" style="margin-top:12px; padding:10px 16px;">Hitung</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="result">
            <strong>Hasil:</strong>
            <p><?= htmlspecialchars($ageResult) ?></p>
            <p><?= htmlspecialchars($salary) ?></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
