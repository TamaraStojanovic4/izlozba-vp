<?php
namespace Controllers;

use Models\ProdajnaIzlozba;

class IzlozbaController {
    public function apiSve() {
        header("Content-Type: application/json; charset=UTF-8");
        $model = new ProdajnaIzlozba();
        echo json_encode($model->ucitajSve());
    }
}