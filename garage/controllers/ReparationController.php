<?php
require_once __DIR__ . '/../models/ReparationModel.php';


class ReparationController{
    private ReparationModel $model;

    public function __construct()
    {
        $this->model = new ReparationModel();
    }

    public function createReparation(){
        $nom=trim($_POST['nom']??'');
        $plaque_matriculation=trim($_POST['plaque_matriculation']??'');
        $heures_travail=trim($_POST['heures_travail']??'');
        $type_intervention=trim($_POST['type_intervention']??'');
          
        $r=new reparationEntity();
        $r->setNom_client($nom);
        $r->setPlaque_matriculation($plaque_matriculation);
        $r->setHeures_travail($heures_travail);
        $r->setType_intervention($type_intervention);

        $this->model->insert($r);

        $reparations = $this->model->selectByStatut("TERMINEE");
        $ca=$this->calculCA($reparations);
        $viewData = [
        "data" => $reparations,
        "errors" => [],
        "ca" => $ca,
        "old" => []
            ];
        require_once __DIR__ . '/../views/web/reparation.html.php';

    }

    public static function verifiePositif(int $valeur): bool
    {
        if ($valeur <= 0) {
            echo "La valeur doit être un entier positif.\n";
            return false;
        }
        return true;
    }

    public function listerReparationEnAttente(): void
    {
        $reparat = $this->model->selectByStatut("TERMINEE");
        $ca=$this->calculCA($reparat);

        $reparations = $this->model->selectByStatut("EN_ATTENTE");
        
        $viewData = [
        "data" => $reparations,
        "errors" => [],
        "ca" => $ca,
        "old" => []
            ];
        require_once __DIR__ . '/../views/web/reparation.html.php';
    }


    public function clotureReparation(): void
    {
        $id = (int)trim($_POST['id'] ?? '');
        $reparation = $this->model->selectById($id);
        if ($reparation !== null && $reparation->getStatut() === "EN_ATTENTE") {
            $this->model->update($reparation);
        }
        $reparations = $this->model->selectByStatut("EN_ATTENTE");
        $viewData = [
            "data"    => $reparations,
            "errors"  => [],
            "ca"      => $this->calculCA($reparations),
            "old"     => []
        ];
        require_once __DIR__ . '/../views/web/reparation.html.php';
    }


    public function calculCA(array $reparations): float
    {
        $caTotal = 0;
        foreach ($reparations as $reparation) {
            if ($reparation->getType_intervention() === "DIAGNOSTIC") {
                $prix = 10000;
            } elseif ($reparation->getType_intervention() === "MECANIQUE") {
                $prix = 25000;
            } elseif ($reparation->getType_intervention() === "CARROSSERIE") {
                $prix = 35000;
            }
            $caTotal += $prix * $reparation->getHeures_travail();
        }
        return $caTotal;
    }

}