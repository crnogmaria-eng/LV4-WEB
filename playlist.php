<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT songs.* 
        FROM playlist
        JOIN songs ON playlist.song_id = songs.id
        WHERE playlist.user_id = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Moja playlista | Music Info</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div>
            <p class="eyebrow">MCMCMC</p>
            <h1>Moja playlista</h1>
            <p class="subtitle">Pjesme koje si spremio u svoju osobnu listu.</p>
        </div>

        <div class="menu-wrap">
            <button class="menu-button">☰ Menu</button>
            <nav class="dropdown-nav">
                <ul>
                    <li><a href="index.php">Početna</a></li>
                    <li><a href="grafikon.php">Grafikon</a></li>
                    <li><a href="slike.php">Galerija</a></li>
                    <li><a href="logout.php">Odjava</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<main class="page-layout">
    <section class="content-card table-card">
        <h2>Pjesme koje si dodao</h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Naziv</th>
                        <th>Izvođač</th>
                        <th>Žanr</th>
                        <th>Godina</th>
                        <th>Raspoloženje</th>
                        <th>Ukloni</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row["naziv"]; ?></td>
                            <td><?php echo $row["izvodac"]; ?></td>
                            <td><?php echo $row["zanr"]; ?></td>
                            <td><?php echo $row["godina"]; ?></td>
                            <td><?php echo $row["raspolozenje"]; ?></td>
                            <td>
                                <a href="remove_from_playlist.php?song_id=<?php echo $row["id"]; ?>">
                                    Ukloni
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <br>
        <a class="cta-link" href="index.php">← Natrag na pjesme</a>
    </section>
</main>

<footer class="site-footer">
    <p>&copy; 2025. Music Info</p>
</footer>

</body>
</html>