<?php
$melding = '';
$fout = '';

// TODO: verwerk de upload (enkel als het formulier verstuurd is en er een bestand "foto" is):
//   - Enkel extensies jpg, jpeg of png toegestaan (hoofdletters/kleine letters maken niet uit).
//     Anders: $fout = 'Enkel jpg of png toegestaan.';
//   - Maximaal 1 MB (1048576 bytes).
//     Anders: $fout = 'Bestand is te groot (max. 1 MB).';
//   - Is alles in orde? Verplaats het bestand naar de map uploads/ (behoud de originele bestandsnaam)
//     en zet $melding = 'Foto opgeladen.';
?>
<!DOCTYPE html>
<html lang="nl">
<head><meta charset="UTF-8"><title>B5 — Spelersfoto</title></head>
<body>
<h1>Laad je spelersfoto op</h1>
<?php if ($melding !== ''): ?><p id="melding" style="color:green"><?= $melding ?></p><?php endif; ?>
<?php if ($fout !== ''): ?><p id="fout" style="color:red"><?= $fout ?></p><?php endif; ?>

<!-- TODO: vul method en enctype aan zodat het uploaden van een bestand mogelijk is. -->
<form method="" enctype="" action="b5_upload.php">
    <input type="file" name="foto">
    <button type="submit">Opladen</button>
</form>
</body>
</html>
