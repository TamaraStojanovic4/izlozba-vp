<?php

namespace Models;

class Prijava
{
    public $prijavaId;

    // ASOCIJACIJA
    public $izlozba;

    public $nazivFirme;
    public $pib;
    public $adresa;
    public $grad;
    public $telefon;
    public $email;
    public $imeKoordinatora;
    public $prezimeKoordinatora;

    // KOMPOZICIJA
    public $stavkeProizvoda = [];

    public function __construct()
    {
        $this->stavkeProizvoda = [];
    }

    public function dodajProizvod(Proizvod $proizvod)
    {
        $this->stavkeProizvoda[] = $proizvod;
    }
}