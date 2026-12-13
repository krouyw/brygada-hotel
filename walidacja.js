// Sprawdzanie formularza rezerwacji w przeglądarce (Programista logiki)
// PHP i tak sprawdza wszystko jeszcze raz po wysłaniu formularza.

function sprawdzRezerwacje() {
    var pokoj = document.getElementById('pokoj');
    var dataOd = document.getElementById('data_od').value;
    var dataDo = document.getElementById('data_do').value;
    var osoby = Number(document.getElementById('osoby').value);
    var info = document.getElementById('podsumowanie');

    info.innerHTML = '';
    info.className = 'podsumowanie';

    // Jeszcze nie wybrano pokoju albo dat
    if (pokoj.value == '' || dataOd == '' || dataDo == '') {
        return true;
    }

    var wybrany = pokoj.options[pokoj.selectedIndex];
    var cena = Number(wybrany.getAttribute('data-cena'));
    var maxOsob = Number(wybrany.getAttribute('data-osoby'));

    if (dataDo <= dataOd) {
        info.innerHTML = 'Data wyjazdu musi być późniejsza niż data przyjazdu.';
        info.className = 'podsumowanie blad-js';
        return false;
    }
    if (osoby > maxOsob) {
        info.innerHTML = 'Ten pokój mieści maksymalnie ' + maxOsob + ' os.';
        info.className = 'podsumowanie blad-js';
        return false;
    }

    var noce = (new Date(dataDo) - new Date(dataOd)) / (1000 * 60 * 60 * 24);
    info.innerHTML = 'Liczba nocy: ' + noce + ', koszt: ' + (noce * cena) + ' zł';
    return true;
}

// Przeliczanie po każdej zmianie w formularzu
document.getElementById('pokoj').onchange = sprawdzRezerwacje;
document.getElementById('data_od').onchange = sprawdzRezerwacje;
document.getElementById('data_do').onchange = sprawdzRezerwacje;
document.getElementById('osoby').oninput = sprawdzRezerwacje;

// Formularz nie zostanie wysłany, jeśli są błędy
document.getElementById('formularz').onsubmit = sprawdzRezerwacje;
