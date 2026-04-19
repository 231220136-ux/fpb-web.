<?php
$hasil = "";
$keterangan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = isset($_POST['angka1']) ? (int)$_POST['angka1'] : 0;
    $b = isset($_POST['angka2']) ? (int)$_POST['angka2'] : 0;

    // Ubah ke positif supaya aman
    $x = abs($a);
    $y = abs($b);

    // Cek input tidak boleh 0
    if ($x == 0 || $y == 0) {
        $hasil = "Input tidak boleh 0.";
    } else {
        // Algoritma Euclidean
        while ($y != 0) {
            $sisa = $x % $y;
            $x = $y;
            $y = $sisa;
        }

        $fpb = $x;
        $hasil = "FPB dari $a dan $b adalah $fpb";

        if ($fpb == 1) {
            $keterangan = "KEDUA ANGKA RELATIF PRIMA";
        } else {
            $keterangan = "TIDAK RELATIF PRIMA";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator FPB Web</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .hasil {
            margin-top: 20px;
            padding: 15px;
            background: #e9f7ef;
            border-left: 5px solid #28a745;
            border-radius: 6px;
        }
        .error {
            margin-top: 20px;
            padding: 15px;
            background: #fdecea;
            border-left: 5px solid red;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator FPB Web (PHP)</h2>

        <form method="POST" action="">
            <label>Angka 1 (Nilai A):</label>
            <input type="number" name="angka1" required>

            <label>Angka 2 (Nilai B):</label>
            <input type="number" name="angka2" required>

            <button type="submit">Hitung FPB</button>
        </form>

        <?php if ($hasil != ""): ?>
            <?php if ($keterangan != ""): ?>
                <div class="hasil">
                    <p><strong><?php echo $hasil; ?></strong></p>
                    <p><?php echo $keterangan; ?></p>
                </div>
            <?php else: ?>
                <div class="error">
                    <p><strong><?php echo $hasil; ?></strong></p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>