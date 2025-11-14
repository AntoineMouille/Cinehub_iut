<?php
use eftec\bladeone\BladeOne;

require_once("../vendor/autoload.php");

$blade = new BladeOne(__DIR__."/../views", __DIR__."/../cache");
echo $blade->run('modele-base',["titre" => "Un exemple de titre"] );
