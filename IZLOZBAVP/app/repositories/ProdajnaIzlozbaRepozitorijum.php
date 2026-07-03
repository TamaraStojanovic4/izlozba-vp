<?php

namespace Repositories;

require_once __DIR__ . "/../../config/Konekcija.php";

use Models\ProdajnaIzlozba;

class ProdajnaIzlozbaRepozitorijum extends \Konekcija
{

    public function ucitajSve()
    {
        $sql = "SELECT *
                FROM prodajnaizlozba
                ORDER BY datumIzlozbe DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function pronadjiPoId($id)
    {
        $sql = "SELECT *
                FROM prodajnaizlozba
                WHERE izlozbaId = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

}