<?php

session_start();

require_once __DIR__ . "/../config/Konekcija.php";

require_once __DIR__ . "/../app/controllers/PrijavaController.php";
require_once __DIR__ . "/../app/controllers/KorisnikController.php";
require_once __DIR__ . "/../app/controllers/IzlozbaController.php";

require_once __DIR__ . "/../api/router.php";