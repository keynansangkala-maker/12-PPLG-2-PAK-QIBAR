<!DOCTYPE html>
<html>
<head>
    <title>Konversi Suhu</title>
</head>
<body>

<h2>Hasil Konversi Suhu</h2>

<?php
$hasil = "";

function dariCelsius() {
    global $hasil;
    $c = $_GET['suhu'];
    $hasil = "
    Celsius : $c °C <br>
    Reamur : " . (4/5 * $c) . " °R <br>
    Fahrenheit : " . ((9/5 * $c) + 32) . " °F <br>
    Kelvin : " . ($c + 273) . " K
    ";
}

function dariReamur() {
    global $hasil;
    $r = $_GET['suhu'];
    $hasil = "
    Reamur : $r °R <br>
    Celsius : " . (5/4 * $r) . " °C <br>
    Fahrenheit : " . ((9/4 * $r) + 32) . " °F <br>
    Kelvin : " . ((5/4 * $r) + 273) . " K
    ";
}

function dariFahrenheit() {
    global $hasil;
    $f = $_GET['suhu'];
    $hasil = "
    Fahrenheit : $f °F <br>
    Celsius : " . (5/9 * ($f - 32)) . " °C <br>
    Reamur : " . (4/9 * ($f - 32)) . " °R <br>
    Kelvin : " . (5/9 * ($f - 32) + 273) . " K
    ";
}

function dariKelvin() {
    global $hasil;
    $k = $_GET['suhu'];
    $hasil = "
    Kelvin : $k K <br>
    Celsius : " . ($k - 273) . " °C <br>
    Reamur : " . (4/5 * ($k - 273)) . " °R <br>
    Fahrenheit : " . ((9/5 * ($k - 273)) + 32) . " °F
    ";
}

if (isset($_GET['submit']) && $_GET['suhu'] != "") {
    if ($_GET['submit'] == "Celsius") {
        dariCelsius();
    } elseif ($_GET['submit'] == "Reamur") {
        dariReamur();
    } elseif ($_GET['submit'] == "Fahrenheit") {
        dariFahrenheit();
    } elseif ($_GET['submit'] == "Kelvin") {
        dariKelvin();
    }
}

echo "<p>$hasil</p>";
?>

<hr>

<form method="GET">
    <label>Masukkan Suhu:</label><br>
    <input type="number" name="suhu" required><br><br>

    <input type="submit" name="submit" value="Celsius">
    <input type="submit" name="submit" value="Reamur">
    <input type="submit" name="submit" value="Fahrenheit">
    <input type="submit" name="submit" value="Kelvin">
</form>

<br>

<a href="index.php">
    <button>Bersihkan</button>
</a>

</body>
</html>
