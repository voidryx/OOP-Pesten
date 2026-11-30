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

    public function showhand() {
        echo "<hand class='p" . $this->spelernr . "'>";
        foreach ($this->Kaarten as $kaart) {
            echo "<kaart>";
            $kaart->ShowKaart(true);
            echo "</kaart>";
        }
        echo "</hand>";
    }
}
?>