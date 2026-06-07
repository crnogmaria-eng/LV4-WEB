<?php
session_start();
include("db.php");

if (isset($_POST["rating"], $_POST["photo"]) && isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];
    $photo = $_POST["photo"];
    $rating = (int) $_POST["rating"];

    if ($rating >= 1 && $rating <= 5) {
        $sql = "
            INSERT INTO photo_ratings (user_id, photo_name, rating)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE rating = ?
        ";

        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "isii", $user_id, $photo, $rating, $rating);
        mysqli_stmt_execute($stmt);
    }
}

function getAverageRating($con, $photoName) {
    $sql = "SELECT ROUND(AVG(rating), 1) AS prosjek FROM photo_ratings WHERE photo_name = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $photoName);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    return $row["prosjek"] ?? null;
}

$photos = [
    ["id" => "slika1", "title" => "Koncertna atmosfera", "thumb" => "https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1400&q=80", "alt" => "Publika na koncertu s podignutim rukama"],
    ["id" => "slika2", "title" => "Mikrofon i pozornica", "thumb" => "https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=1400&q=80", "alt" => "Mikrofon na pozornici pod reflektorima"],
    ["id" => "slika3", "title" => "Vinil kolekcija", "thumb" => "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?auto=format&fit=crop&w=1400&q=80", "alt" => "Vinilne ploče složene na stolu"],
    ["id" => "slika4", "title" => "Live nastup", "thumb" => "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1400&q=80", "alt" => "Pjevačica na koncertu s gitarom"],
    ["id" => "slika5", "title" => "DJ scena", "thumb" => "https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1400&q=80", "alt" => "DJ pult s osvjetljenjem u klubu"],
    ["id" => "slika6", "title" => "Studio i instrumenti", "thumb" => "https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=1400&q=80", "alt" => "Glazbeni studio s instrumentima"],
    ["id" => "slika7", "title" => "Gitara i pojačalo", "thumb" => "https://images.unsplash.com/photo-1460723237483-7a6dc9d0b212?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1460723237483-7a6dc9d0b212?auto=format&fit=crop&w=1400&q=80", "alt" => "Gitara naslonjena uz pojačalo"],
    ["id" => "slika8", "title" => "Festival svjetla", "thumb" => "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=600&q=80", "large" => "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=1400&q=80", "alt" => "Reflektori i gužva na velikom festivalu"]
];
?>

<!DOCTYPE html>
<html lang="hr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Galerija glazbenih fotografija.">
  <link rel="stylesheet" href="style/style.css">
  <link rel="stylesheet" href="style/style_slike.css">
  <title>Music Info | Galerija</title>
</head>

<body>
  <header class="site-header">
    <div class="header-inner">
      <div>
        <p class="eyebrow">LV4 · PHP i MySQL</p>
        <h1>Music Info</h1>
      </div>

      <div class="menu-wrap">
        <button class="menu-button" aria-label="Otvori navigaciju">☰ Menu</button>
        <nav class="dropdown-nav" aria-label="Primarna navigacija">
          <ul>
            <li><a href="index.php">Početna</a></li>
            <li><a href="grafikon.php">Grafikon</a></li>
            <li><a href="slike.php">Galerija</a></li>
            <li><a href="playlist.php">Moja playlista</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </header>

  <?php if (isset($_SESSION["username"])): ?>
    <div style="padding:15px; text-align:center;">
      Prijavljeni ste kao: <strong><?php echo $_SESSION["username"]; ?></strong> |
      <a href="logout.php">Odjava</a>
    </div>
  <?php else: ?>
    <div style="padding:15px; text-align:center;">
      <a href="login.php">Prijava</a> |
      <a href="register.php">Registracija</a>
    </div>
  <?php endif; ?>

  <main class="page-layout">
    <section class="content-card intro-card">
      <h2>Galerija slika</h2>
      <p>Ocijeni glazbene fotografije ocjenom od 1 do 5 zvjezdica.</p>
    </section>

    <section class="galerija-grid" aria-label="Galerija glazbenih fotografija">
      <?php foreach ($photos as $photo): ?>
        <?php $avg = getAverageRating($con, $photo["id"]); ?>

        <figure class="galerija-slika">
          <a href="#<?php echo $photo["id"]; ?>">
            <img loading="lazy" src="<?php echo $photo["thumb"]; ?>" alt="<?php echo $photo["alt"]; ?>">
          </a>

          <figcaption>
            <?php echo $photo["title"]; ?>
            <br>
            Prosječna ocjena:
            <strong><?php echo $avg ? $avg . "/5" : "još nema ocjena"; ?></strong>

            <?php if (isset($_SESSION["user_id"])): ?>
              <form method="POST" style="margin-top:8px;">
                <input type="hidden" name="photo" value="<?php echo $photo["id"]; ?>">
                <button type="submit" name="rating" value="1">⭐</button>
                <button type="submit" name="rating" value="2">⭐⭐</button>
                <button type="submit" name="rating" value="3">⭐⭐⭐</button>
                <button type="submit" name="rating" value="4">⭐⭐⭐⭐</button>
                <button type="submit" name="rating" value="5">⭐⭐⭐⭐⭐</button>
              </form>
            <?php else: ?>
              <br>
              <a href="login.php">Prijavi se za ocjenjivanje</a>
            <?php endif; ?>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </section>

    <section class="lightboxes" aria-label="Uvećani prikaz slika">
      <?php foreach ($photos as $photo): ?>
        <article id="<?php echo $photo["id"]; ?>" class="lightbox">
          <a href="#" class="lightbox-close">Zatvori</a>
          <img src="<?php echo $photo["large"]; ?>" alt="<?php echo $photo["alt"]; ?>">
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <footer class="site-footer">
    <p>&copy; 2025. Music Info</p>
  </footer>
</body>
</html>
