<?php

include_once("Src/Templates/header.php");

include_once("System/Routing/router.php");
$router = new Router();
$router->run();

include_once("Src/Templates/footer.php");