<?php

class Konekcija
{
    protected $db;

    public function __construct()
    {
        $host = "localhost";
        $baza = "izlozba";
        $korisnik = "root";
        $lozinka = "";

        try {

            $this->db = new PDO(
                "mysql:host=$host;dbname=$baza;charset=utf8",
                $korisnik,
                $lozinka
            );

            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {

            die("Greška pri povezivanju sa bazom: " . $e->getMessage());

        }
    }

    public function zapocniTransakciju()
    {
        $this->db->beginTransaction();
    }

    public function potvrdiTransakciju()
    {
        $this->db->commit();
    }

    public function ponistiTransakciju()
    {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }
    }

    public function getKonekcija()
    {
        return $this->db;
    }
}