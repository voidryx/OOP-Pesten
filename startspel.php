<?php
require_once __DIR__ . '/Spelleider.php';
session_start();

if(isset($_GET['reset'])){session_destroy();header("location:startspel.php");}

$aantalSpelers = 4;
if (
    isset($_SESSION['Game'])
    && count($_SESSION['Game']->Spelers) === $aantalSpelers
) {
    $Game = $_SESSION['Game'];
} else {
    $Game = new Spelleider($aantalSpelers);
}

$aantalSpelers = count($Game->Spelers);

if (isset($_GET['Kaart'])) {
    $Game->Klik($_GET['Kaart']);
}

$D = count($Game->Deck->kaarten);
if ($D > 21) { $D = 21; }

$A = count($Game->Aflegstapel->Kaarten);
if ($A > 21) { $A = 21; }
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesten</title>
<style type="text/css">
    body {
        background-color: green;
        margin: 8px;
    }

    kaart img {
        display: block;
        height: clamp(105px, 18vh, 154px);
        width: auto;
    }

    tafel {
        --rand: 90px;      /* afstand van het midden van een hand tot de tafelrand */
        display: block;    /* nodig: anders werken width en height niet */
        box-sizing: border-box;
        width: min(96vw, 1100px);
        height: min(74vh, 700px);
        min-height: 520px;
        margin: 18px auto 0;
        position: relative;
    }

    hand {
        box-sizing: border-box;
        height: 165px;
        display: flex;
        justify-content: center;
        align-items: flex-end;
        position: absolute;
    }

    /* bij veel kaarten schuiven ze verder over elkaar heen */
    hand kaart {
        display: block;
        position: relative;
        flex: 0 1 auto;
        min-width: 70px;
        margin-left: -58px;
        transition: transform 0.15s ease;
    }

    hand kaart:first-child {
        margin-left: 0;
    }

    hand kaart:last-child {
        flex-shrink: 0;
    }

    hand kaart:hover {
        transform: translateY(-12px);
        z-index: 1;
    }

    .reset-onder {
        margin: 20px auto;
        text-align: center;
    }

    /* afpakstapel en oplegstapel naast elkaar in het midden */
    deck,
    aflegstapel {
        box-sizing: border-box;
        width: 125px;
        height: 175px;
        display: block;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
    }

    deck {
        left: calc(50% - 132.5px);
    }

    aflegstapel {
        left: calc(50% + 7.5px);
    }

    deck kaart,
    aflegstapel kaart {
        display: block;
        position: absolute;
        left: 0;
        bottom: 0;
    }

    <?php for ($d = $D; $d > 0; $d--) { ?>
        deck kaart:nth-child(<?php echo $d; ?>) {
            left: <?php echo $d; ?>px;
            bottom: <?php echo $d; ?>px;
        }
    <?php } ?>

    <?php for ($a = $A; $a > 0; $a--) { ?>
        aflegstapel kaart:nth-child(<?php echo $a; ?>) {
            left: <?php echo $a; ?>px;
            bottom: <?php echo $a; ?>px;
        }
    <?php } ?>

    /* kaart 22 en hoger liggen bovenop de stapel en vallen niet terug naar onderen */
    deck kaart:nth-child(n+22),
    aflegstapel kaart:nth-child(n+22) {
        left: 21px;
        bottom: 21px;
    }

    <?php
    // Hoeken: 90 = onder, 180 = links, 270 = boven, 0 = rechts
    for ($s = 0; $s < $aantalSpelers; $s++) {
        if ($aantalSpelers === 3) {
            $hoeken = array(270, 0, 180); // boven, rechts, links
            $hoek = $hoeken[$s];
        } else {
            // gelijk verdeeld, met de klok mee, speler 1 onderaan
            $hoek = 90 + (360 * $s / $aantalSpelers);
        }

        $cos = cos(deg2rad($hoek));
        $sin = sin(deg2rad($hoek));

        $rotatie = $hoek - 90;
        while ($rotatie > 90) {
            $rotatie -= 180;
        }
        while ($rotatie < -90) {
            $rotatie += 180;
        }

        if ($aantalSpelers <= 2) {
            $breedte = 'min(96%, 900px)';
        } elseif ($aantalSpelers <= 4) {
            $breedte = abs($sin) > 0.99
                ? 'calc(100% - 4 * var(--rand))'   // boven en onder
                : 'min(60vh, 500px)';              // links en rechts
        } else {
            $breedte = 'min(30%, 300px)';
        }

        echo '.p' . $s . ' {'
            . 'left:calc(50% + ' . number_format($cos, 4, '.', '') . ' * (50% - var(--rand)));'
            . 'top:calc(50% + ' . number_format($sin, 4, '.', '') . ' * (50% - var(--rand)));'
            . 'width:' . $breedte . ';'
            . 'transform:translate(-50%, -50%) rotate(' . number_format($rotatie, 2, '.', '') . 'deg);'
            . "}\n";
    }
    ?>

    @media (max-width: 600px) {
        tafel {
            --rand: 55px;
            width: 100%;
            height: calc(100vh - 180px);
            min-height: 440px;
        }

        kaart img {
            height: 90px;
        }

        hand {
            height: 100px;
        }

        hand kaart {
            min-width: 60px;
            margin-left: -52px;
        }

        deck,
        aflegstapel {
            width: 70px;
            height: 100px;
        }

        deck {
            left: calc(50% - 77.5px);
        }

        aflegstapel {
            left: calc(50% + 7.5px);
        }
    }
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