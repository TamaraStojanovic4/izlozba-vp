<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/Konekcija.php";

require_once __DIR__ . "/../app/models/Prijava.php";
require_once __DIR__ . "/../app/models/Proizvod.php";
require_once __DIR__ . "/../app/models/ProdajnaIzlozba.php";

require_once __DIR__ . "/../app/repositories/PrijavaRepozitorijum.php";

use Repositories\PrijavaRepozitorijum;
use Models\Prijava;
use Models\Proizvod;
use Models\ProdajnaIzlozba;

$repo = new PrijavaRepozitorijum();

$metoda = $_SERVER["REQUEST_METHOD"];

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

switch ($metoda)
{

    case "GET":

        if ($id > 0)
        {

            $prijava = $repo->pronadjiPoId($id);

            echo json_encode($prijava);

        }
        else
        {

            $filter = isset($_GET["filter"]) ? $_GET["filter"] : "";

            echo json_encode($repo->lista($filter));

        }

        break;





    case "POST":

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

            $prijava->stavkeProizvoda[] = $p;

        }

        $rezultat = $repo->sacuvajKompletno($prijava, "Beograd");

        echo json_encode($rezultat);

        break;





    case "PUT":

        if ($id == 0)
        {

            echo json_encode([
                "status" => "greska",
                "poruka" => "ID nije prosleđen."
            ]);

            exit;

        }

        $podaci = json_decode(file_get_contents("php://input"), true);

        $repo->izmeni($id, $podaci);

        echo json_encode([
            "status" => "uspeh",
            "poruka" => "Prijava je uspešno izmenjena."
        ]);

        break;





    case "DELETE":

        if ($id == 0)
        {

            echo json_encode([
                "status" => "greska",
                "poruka" => "ID nije prosleđen."
            ]);

            exit;

        }

        $repo->obrisi($id);

        echo json_encode([
            "status" => "uspeh",
            "poruka" => "Prijava je uspešno obrisana."
        ]);

        break;





    default:

        http_response_code(405);

        echo json_encode([
            "status" => "greska",
            "poruka" => "Metoda nije dozvoljena."
        ]);

}