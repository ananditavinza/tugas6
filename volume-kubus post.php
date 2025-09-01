<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sisi = $_POST['sisi'];
    $volume = $sisi * $sisi * $sisi;
    echo "<p>Volume kubus = $volume</p>";
}
?>

<form method="post">
    Sisi: <input type="text" name="sisi"><br>
    <input type="submit" value="Hitung">
</form>