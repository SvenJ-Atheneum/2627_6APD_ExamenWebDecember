<?php
// TODO: start de sessie.

// TODO: teller van het aantal bezoeken in de sessie.
//           Eerste bezoek: 1, daarna telkens 1 meer bij elke keer dat de pagina geladen wordt.
//           (Er mag geen "undefined"-waarschuwing verschijnen.)

// TODO: verwerk het formulier (POST, veld "hand"):
//           - waarde 'links' of 'rechts' -> bewaar die keuze in een cookie "hand" die 30 dagen geldig is
//           - waarde 'wis'               -> verwijder de cookie
//           Stuur daarna door naar C_voorkeur.php.
?>
<!DOCTYPE html>
<html lang="nl">
<head><meta charset="UTF-8"><title>B3 — Voorkeur</title></head>
<body>
<h1>Jouw voorkeur</h1>

<p>Aantal bezoeken in deze sessie:
    <strong id="teller"><?php // TODO: toon de teller ?></strong>
</p>

<p id="hand">
    <?php
    // TODO: bestaat de cookie "hand"? Toon "Je speelt met je [links/rechts] hand."
    //           Anders: "Je hebt nog geen voorkeur doorgegeven."
    ?>
</p>

<form method="post" action="b3_voorkeur.php">
    <button type="submit" name="hand" value="links">Ik speel linkshandig</button>
    <button type="submit" name="hand" value="rechts">Ik speel rechtshandig</button>
    <button type="submit" name="hand" value="wis">Voorkeur wissen</button>
</form>

<p><a href="b3_uitloggen.php">Sessie afsluiten</a></p>
</body>
</html>
