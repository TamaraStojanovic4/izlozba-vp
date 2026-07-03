<?php

namespace Repositories;

require_once __DIR__ . "/../../config/Konekcija.php";

class KorisnikRepozitorijum extends \Konekcija
{

    public function pronadjiPoKorisnickomImenu($korisnickoIme)
    {
        $sql = "SELECT *
                FROM korisnik
                WHERE korisnickoIme = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$korisnickoIme]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function registruj($korisnickoIme, $lozinka)
    {
        $sql = "INSERT INTO korisnik (korisnickoIme, lozinka)
                VALUES (?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $korisnickoIme,
            $lozinka
        ]);
    }

    public function autentifikuj($korisnickoIme, $lozinka)
    {
        $korisnik = $this->pronadjiPoKorisnickomImenu($korisnickoIme);

        if (!$korisnik) {
            return false;
        }

        if ($korisnik["lozinka"] === $lozinka) {
            return $korisnik;
        }

        return false;
    }
}