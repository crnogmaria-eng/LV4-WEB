<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$song_id = $_GET["song_id"];

$check = mysqli_prepare(
    $con,
    "SELECT * FROM playlist WHERE user_id = ? AND song_id = ?"
);

mysqli_stmt_bind_param($check, "ii", $user_id, $song_id);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {
    echo "Ova pjesma je već u playlisti!";
    echo "<br><a href='index.php'>Natrag</a>";
    exit;
}

$insert = mysqli_prepare(
    $con,
    "INSERT INTO playlist (user_id, song_id) VALUES (?, ?)"
);

mysqli_stmt_bind_param($insert, "ii", $user_id, $song_id);
mysqli_stmt_execute($insert);

header("Location: index.php");
exit;
?>