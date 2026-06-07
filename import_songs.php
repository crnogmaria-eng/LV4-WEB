<?php
include("db.php");

$file = fopen("glazba.csv", "r");

if (!$file) {
    die("Ne mogu otvoriti glazba.csv");
}

fgetcsv($file); // preskače prvi red s naslovima stupaca

while (($row = fgetcsv($file, 1000, ",")) !== false) {
    $naziv = $row[0] ?? "";
    $izvodac = $row[1] ?? "";
    $zanr = $row[2] ?? "";
    $trajanje = $row[3] ?? "";
    $bpm = (int)($row[4] ?? 0);
    $godina = (int)($row[5] ?? 0);
    $raspolozenje = $row[6] ?? "";

    $sql = "INSERT INTO songs (naziv, izvodac, zanr, trajanje, bpm, godina, raspolozenje)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssiis", $naziv, $izvodac, $zanr, $trajanje, $bpm, $godina, $raspolozenje);
    mysqli_stmt_execute($stmt);
}

fclose($file);

echo "Pjesme su uspješno uvezene u bazu!";
?>