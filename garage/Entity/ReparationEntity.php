<?php
class ReparationEntity
{
    private int $id;
    private string $nom_client;
    private string $plaque_immatriculation;
    private int $heures_travail;
    private string $type_intervention;
    private string $statut = "EN_ATTENTE";



    public function __construct(){
        $this->statut = "EN_ATTENTE";
    }

    public function getId(): int{
        return $this->id;
    }

    public function setId(int $id): void{
        $this->id = $id;
    }

    public function getNom_client(): string{
        return $this->nom_client;
    }

    public function setNom_client(string $nom_client): void{
        $this->nom_client = $nom_client;
    }

    public function getPlaque_matriculation(): string{
        return $this->plaque_immatriculation;
    }

    public function setPlaque_matriculation(string $plaque_matriculation): void{
        $this->plaque_immatriculation = $plaque_matriculation;
    }

    public function getHeures_travail(): string{
        return $this->heures_travail;
    }

    public function setHeures_travail(int $heure_travail): void{
        $this->heures_travail = $heure_travail;
    }

    public function getType_intervention(): string{
        return $this->type_intervention;
    }

    public function setType_intervention(string $type_intervention): void{
        $this->type_intervention = $type_intervention;
    }

    public function getStatut(): string{
        return $this->statut;
    }

    public function setStatut(string $statut): void{
        $this->statut = $statut;
    }

    public function __toString(): string
    {
        return "ID: {$this->id} | Client: {$this->nom_client} | Plaque: {$this->plaque_matriculation} | Heure travail: {$this->heure_travail} | Type: {$this->type_intervention} | Statut: {$this->statut}";
    }

}