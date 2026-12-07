<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZGŁOSZENIA</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Zgłoszenia wydarzeń</h1>
    </header>
    <main>
        <section class="lewy">
            <h2>Personel</h2>
            <form action="index.php" method="post">
                <label>
                    <input type="radio" name="status" value="Policjant" checked>
                    Policjant
                </label>
                <label>
                    <input type="radio" name="status" value="Ratownik">
                    Ratownik
                </label>
                <button type="submit" name="pokaz">Pokaż</button>
            </form>
        </section>
        <section class="prawy">
            <h2>Nowe zgłoszenie</h2>
            <form action="index.php" method="post">
                <label for="id_osoby">Wybierz id osoby z listy:</label>
                <input type="number" id="id_osoby" name="id_osoby">
                <button type="submit">Dodaj zgłoszenie</button>
            </form>
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: 000000000000</p>
    </footer>
</body>
</html>
