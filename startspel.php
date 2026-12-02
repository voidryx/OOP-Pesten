<?php
require_once __DIR__ . '/Spelleider.php';
session_start();

if (isset($_GET['reset'])) {
    unset($_SESSION['Game']);
}

$aantalSpelers = 2;
if (isset($_SESSION['Game'])) {
    $Game = $_SESSION['Game'];
} else {
    $Game = new Spelleider($aantalSpelers);
}

if (isset($_GET['Kaart'])) {
    $Game->Klik($_GET['Kaart']);
}

$D = count($Game->Deck->kaarten);
if ($D > 21) { $D = 21; }

$A = count($Game->Aflegstapel->Kaarten);
if ($A > 21) { $A = 21; }

$PK1 = $Game->Spelers[0]->getAantalKaarten();
$PK2 = $Game->Spelers[1]->getAantalKaarten();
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
        deck kaart { position: absolute; left: 0; bottom: 0; }

        /* Aflegstapel */
        <?php for ($a = $A; $a > 0; $a--) { ?>
        aflegstapel kaart:nth-child(<?php echo $a; ?>) { left: <?php echo $a + 125; ?>px; bottom: <?php echo $a; ?>px; }
        <?php } ?>
        aflegstapel kaart { left: <?php echo $A; ?>px; bottom: <?php echo $A; ?>px; position: absolute; }
    </style>
</head>
<body>
    <h1>Pesten</h1>
    <p>Beginnende speler: <?php echo $Game->getBeurt() + 1; ?></p>
    <form method="get" action="startspel.php">
        <button type="submit" name="reset" value="1">Reset spel</button>
    </form>
    <?php
    $Game->Show();
    $_SESSION['Game'] = $Game;
    ?>
</body>
</html>