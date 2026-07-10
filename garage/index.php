<?php

require_once __DIR__ . '/Controllers/ReparationController.php';
class Router
{
    private function __construct()
    {
        // constructor vide pour empêcher l'instanciation de la classe
    }

    public  static  function run():void
    {
        $controller = new ReparationController();

        $uri=$_SERVER['REQUEST_URI'];
        switch ($uri) {
            case '/reservation/index':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    if (isset($_POST['annul'])) {
                        $controller->clotureReparation();
                    } else {
                        $controller->createReparation();
                    }
                } else {
                    $controller->listerReparationEnAttente();
                }
                break;
            default:
                $controller->listerReparationEnAttente();
                break;
            }
              
    }
}

Router::run();
