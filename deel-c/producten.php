<?php
session_start();
// TODO: laad connect.php (require).

// TODO: bepaal $gekozen (categorie-ID, 0 = alle). Zie opgave.

// TODO: bouw de SQL-tekst $sql op en voer ze uit met $conn->query($sql). Zie opgave.
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Producten</title>
</head>
<body>
    <h1>Producten</h1>

    <form method="get" action="producten.php">
        <label for="categorie">Categorie:</label>
        <select name="categorie" id="categorie">
            <option value="0">Alle categorieën</option>
            <?php
            // TODO: lees alle categorieën uit de databank en toon voor elke categorie een <option>.
            ?>
        </select>
        <button type="submit">Toon</button>
    </form>

    <?php
    // TODO: toon het aantal producten en een tabel (Naam, Prijs, Voorraad).
    ?>
</body>
</html>
