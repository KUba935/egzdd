<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>ZGŁOSZENIA</title>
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
                <label><input type="radio" name="status" value="Policjant" checked> Policjant</label>
                <label><input type="radio" name="status" value="Ratownik"> Ratownik</label>
                <button type="submit" name="pokaz">Pokaż</button>
            </form>

            <?php 
                if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['pokaz'])){
                    echo"<h3>Wybrano opcję: ". $_POST['status']."</h3>";
                }


                echo"
                    <table>
                        <tr>
                            <th>id</th>
                            <th>imię</th>
                            <th>nazwisko</th>
                        </tr>

                        <tr>
                            

                        </tr>
                    </table>
                ";
            ?>
        </section>
        <section class="prawo">
            <h2>Nowe zgłoszenie</h2>

            <form action="index.php" method="POST">
                <label>Wybierz id osoby z listy: </label>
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
