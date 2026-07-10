<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../Entity/ReparationEntity.php';


class ReparationModel extends Database
{
    public function __construct()
    {
       parent::__construct();
    }
    public  function selectAll(): array
    {
      try {
        $this->openConnexion();
        $sql = "SELECT * FROM " . $this->tableName;
        $stm= $this->pdo->prepare($sql);
        $stm->execute();
        $this->closeConnexion();
        return   $stm->fetchAll(\PDO::FETCH_CLASS,$this->classeName);
      } catch (\PDOException $e) {
        echo "Connection failed " . $e->getMessage();
        return [];
      }
    }

    public function selectById(int $id): ?ReservationEntity{

        $this->openConnexion();

        $sql = "SELECT * FROM " . $this->tableName . " WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        $this->closeConnexion();

        $stmt->setFetchMode(\PDO::FETCH_CLASS, $this->classeName);
        $result = $stmt->fetch();

        return $result !== false ? $result : null;
    }

    public  function insert(ReparationEntity $reparation): int
    {
        $this->openConnexion();

        $nom=$reparation->getNom_client();
        $plaque=$reparation->getPlaque_matriculation();
        $heure=$reparation->getHeure_travail();
        $type=$reparation->getType_intervention();
        $statut=$reparation->getStatut();

        $sql = "INSERT INTO " . $this->tableName . " (nom_client,plaque_matriculation, heure_travail, type_intervention, statut) 
        VALUES ( '$nom', '$plaque', '$heure', '$type', '$statut')";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $this->closeConnexion();
        return $stmt->rowCount();
    }

    public function update(ReservationEntity $reservation): int
    {
        $this->openConnexion();

        $nom=$reparation->getNom_client();
        $plaque=$reparation->getPlaque_matriculation();
        $heure=$reparation->getHeure_travail();
        $type=$reparation->getType_intervention();
        $statut="TERMINE";

        $sql = "UPDATE " . $this->tableName . " SET nom_client='$nom', plaque_matriculation='$plaque', heure_travail='$heure', type_intervention='$type', statut='$statut' WHERE id='$id'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $this->closeConnexion();
        return $stmt->rowCount();
    }

    public function selectByStatut(string $statut): array
    {
        $this->openConnexion();

        $sql = "SELECT * FROM " . $this->tableName . " WHERE statut='$statut'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $this->closeConnexion();
        return   $stmt->fetchAll(\PDO::FETCH_CLASS,$this->classeName);
    }

    public function interventionPlusFrequente(): ?array
    {
        $this->openConnexion();

        $sql = "SELECT type_intervention,COUNT(*) AS total FROM reparations GROUP BY type_intervention ORDER BY total DESC LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->closeConnexion();

        return $result ?: null;
    }

}