<?php
$tytul = 'Strona główna';
include 'polaczenie.php';
include 'header.php';

$dzis = date('Y-m-d');
?>

<section class="baner">
    <img src="img/hotel.jpg" alt="Hotel Zacisze">
    <div class="baner-tekst">
        <h3>System obsługi hotelu</h3>
        <p>Dzisiaj jest <?php echo date('d.m.Y'); ?></p>
    </div>
</section>

<section class="kafelki">
    <?php
    // Liczby na kafelkach
    $wolne     = $baza->querySingle("SELECT COUNT(*) FROM pokoje WHERE status = 'wolny'");
    $w_hotelu  = $baza->querySingle("SELECT COUNT(*) FROM rezerwacje WHERE status = 'zameldowana'");
    $przyjazdy = $baza->querySingle("SELECT COUNT(*) FROM rezerwacje WHERE data_od = '$dzis' AND status = 'nowa'");
    $wyjazdy   = $baza->querySingle("SELECT COUNT(*) FROM rezerwacje WHERE data_do = '$dzis' AND status = 'zameldowana'");

    echo '<div class="kafelek"><span>Wolne pokoje</span><b>' . $wolne . '</b></div>';
    echo '<div class="kafelek"><span>Goście w hotelu</span><b>' . $w_hotelu . '</b></div>';
    echo '<div class="kafelek"><span>Przyjazdy dziś</span><b>' . $przyjazdy . '</b></div>';
    echo '<div class="kafelek"><span>Wyjazdy dziś</span><b>' . $wyjazdy . '</b></div>';
    ?>
</section>

<?php include 'footer.php'; ?>
