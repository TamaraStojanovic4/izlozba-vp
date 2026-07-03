<?php

use Controllers\KorisnikController;

require_once __DIR__ . "/../app/controllers/KorisnikController.php";
use Controllers\PrijavaController;

require_once __DIR__ . "/../app/controllers/PrijavaController.php";

$url = isset($_GET["url"]) ? $_GET["url"] : "";

$url = trim($url, "/");

$delovi = explode("/", $url);

$kontroler = $delovi[0] ?? "";
$akcija = $delovi[1] ?? "";
$id = $delovi[2] ?? null;

switch ($kontroler)
{

    case "":

        header("Location: /IZLOZBAVP/IZLOZBAVP/public/korisnik/prijava");
        exit;

    case "korisnik":

    $controller = new KorisnikController();

    switch ($akcija)
    {

        case "":

        case "prijava":

            $controller->prikaziLogin();

            break;

        case "stampaJedne":
        case "masterDetail":

            if ($id != null) {
                $controller->stampaMasterDetail($id);
            } else {
                echo "Nije prosleđen ID";
            }

            break;

        case "login":

            $controller->procesuirajLogin();

            break;

        case "registracija":

            $controller->prikaziRegistraciju();

            break;

        case "odjava":

            $controller->odjava();

            break;

        default:

            echo "Nepostojeća akcija.";

            break;
    }

    break;



    case "prijava":

        $controller = new PrijavaController();

        switch ($akcija)
        {

            case "":

            case "unos":

                $controller->unos();

                break;





            case "sacuvaj":

                $controller->sacuvaj();

                break;





            case "lista":

                $controller->lista();

                break;





            case "stampa":

                $controller->stampa();

                break;





            case "stampaJedne":

                if($id != null)
                {
                    $controller->stampaJedne($id);
                }
                else
                {
                    echo "Nije prosleđen ID prijave.";
                }

                break;





            default:

                echo "Nepostojeća akcija.";

                break;

        }

        break;





    default:

        echo "Nepostojeći kontroler.";

        break;

}