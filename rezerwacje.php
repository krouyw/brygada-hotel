<?php
$tytul = 'Rezerwacje';
include 'polaczenie.php';
include 'funkcje.php';
include 'header.php';
?>

<div class="kolumny">
    <section class="karta">
        <h3>Lista rezerwacji</h3>
        <form method="get" class="filtr">
            <select name="status">
                <option value="">Wszystkie</option>
                <option>nowa</option>
                <option>zameldowana</option>
                <option>zakończona</option>
                <option>anulowana</option>
            </select>
            <input type="submit" value="Pokaż">
        </form>
        <table>
            <tr><th>Nr</th><th>Gość</th><th>Pokój</th><th>Przyjazd</th><th>Wyjazd</th><th>Noce</th><th>Koszt</th><th>Status</th><th></th></tr>
            <!-- Przykładowy wiersz: zostanie zastąpiony danymi z bazy -->
            <tr>
                <td>1</td>
                <td>Anna Nowak</td>
                <td><b>101</b> <small>Standard</small></td>
                <td>01.12.2026</td>
                <td>04.12.2026</td>
                <td>3</td>
                <td>600 zł</td>
                <td><span class="status nowa">nowa</span></td>
                <td></td>
            </tr>
        </table>
    </section>

    <section class="karta waska">
        <h3>Nowa rezerwacja</h3>
        <form method="post" id="formularz">
            <label for="gosc">Gość</label>
            <select id="gosc" name="gosc_id" required>
                <option value="">-- wybierz --</option>
            </select>
            <small><a href="goscie.php">+ dodaj nowego gościa</a></small>

            <label for="pokoj">Pokój</label>
            <select id="pokoj" name="pokoj_id" required>
                <option value="">-- wybierz --</option>
            </select>

            <label for="data_od">Data przyjazdu</label>
            <input type="date" id="data_od" name="data_od" value="<?php echo date('Y-m-d'); ?>" required>
            <label for="data_do">Data wyjazdu</label>
            <input type="date" id="data_do" name="data_do" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
            <label for="osoby">Liczba osób</label>
            <input type="number" id="osoby" name="osoby" min="1" max="6" value="1" required>

            <p id="podsumowanie" class="podsumowanie"></p>
            <input type="submit" name="rezerwuj" value="Zarezerwuj">
        </form>
    </section>
</div>

<?php include 'footer.php'; ?>
