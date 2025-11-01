<?php
//isoler et gérer tous les accès à la base de données pour les contacts

require_once __DIR__ . "/../ContactModel.php";
class ContactDAO{

    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function create(ContactModel $c) : bool{
        $sql = "INSERT INTO contacts (nom, prenom, email, telephone) VALUES (:nom,:prenom,:email,:telephone)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
           'nom'=>$c->getNom(),
           'prenom'=>$c->getPrenom(),
           'email'=>$c->getEmail(),
           'telephone'=>$c->getTelephone()
        ]);
        $c->setId($this->pdo->lastInsertId());
        return $stmt->rowCount() > 0;
    }

    public function getByID(int $id): ?ContactModel{
        $sql = "SELECT * FROM contacts WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if($row){
            return new ContactModel(
                $row['id'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['telephone']
            );
        }else{
            return null;
        }
    }

    public function getAll(): array{
        $sql = "SELECT * FROM contacts";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $contacts = [];

        foreach($rows as $row){
            $contacts[] = new ContactModel(
                $row['id'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['telephone']
            );
        }

        return $contacts;
    } 
    
    public function update(ContactModel $c): bool{
        $sql = "UPDATE contacts SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone WHERE id= :id ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id'=>$c->getId(),
            'nom'=>$c->getNom(),
            'prenom'=>$c->getPrenom(),
            'email'=>$c->getEmail(),
            'telephone'=>$c->getTelephone()
        ]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool{
        $sql = "DELETE FROM contacts WHERE id= :id ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id'=>$id]);
        return $stmt->rowCount() > 0;
    }
}   
?>
