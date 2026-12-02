<?php

require_once __DIR__ . '/deck.php';
require_once __DIR__ . '/aflegstapel.php';
require_once __DIR__ . '/hand.php';

class Spelleider {
    public $Deck;
    public $Aflegstapel;
    public $Spelers;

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
        $this->beurt = ($this->beurt + 1) % count($this->Spelers);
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

    private function speelKaart($kaartid)
    {
        $speler = $this->Spelers[$this->beurt];
        $kaart = $speler->GeefKaart($kaartid);
        $bovensteKaart = end($this->Aflegstapel->Kaarten);

        if (
            $bovensteKaart !== false
            && $kaart->getWaarde() != $bovensteKaart->getWaarde()
            && $kaart->getTeken() != $bovensteKaart->getTeken()
            && $kaart->getWaarde() != 'J'
        ) {
            throw new DomainException("Deze kaart mag niet worden gespeeld.");
        }

        $kaart = $speler->VerwijderVanHand($kaartid);
        $this->Aflegstapel->PlaatsKaart($kaart);

        if ($kaart->getWaarde() == '2') {
            $this->VolgendeSpeler();
            $this->kaartPakken();
            $this->kaartPakken();
            $this->VolgendeSpeler();
        } else {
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
    }
}
?>