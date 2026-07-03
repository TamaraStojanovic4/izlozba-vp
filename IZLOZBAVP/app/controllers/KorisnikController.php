<?php

namespace Controllers;

use Repositories\KorisnikRepozitorijum;

require_once __DIR__ . "/../repositories/KorisnikRepozitorijum.php";

class KorisnikController
{
    private $repo;

    public function __construct()
    {
        $this->repo = new KorisnikRepozitorijum();
    }

    public function prikaziLogin()
    {
        require_once __DIR__ . '/../views/korisnik/prijava.php';
    }

    public function prikaziRegistraciju()
    {
        require_once __DIR__ . '/../views/korisnik/registracija.php';
    }

    public function procesuirajLogin()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $korisnickoIme = $_POST['korisnickoIme'] ?? '';
        $lozinka = $_POST['lozinka'] ?? '';

        // VALIDACIJA
        if (empty($korisnickoIme) || empty($lozinka)) {
            $_SESSION['greska'] = "Сва поља су обавезна за пријаву!";
            header("Location: /IZLOZBAVP/IZLOZBAVP/public/korisnik/prijava");
            exit;
        }

        $korisnik = $this->repo->pronadjiPoKorisnickomImenu($korisnickoIme);

        if ($korisnik && trim($korisnik['lozinka']) === trim($lozinka)) {

            $_SESSION['korisnik'] = $korisnik['korisnickoIme'];

            header("Location: /IZLOZBAVP/IZLOZBAVP/public/prijava/lista");
            exit;

        } else {

            $_SESSION['greska'] = "Неисправно корисничко име или лозинка!";

            header("Location: /IZLOZBAVP/IZLOZBAVP/public/korisnik/prijava");
            exit;
        }
    }

    public function odjava()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();

        header("Location: /IZLOZBAVP/IZLOZBAVP/public/korisnik/prijava");
        exit;
    }
}