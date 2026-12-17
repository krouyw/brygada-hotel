<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotel Zacisze - <?php echo $tytul; ?></title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
<header>
    <h1>Hotel Zacisze</h1>
    <nav>
        <a href="index.php">Strona główna</a>
        <a href="pokoje.php">Pokoje</a>
        <a href="goscie.php">Goście</a>
        <a href="rezerwacje.php">Rezerwacje</a>
        <a href="meldunki.php">Meldunki</a>
        <a href="raporty.php">Raporty</a>
    </nav>
</header>
<main>
    <h2><?php echo $tytul; ?></h2>
    <?php
    // Komunikaty po wysłaniu formularza
    if (!empty($komunikat)) {
        echo '<p class="komunikat ok">' . $komunikat . '</p>';
    }
    if (!empty($blad)) {
        echo '<p class="komunikat blad">' . $blad . '</p>';
    }
    ?>
