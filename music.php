<?php
session_start();
include("db.php");

$result = mysqli_query($con, "SELECT * FROM songs ORDER BY izvodac ASC");
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Glazba</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<header>
    <h1>Glazba</h1>
    <a href="index.php">Početna</a>
    <a href="slike.php">Slike</a>
    <a href="grafikon.php">Grafikon</a>
</header>

<main>
    <h2>Popis pjesama</h2>

    <table>
        <tr>
            <th>Naziv</th>
            <th>Izvođač</th>
            <th>Žanr</th>
            <th>Trajanje</th>
            <th>BPM</th>
            <th>Godina</th>
            <th>Raspoloženje</th>
            <th>Playlist</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row["naziv"]; ?></td>
                <td><?php echo $row["izvodac"]; ?></td>
                <td><?php echo $row["zanr"]; ?></td>
                <td><?php echo $row["trajanje"]; ?></td>
                <td><?php echo $row["bpm"]; ?></td>
                <td><?php echo $row["godina"]; ?></td>
                <td><?php echo $row["raspolozenje"]; ?></td>
                <td>
                    <?php if (isset($_SESSION["user_id"])): ?>
                        <a href="add_to_playlist.php?song_id=<?php echo $row["id"]; ?>">
                            Dodaj
                        </a>
                    <?php else: ?>
                        <a href="login.php">Prijava</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</main>

</body>
</html>