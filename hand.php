<?php
class hand {

    private $Kaarten;
    private $spelernr;
    public function __construct($spelernr) {
        $this->spelernr = $spelernr;
        $this->Kaarten = array();
    }
    public function ToevoegenAanHand($kaart) {
        array_push($this->Kaarten, $kaart);
    }

    public function getAantalKaarten() {
        return count($this->Kaarten);
    }

    public function GeefKaart($id) {
        if (!array_key_exists($id, $this->Kaarten)) {
            throw new OutOfBoundsException("De kaart bestaat niet in deze hand.");
        }

        return $this->Kaarten[$id];
    }

    public function showhand($huidigeSpeler) {
        echo "<hand class='p" . $this->spelernr . "'>";
        foreach ($this->Kaarten as $key => $kaart) {
            echo "<kaart onclick='window.location.href=`startspel.php?Kaart="
                . $key
                . "`;'>";

            if ($this->spelernr == $huidigeSpeler) {
                $kaart->ShowKaart(true);
            } else {
                $kaart->ShowKaart();
            }

            echo "</kaart>";
        }
        echo "</hand>";
    }

    public function VerwijderVanHand($id) {
        $kaart = $this->GeefKaart($id);
        unset($this->Kaarten[$id]);
        $this->herschikHand();
        return $kaart;
    }

    private function herschikHand() {
        $nr = 0;
        $tijdelijkDeck = $this->Kaarten;
        $this->Kaarten = array();

        foreach ($tijdelijkDeck as $kaart) {
            $this->Kaarten[$nr] = $kaart;
            $nr++;
        }
    }

}
?>