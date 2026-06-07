<?php
include("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $message = "Popuni sva polja.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, 'user')";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $hashedPassword);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registracija uspješna! Sada se možeš prijaviti.";
        } else {
            $message = "Korisničko ime već postoji.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Registracija | Music Info</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div>
            <p class="eyebrow">MCMCMC</p>
            <h1>Music Info</h1>
            <p class="subtitle">Izradi račun za spremanje playliste i ocjenjivanje fotografija.</p>
        </div>

        <div class="menu-wrap">
            <button class="menu-button">☰ Menu</button>
            <nav class="dropdown-nav">
                <ul>
                    <li><a href="index.php">Početna</a></li>
                    <li><a href="grafikon.php">Grafikon</a></li>
                    <li><a href="slike.php">Galerija</a></li>
                    <li><a href="login.php">Prijava</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<main class="page-layout">
    <section class="content-card intro-card" style="max-width: 520px; margin: 0 auto;">
        <h2>Registracija</h2>

        <form method="POST" style="display:flex; flex-direction:column; gap:14px;">
            <input type="text" name="username" placeholder="Korisničko ime" required>
            <input type="password" name="password" placeholder="Lozinka" required>

            <button type="submit" class="cta-link" style="border:none; cursor:pointer;">
                Registriraj se
            </button>
        </form>

        <?php if (!empty($message)): ?>
            <p style="margin-top:15px; font-weight:600;">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <p style="margin-top:18px;">
            Već imaš račun?
            <a href="login.php">Prijavi se</a>
        </p>

        <a href="index.php">← Natrag na početnu</a>
    </section>
</main>

<footer class="site-footer">
    <p>&copy; 2025. Music Info</p>
</footer>

</body>
</html>