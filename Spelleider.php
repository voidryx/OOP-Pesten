<?php

require_once __DIR__ . '/deck.php';
require_once __DIR__ . '/aflegstapel.php';
require_once __DIR__ . '/hand.php';

class Spelleider {
    public $Deck;
    public $Aflegstapel;
    public $Spelers;
    public $richting = false;

    private $beurt;
    

    function __construct($SpelersAantal) {
        if (!is_int($SpelersAantal) || $SpelersAantal < 1) {
            throw new InvalidArgumentException("Het aantal spelers moet minimaal 1 zijn.");
        }

        $this->Deck = new Deck();
        $this->Aflegstapel = new Aflegstapel();
        $this->Spelers = array();
        $this->Deck->schudden();

        $aantalKaarten = 7;
        if ($SpelersAantal * $aantalKaarten + 1 > count($this->Deck->kaarten)) {
            throw new InvalidArgumentException("Er zijn niet genoeg kaarten voor dit aantal spelers.");
        }

        for ($i = 0; $i < $SpelersAantal; $i++) {
            $this->Spelers[] = new hand($i);
        }

        for ($kaartNr = 0; $kaartNr < $aantalKaarten; $kaartNr++) {
            foreach ($this->Spelers as $speler) {
                $speler->ToevoegenAanHand($this->Deck->rapen());
            }
        }

        $this->Aflegstapel->PlaatsKaart($this->Deck->rapen());
        $this->beurt = random_int(0, $SpelersAantal - 1);
    }

    function VolgendeSpeler()
    {
        $aantalSpelers = count($this->Spelers);

        if ($this->richting) {
            $this->beurt = ($this->beurt - 1 + $aantalSpelers) % $aantalSpelers;
        } else {
            $this->beurt = ($this->beurt + 1) % $aantalSpelers;
        }
    }

    public function getBeurt()
    {
        return $this->beurt;
    }

    function Show()
    {
        echo "<tafel>";
        $this->Deck->ShowDeck();
        $this->Aflegstapel->ShowAflegstapel();
        foreach ($this->Spelers as $speler) {
            $speler->showhand($this->beurt);
        }
        echo "</tafel>";
    }

    private function winnen($kaart, $spelerNr = null)
    {
        if ($spelerNr === null) {
            $spelerNr = $this->beurt;
        }

        if (count($this->Spelers[$spelerNr]->Kaarten) !== 0) {
            return false;
        }

        if (in_array($kaart->getWaarde(), ['2', '8', '10', 'K', 'A', 'J'])) {
            $this->kaartPakken();
            $this->kaartPakken();
            $this->VolgendeSpeler();
            return true;
        }

        echo "<script>alert('Speler " . ($spelerNr + 1) . " heeft gewonnen!');</script>";
        session_destroy();
        return true;
    }


    private function speelKaart($kaartid){
    
        $spelendeSpelerNr = $this->beurt;
        $speler = $this->Spelers[$spelendeSpelerNr];
        $kaart = $speler->GeefKaart($kaartid);
        $bovensteKaart = end($this->Aflegstapel->Kaarten);

    if (
       $bovensteKaart !== false
       && $kaart->getWaarde() != $bovensteKaart->getWaarde()
       && $kaart->getTeken() != $bovensteKaart->getTeken()
       && $kaart->getWaarde() != 'J'
       && $kaart->getWaarde() != 'X'
    ) {
    return; // kaart mag niet: er gebeurt niets
}

        $kaart = $speler->VerwijderVanHand($kaartid);
        $this->Aflegstapel->PlaatsKaart($kaart);

        if ($kaart->getWaarde() == 'X') {
            $this->VolgendeSpeler();
            for ($i = 0; $i < 5; $i++) {
                $this->kaartPakken();
            }
            $this->winnen($kaart, $spelendeSpelerNr);
            return;
        }

        if ($this->winnen($kaart)) {
            return;
        }

        if ($kaart->getWaarde() == '2') {
            $this->VolgendeSpeler();
            $this->kaartPakken();
            $this->kaartPakken();
        }else if ($kaart->getWaarde() == '8') {
            $this->VolgendeSpeler();
            $this->VolgendeSpeler();
        }else if ($kaart->getWaarde() == '10') {
            $aantal = count($this->Spelers);
            $doorTeGeven = [];

            for ($i = 0; $i < $aantal; $i++) {
                $speler = $this->Spelers[$i];
                $kaartenInHand = $speler->getAantalKaarten();

            if ($kaartenInHand > 0) {
                $index = random_int(0, $kaartenInHand - 1);
                $doorTeGeven[$i] = $speler->VerwijderVanHand($index);
            }
        }

        foreach ($doorTeGeven as $i => $gegevenKaart) {
            $rechts = ($i - 1 + $aantal) % $aantal;
            $this->Spelers[$rechts]->ToevoegenAanHand($gegevenKaart);
       }
           $this->VolgendeSpeler();
        }else if ($kaart->getWaarde() == 'K') {
            //niks mag nog een keer spelen
        }else if ($kaart->getWaarde() == 'A') {
            $this->richting = !$this->richting;
            $this->VolgendeSpeler();
        }else {
            $this->VolgendeSpeler();
        }
    }

    public function Klik($waarde)
    {
        if ($waarde == "pakken") {
            $this->kaartPakken();
            $this->VolgendeSpeler();
        } else {
            $this->speelKaart($waarde);
        }
    }

    private function kaartPakken()
    {
        $kaart = $this->Deck->rapen();
        $this->Spelers[$this->beurt]->ToevoegenAanHand($kaart);

        if (count($this->Deck->kaarten) < 3) {
            $kaarten = $this->Aflegstapel->GeefAlleKaarten();

            foreach ($kaarten as $kaart) {
                array_push($this->Deck->kaarten, $kaart);
            }

            $this->Deck->schudden();
        }
    }
}
?>