<?php

namespace Controllers;

use Repositories\PrijavaRepozitorijum;
use Repositories\ProdajnaIzlozbaRepozitorijum;
use Models\Prijava;
use Models\Proizvod;
use Models\ProdajnaIzlozba;

require_once __DIR__ . "/../repositories/PrijavaRepozitorijum.php";
require_once __DIR__ . "/../models/Prijava.php";
require_once __DIR__ . "/../models/Proizvod.php";
require_once __DIR__ . "/../models/ProdajnaIzlozba.php";
require_once __DIR__ . "/../repositories/ProdajnaIzlozbaRepozitorijum.php";

class PrijavaController
{

    private $repozitorijum;

    public function __construct()
    {
        $this->repozitorijum = new PrijavaRepozitorijum();
    }

    public function lista()
    {

        $filter = "";

        if(isset($_GET["filter"]))
        {
            $filter = trim($_GET["filter"]);
        }

        $prijave = $this->repozitorijum->lista($filter);

        require __DIR__."/../views/prijava/lista.php";

    }






    public function unos()
    {

        $repoIzlozba = new ProdajnaIzlozbaRepozitorijum();

        $izlozbe = $repoIzlozba->ucitajSve();

        require __DIR__ . "/../views/prijava/prijavaMasterDetail.php";

    }







    public function stampa()
    {

        $prijave = $this->repozitorijum->lista();

        require __DIR__."/../views/prijava/stampaSve.php";

    }








    public function stampaJedne($id)
    {

        $prijava = $this->repozitorijum->pronadjiPoId($id);

        require __DIR__."/../views/prijava/parametarskaStampa.php";

    }









    public function sacuvaj()
    {

        if(session_status()==PHP_SESSION_NONE)
        {
            session_start();
        }

        if($_SERVER["REQUEST_METHOD"]!="POST")
        {
            header("Location: /");
            exit;
        }

        $prijava = new Prijava();

        $izlozba = new ProdajnaIzlozba();

        $izlozba->izlozbaId = $_POST["izlozbaId"];

        $prijava->izlozba = $izlozba;

        $prijava->nazivFirme = trim($_POST["nazivFirme"]);

        $prijava->pib = trim($_POST["pib"]);

        $prijava->adresa = trim($_POST["adresa"]);

        $prijava->grad = trim($_POST["grad"]);

        $prijava->telefon = trim($_POST["telefon"]);

        $prijava->email = trim($_POST["email"]);

        $prijava->imeKoordinatora = trim($_POST["imeKoordinatora"]);

        $prijava->prezimeKoordinatora = trim($_POST["prezimeKoordinatora"]);

        $prijava->stavkeProizvoda = [];

        if(isset($_POST["nazivProizvoda"]))
        {

            foreach($_POST["nazivProizvoda"] as $i=>$naziv)
            {

                if(trim($naziv)=="")
                {
                    continue;
                }

                $proizvod = new Proizvod();

                $proizvod->nazivProizvoda = $naziv;

                $proizvod->kategorija = $_POST["kategorija"][$i];

                $proizvod->cena = $_POST["cena"][$i];

                $proizvod->kolicina = $_POST["kolicina"][$i];

                $proizvod->opis = $_POST["opis"][$i];

                $prijava->stavkeProizvoda[] = $proizvod;

            }

        }

        $rezultat = $this->repozitorijum->sacuvajKompletno(

            $prijava,

            $_POST["mestoIzlozbe"]

        );

        if($rezultat["status"]=="uspeh")
        {
            $_SESSION["poruka"]="Prijava uspešno sačuvana.";
        }
        else
        {
            $_SESSION["greska"]=$rezultat["poruka"];
        }

        header("Location: /prijave/unos");

        exit;

    }

    // REST API

    public function apiPost()
    {
        $json = json_decode(file_get_contents("php://input"), true);

        $prijava = new Prijava();

        $izlozba = new ProdajnaIzlozba();
        $izlozba->izlozbaId = $json["izlozbaId"];

        $prijava->izlozba = $izlozba;

        $prijava->nazivFirme = $json["nazivFirme"];
        $prijava->pib = $json["pib"];
        $prijava->adresa = $json["adresa"];
        $prijava->grad = $json["grad"];
        $prijava->telefon = $json["telefon"];
        $prijava->email = $json["email"];
        $prijava->imeKoordinatora = $json["imeKoordinatora"];
        $prijava->prezimeKoordinatora = $json["prezimeKoordinatora"];

        $prijava->stavkeProizvoda = [];

        foreach ($json["stavke"] as $stavka)
        {
            $p = new Proizvod();

            $p->nazivProizvoda = $stavka["nazivProizvoda"];
            $p->kategorija = $stavka["kategorija"];
            $p->cena = $stavka["cena"];
            $p->kolicina = $stavka["kolicina"];
            $p->opis = $stavka["opis"];

            $prijava->dodajProizvod($proizvod);
        }

        echo json_encode(

            $this->repozitorijum->sacuvajKompletno(
                $prijava,
                "Beograd"
            )

        );
    }

    public function apiPut($id)
    {
        $podaci = json_decode(file_get_contents("php://input"), true);

        $this->repozitorijum->izmeni($id, $podaci);

        echo json_encode([
            "status" => "uspeh",
            "poruka" => "Uspešno izmenjeno."
        ]);
    }

    public function apiDelete($id)
    {
        $this->repozitorijum->obrisi($id);

        echo json_encode([
            "status" => "uspeh",
            "poruka" => "Uspešno obrisano."
        ]);
    }

    public function stampaMasterDetail($id)
    {
        $prijava = $this->repozitorijum->pronadjiPoId($id);
        require __DIR__ . "/../views/prijava/prijavaMasterDetailStampa.php";
    }
}