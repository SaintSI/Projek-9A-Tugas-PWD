<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Operator</title>
</head>
<body>
    <?php
        $jual=100000;
        $potongan=0.1;
        $net=$jual-($jual * $potongan);
            echo "Penjualan Bersih = Rp $net,00";
    ?>
</body>
</html>