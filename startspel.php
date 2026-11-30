<?php
require_once __DIR__ . '/Spelleider.php';

$spell = new Spelleider(7);

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesten</title>
    <style>
        kaart img { height: 154px; }
        hand { display: flex; position: relative; min-height: 154px; margin: 20px 0; }
        hand kaart { position: relative; margin-right: -80px; }
        hand kaart:hover { transform: translateY(-15px); }
        deck, aflegstapel {
            width: 125px;
            height: 175px;
            display: inline-block;
            position: relative;
            margin-right: 12px;
            vertical-align: top;
        }
        deck kaart, aflegstapel kaart { position: absolute; left: 0; bottom: 0; }
    </style>
</head>
<body>
    <h1>Pesten</h1>
    <p>Beginnende speler: <?php echo $spell->getBeurt() + 1; ?></p>
    <?php $spell->Show(); ?>
</body>
</html>