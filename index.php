<?php

    $hasil = null;
    $error = "";
    $input = "";

    function hitungFaktorial($nilai) {
        $hasil = 1; //nilai awalnya 1
        //!0=1 karna loop tidak jalan, hasil yang diset adalah 1
        for ($i = 1; $i <= $nilai; $i++) { //loop dari 1 sampai nilai yang dimasukkan
            $hasil *= $i; //mengalikan angka inputan dengan $i
        }
        return $hasil; //mengembalikan hasil
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { //untuk ngecek form disubmit/belum 
        $input = trim($_POST['angka'] ?? ''); //mengambil post dari form html dan menghapus spasi , kalau kosong, string kosong gantinya

        if (!ctype_digit($input)) { //ctype_digit untuk ngecek input harus berupa angka 0-9 (harus bulat)
            $error = "Input tidak valid! Masukkan bilangan bulat.";
        } else {
            $nilai = (int)$input;
            $hasil = hitungFaktorial($nilai);
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktorial</title>
</head>
<body>
    <h1>Faktorial</h1>

    <form method="POST">
        <label for="angka">Masukkan Bilangan:</label>
        <input type="number" name="angka" id="angka">
        <button type="submit">Hitung</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($hasil !== null && !$error): ?>
        <p class="hasil"><?= htmlspecialchars($input) ?>! = <?= $hasil ?></p>
    <?php endif; ?>
</body>
</html>