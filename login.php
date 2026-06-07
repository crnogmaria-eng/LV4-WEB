<?php
session_start();
include("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        header("Location: index.php");
        exit;
    } else {
        $message = "Pogrešno korisničko ime ili lozinka.";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Prijava | Music Info</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div>
            <p class="eyebrow">MCMCMC</p>
            <h1>Music Info</h1>
            <p class="subtitle">Prijavi se za spremanje pjesama i ocjenjivanje fotografija.</p>
        </div>

        <div class="menu-wrap">
            <button class="menu-button">☰ Menu</button>
            <nav class="dropdown-nav">
                <ul>
                    <li><a href="index.php">Početna</a></li>
                    <li><a href="grafikon.php">Grafikon</a></li>
                    <li><a href="slike.php">Galerija</a></li>
                    <li><a href="register.php">Registracija</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<main class="page-layout">
    <section class="content-card intro-card" style="max-width: 520px; margin: 0 auto;">
        <h2>Prijava</h2>

        <form method="POST" style="display:flex; flex-direction:column; gap:14px;">
            <input type="text" name="username" placeholder="Korisničko ime" required>
            <input type="password" name="password" placeholder="Lozinka" required>
            <button type="submit" class="cta-link" style="border:none; cursor:pointer;">Prijavi se</button>
        </form>

        <?php if (!empty($message)): ?>
            <p style="margin-top:15px; color:#7b2d2d; font-weight:600;">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <p style="margin-top:18px;">
            Nemaš račun?
            <a href="register.php">Registriraj se</a>
        </p>

        <a href="index.php">← Natrag na početnu</a>
    </section>
</main>

<footer class="site-footer">
    <p>&copy; 2025. Music Info</p>
</footer>

</body>
</html>