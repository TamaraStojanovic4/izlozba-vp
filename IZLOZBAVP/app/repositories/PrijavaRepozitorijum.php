<?php

namespace Repositories;

use Repositories\ProizvodRepozitorijum;
use Models\Prijava;

require_once __DIR__ . "/../../config/Konekcija.php";

class PrijavaRepozitorijum extends \Konekcija
{

    public function lista($filter = "")
    {

        if ($filter != "") {

            $sql = "SELECT *
                    FROM vwprijave
                    WHERE nazivFirme LIKE ?
                    ORDER BY prijavaId DESC";

            $stmt = $this->db->prepare($sql);

            $stmt->execute(["%".$filter."%"]);

        } else {

            $sql = "SELECT *
                    FROM vwprijave
                    ORDER BY prijavaId DESC";

            $stmt = $this->db->prepare($sql);

            $stmt->execute();

        }

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);

    }



    public function pronadjiPoId($id)
    {
        $sql = "SELECT 
                    p.*,
                    i.nazivIzlozbe,
                    i.mesto,
                    i.organizator,
                    i.datumIzlozbe
                FROM vwprijave p
                JOIN prodajnaIzlozba i ON p.izlozbaId = i.izlozbaId
                WHERE p.prijavaId = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $prijava = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$prijava) {
            return null;
        }

        $sql2 = "SELECT *
                FROM proizvod
                WHERE prijavaId = ?";

        $stmt2 = $this->db->prepare($sql2);
        $stmt2->execute([$id]);

        $prijava['proizvodi'] = $stmt2->fetchAll(\PDO::FETCH_ASSOC);

        return $prijava;
    }




    public function obrisi($id)
    {

        $stmt = $this->db->prepare("CALL ObrisiPrijavu(?)");
        return $stmt->execute([$id]);

    }




    public function izmeni($id, $podaci)
    {

        $sql = "UPDATE prijava
                SET nazivFirme=?,
                    grad=?,
                    telefon=?,
                    email=?
                WHERE prijavaId=?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([

            $podaci["nazivFirme"],
            $podaci["grad"],
            $podaci["telefon"],
            $podaci["email"],
            $id

        ]);

    }






    public function sacuvajKompletno(Prijava $prijava, string $mestoIzlozbe)
    {

        $this->zapocniTransakciju();

        try {

            $stmtBroj = $this->db->prepare(
                "SELECT COUNT(*)
                 FROM prijava
                 WHERE izlozbaId=?"
            );

            $stmtBroj->execute([
                $prijava->izlozba->izlozbaId
            ]);

            $trenutno = $stmtBroj->fetchColumn();

            $xml = simplexml_load_file(
                __DIR__ .
                "/../../config/" .
                $mestoIzlozbe .
                ".xml"
            );

            $max = (int)$xml->MaxBrojFirmi;

            if ($trenutno >= $max) {

                $this->ponistiTransakciju();

                return [

                    "status"=>"greska",

                    "poruka"=>"Nema više slobodnih mesta."

                ];

            }



            $stmt = $this->db->prepare(

                "INSERT INTO prijava
                (
                izlozbaId,
                nazivFirme,
                pib,
                adresa,
                grad,
                telefon,
                email,
                imeKoordinatora,
                prezimeKoordinatora
                )

                VALUES

                (?,?,?,?,?,?,?,?,?)"

            );

            $stmt->execute([

                $prijava->izlozba->izlozbaId,

                $prijava->nazivFirme,

                $prijava->pib,

                $prijava->adresa,

                $prijava->grad,

                $prijava->telefon,

                $prijava->email,

                $prijava->imeKoordinatora,

                $prijava->prezimeKoordinatora

            ]);



            $idPrijave = $this->db->lastInsertId();



            $stmt2 = $this->db->prepare(

                "INSERT INTO proizvod

                (

                prijavaId,

                nazivProizvoda,

                kategorija,

                cena,

                kolicina,

                opis

                )

                VALUES

                (?,?,?,?,?,?)"

            );



            foreach ($prijava->stavkeProizvoda as $p) {

                $stmt2->execute([

                    $idPrijave,

                    $p->nazivProizvoda,

                    $p->kategorija,

                    $p->cena,

                    $p->kolicina,

                    $p->opis

                ]);

            }

            $this->potvrdiTransakciju();

            return [

                "status"=>"uspeh",

                "prijavaId"=>$idPrijave,

                "poruka"=>"Prijava je uspešno sačuvana."

            ];

        }

        catch (\Exception $e) {

            $this->ponistiTransakciju();

            return [

                "status"=>"greska",

                "poruka"=>$e->getMessage()

            ];

        }

    }

}