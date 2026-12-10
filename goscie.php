<?php
$tytul = 'Goście';
include 'polaczenie.php';
include 'funkcje.php';
include 'header.php';
?>

<div class="kolumny">
    <section class="karta">
        <h3>Lista gości</h3>
        <form method="get" class="filtr">
            <input type="text" name="szukaj" placeholder="Szukaj po imieniu lub nazwisku">
            <input type="submit" value="Szukaj">
        </form>
        <table>
            <tr><th>Imię i nazwisko</th><th>Telefon</th><th>E-mail</th><th>Dokument</th><th>Rezerwacje</th><th></th></tr>
            <!-- Przykładowy wiersz: zostanie zastąpiony danymi z bazy -->
            <tr>
                <td><b>Anna Nowak</b></td>
                <td>600111222</td>
                <td>anna.nowak@example.com</td>
                <td>ABC123456</td>
                <td>2</td>
                <td></td>
            </tr>
        </table>
    </section>

    <section class="karta waska">
        <h3>Dodaj gościa</h3>
        <form method="post">
            <label for="imie">Imię</label>
            <input type="text" id="imie" name="imie" required>
            <label for="nazwisko">Nazwisko</label>
            <input type="text" id="nazwisko" name="nazwisko" required>
            <label for="telefon">Telefon</label>
            <input type="text" id="telefon" name="telefon" placeholder="600100200" required>
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email">
            <label for="dokument">Nr dowodu / paszportu</label>
            <input type="text" id="dokument" name="dokument">
            <input type="submit" name="dodaj" value="Dodaj gościa">
        </form>
    </section>
</div>

<?php include 'footer.php'; ?>
