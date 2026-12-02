<?php
$naam = '';
$leeftijd = '';
$fouten = [];
$succes = false;

// TODO: werk enkel als het formulier verstuurd is (methode controleren).
//   - Lees "naam" en "leeftijd" uit en verwijder overtollige spaties (trim).
//   - Naam mag niet leeg zijn.             -> $fouten['naam']     = 'Vul je naam in.';
//   - Leeftijd moet een getal zijn tussen 6 en 99.  -> $fouten['leeftijd'] = 'Leeftijd moet een getal zijn tussen 6 en 99.';
//   - Zijn er geen fouten? Zet $succes op true.
?>
<!DOCTYPE html>
<html lang="nl">
<head><meta charset="UTF-8"><title>B2 — Inschrijving</title></head>
<body>
<h1>Schrijf je in voor het toernooi</h1>

<?php if ($succes): ?>
    <p>
        <?php
        // TODO : toon "Bedankt [naam], je bent ingeschreven!" — veilig weergegeven (htmlspecialchars).
        ?>
    </p>
<?php endif; ?>

<?php foreach ($fouten as $fout): ?>
    <p style="color:red"><?= $fout ?></p>
<?php endforeach; ?>

<!-- TODO: vul method en action aan zodat de gegevens naar DIT bestand verstuurd worden (niet zichtbaar in de URL). -->
<form method="" action="">
    <div>
        <label for="naam">Naam</label>
        <input type="text" id="naam" name="naam" value="<?= htmlspecialchars($naam) ?>">
    </div>
    <div>
        <label for="leeftijd">Leeftijd</label>
        <input type="text" id="leeftijd" name="leeftijd" value="<?= htmlspecialchars($leeftijd) ?>">
    </div>
    <button type="submit">Inschrijven</button>
</form>
</body>
</html>
