<?php
class kaart {
    private $waarde;
    private $teken;

    function __construct($waarde, $teken) {
        $this->waarde = $waarde;
        $this->teken = $teken;
    }

    public function getWaarde() {
        return $this->waarde;
    }

    public function getTeken() {
        return $this->teken;
    }

    public function ShowKaart($Zichtbaar = false) {
        if ($Zichtbaar) {
            $afbeelding = $this->teken . $this->waarde;
            $naam = $this->waarde . ' van ' . $this->teken;
            if ($this->waarde === 'X' && $this->teken === 'J') {
                $afbeelding = 'XX';
                $naam = 'Joker';
            }
            echo '<img src="img/' . $afbeelding . '.svg" alt="' . $naam . '">';
        } else {
            echo '<img src="img/blauw.svg" alt="Achterkant van een kaart">';
        }
    }
}