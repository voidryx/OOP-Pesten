<?php
require_once __DIR__ . '/kaarten.php';

class Deck {
    public $kaarten;
    private $waardes = array("2", "3", "4", "5", "6", "7", "8", "9", "10", "J", "Q", "K", "A");
    private $tekens = array("H", "S", "R", "K");        
    function __construct()  {
        $this->kaarten = array();
        $this->MaakNieuwDeck();
    }
    private function MaakNieuwDeck() {
        $nr=0;
        for($T=0; $T < count($this->tekens); $T++) {
            for($W=0; $W < count($this->waardes); $W++) {
                $this->kaarten[$nr] = new kaart($this->waardes[$W], $this->tekens[$T]);
                $nr++;
            }
        }

        $this->kaarten[$nr++] = new kaart('X', 'J');
        $this->kaarten[$nr] = new kaart('X', 'J');
    }
    public function ShowDeck() {
        echo '<deck onclick="window.location.href=`startspel.php?Kaart=pakken`;">';
        foreach ($this->kaarten as $kaart) {
            echo "<kaart>";
            $kaart->ShowKaart();
            echo "</kaart>";
        }
        echo "</deck>";
    }
    public function rapen() {
        if (empty($this->kaarten)) {
            throw new UnderflowException("Er zitten geen kaarten meer in het deck.");
        }

        return array_shift($this->kaarten);
    }
    public function schudden() {
        shuffle($this->kaarten);
        shuffle($this->kaarten);
    }
}
?>