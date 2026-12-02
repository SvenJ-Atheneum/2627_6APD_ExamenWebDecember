<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Padelclub Hageland</title>
    <style>
        nav a { padding: .3rem .8rem; text-decoration: none; }
        nav a.actief { background: #1f4e79; color: #fff; }
    </style>
</head>
<body>
<nav>
    <a href="b4_home.php" class="<?= ($actief ?? '') === 'home' ? 'actief' : '' ?>">Home</a>
    <a href="b4_contact.php" class="<?= ($actief ?? '') === 'contact' ? 'actief' : '' ?>">Contact</a>
</nav>
