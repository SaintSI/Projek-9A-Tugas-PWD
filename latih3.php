<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
Kapal Asing, Silakan identifikasikan diri Anda! <br>
<?php
// Berikut ini adalah inisiasi beberapa variabel
$namad = "Bejo";
$namat = "Noto";
$namab = "Negoro";
?>

<b>Ini adalah kapal Federasi Planet USS Enterprise.</b><br>

<?php
// Versi print yang benar
print "<b>Saya $namad, $namat, $namab, kapten kapal.</b><br>";

// Jika ingin menampilkan nama memakai echo
echo "Saya $namad $namat $namab<br>";
?>
</body>
</html>
