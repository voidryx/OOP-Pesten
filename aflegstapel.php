<?php

class Aflegstapel {
    public $Kaarten;

    function __construct() {
        $this->Kaarten = array();
    }

    function PlaatsKaart($kaart) {
        $this->Kaarten[] = $kaart;
    }

    function GeefAlleKaarten() {
        $alleKaarten = array();
        end($this->Kaarten);
        $bovensteSleutel = key($this->Kaarten);

        foreach ($this->Kaarten as $sleutel => $kaart) {
            if ($sleutel !== $bovensteSleutel) {
                $alleKaarten[] = $kaart;
                unset($this->Kaarten[$sleutel]);
            }
        }

        return $alleKaarten;
    }

    function getAantalKaarten() {
        return count($this->Kaarten);
    }

    function ShowAflegstapel() {
        echo "<aflegstapel>";

        end($this->Kaarten);
        $bovensteSleutel = key($this->Kaarten);
        foreach ($this->Kaarten as $sleutel => $kaart) {
            echo "<kaart>";
            $kaart->ShowKaart($sleutel === $bovensteSleutel);
            echo "</kaart>";
        }

        echo "</aflegstapel>";
    }
}
