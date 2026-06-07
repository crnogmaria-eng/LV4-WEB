<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET["song_id"])) {
    $user_id = $_SESSION["user_id"];
    $song_id = (int) $_GET["song_id"];

    $sql = "DELETE FROM playlist WHERE user_id = ? AND song_id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $song_id);
    mysqli_stmt_execute($stmt);
}

header("Location: playlist.php");
exit;
?>