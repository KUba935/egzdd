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
                <label><input type="radio" name="status" value="policjant" checked> Policjant</label>
                <label><input type="radio" name="status" value="ratownik"> Ratownik</label>
                <button type="submit" name="pokaz">Pokaż</button>
            </form>

            <?php
                $conn = mysqli_connect("localhost", "root", "", "zgloszenia");

                if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['dodaj']) && !empty($_POST['id_osoby'])) {
                    $id_osoby = $_POST['id_osoby'];
                    $sql_dodaj = "INSERT INTO rejestr (`data`, `id_personel`, `id_pojazd`) VALUES (CURRENT_DATE, $id_osoby, 14)";
                    mysqli_query($conn, $sql_dodaj);
                }

                $status = "policjant";
                if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['pokaz']) && isset($_POST['status'])) {
                    $status = $_POST['status'];
                }

                echo "<h3>Wybrano opcję: " . $status . "</h3>";

                $sql = "SELECT * FROM `personel` WHERE status = '$status'";
                $result = mysqli_query($conn, $sql);

                echo "
                    <table>
                        <tr>
                            <th>id</th>
                            <th>imię</th>
                            <th>nazwisko</th>
                        </tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['id'];
                    $imie = $row['imie'];
                    $nazwisko = $row['nazwisko'];
                    echo "
                        <tr>
                            <td>$id</td>
                            <td>$imie</td>
                            <td>$nazwisko</td>
                        </tr>";
                }

                echo "
                    </table>";
            ?>
        </section>

        <section class="prawo">
            <h2>Nowe zgłoszenie</h2>

            <?php
                $sql_lista = "SELECT `id`, `nazwisko` FROM `personel` WHERE `id` NOT IN (SELECT `id_personel` FROM `rejestr`)";
                $result_lista = mysqli_query($conn, $sql_lista);

                echo "<ol>";
                while ($row_lista = mysqli_fetch_assoc($result_lista)) {
                    $id_lista = $row_lista['id'];
                    $nazwisko_lista = $row_lista['nazwisko'];
                    echo "<li>$id_lista $nazwisko_lista</li>";
                }
                echo "</ol>";
            ?>

            <form action="index.php" method="POST">
                <label>Wybierz id osoby z listy: </label>
                <input type="number" name="id_osoby">
                <button type="submit" name="dodaj">Dodaj zgłoszenie</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: Jakub Kramarczuk</p>
    </footer>
</body>
</html>
