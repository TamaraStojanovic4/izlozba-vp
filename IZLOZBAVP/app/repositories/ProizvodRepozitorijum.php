<?php

namespace Repositories;

require_once __DIR__ . "/../../config/Konekcija.php";

class ProizvodRepozitorijum extends \Konekcija
{

    public function poPrijavi($prijavaId)
    {
        $sql = "SELECT *
                FROM proizvod
                WHERE prijavaId = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$prijavaId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function obrisi($proizvodId)
    {
        $sql = "DELETE FROM proizvod WHERE proizvodId = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$proizvodId]);
    }

}