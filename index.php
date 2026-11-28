<?php
$tytul = 'Strona główna';
include 'header.php';
?>

<section class="baner">
    <img src="img/hotel.jpg" alt="Hotel Zacisze">
    <div class="baner-tekst">
        <h3>System obsługi hotelu</h3>
        <p>Dzisiaj jest <?php echo date('d.m.Y'); ?></p>
    </div>
</section>

<section class="kafelki">
    <div class="kafelek"><span>Wolne pokoje</span><b>-</b></div>
    <div class="kafelek"><span>Goście w hotelu</span><b>-</b></div>
    <div class="kafelek"><span>Przyjazdy dziś</span><b>-</b></div>
    <div class="kafelek"><span>Wyjazdy dziś</span><b>-</b></div>
</section>

<?php include 'footer.php'; ?>
