<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zgłoszenia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Zgłoszenia wydarzeń</h1>
    </header>
    <main>
        <section class="lewo">
            <h2>Personel</h2>
            <form action="index.php" method="POST">
                <label><input>Policjant</label>
                <label><input>Ratownik</label>
                <button>Pokaż</button>
            </form>
        </section>
        <section class="prawo">
            <h2>Nowe zgłoszenie</h2>
            <form action="index.php" method="POST">
                <label>Wybierz id osoby z listy</label>
                <input type="number">
                <button>Dodaj zgłoszenie</button>
            </form>
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: Jakub Kramarczuk</p>
    </footer>
</body>
</html>
