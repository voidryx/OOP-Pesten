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
            echo '<img src="img/' . $this->teken . $this->waarde . '.svg" alt="' . $this->waarde . ' van ' . $this->teken . '">';
        } else {
            echo '<img src="img/blauw.svg" alt="Achterkant van een kaart">';
        }
    }
}