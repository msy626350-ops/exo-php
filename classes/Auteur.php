<?php
require_once __DIR__ . '/../config/database.php';

class Auteur {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    /** Récupère tous les auteurs */
    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM auteurs ORDER BY nom, prenom");
        return $stmt->fetchAll();
    }

    /** Récupère un auteur par son ID */
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM auteurs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Crée un nouvel auteur */
    public function create(string $nom, string $prenom, string $nationalite): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO auteurs (nom, prenom, nationalite) VALUES (:nom, :prenom, :nationalite)"
        );
        return $stmt->execute([
            ':nom'         => htmlspecialchars(trim($nom)),
            ':prenom'      => htmlspecialchars(trim($prenom)),
            ':nationalite' => htmlspecialchars(trim($nationalite)),
        ]);
    }

    /** Met à jour un auteur existant */
    public function update(int $id, string $nom, string $prenom, string $nationalite): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE auteurs SET nom = :nom, prenom = :prenom, nationalite = :nationalite WHERE id = :id"
        );
        return $stmt->execute([
            ':id'          => $id,
            ':nom'         => htmlspecialchars(trim($nom)),
            ':prenom'      => htmlspecialchars(trim($prenom)),
            ':nationalite' => htmlspecialchars(trim($nationalite)),
        ]);
    }

    /** Supprime un auteur (vérifie s'il a des livres) */
    public function delete(int $id): array {
        // Vérifier si des livres lui sont associés
        $check = $this->pdo->prepare("SELECT COUNT(*) FROM livres WHERE auteur_id = :id");
        $check->execute([':id' => $id]);
        if ($check->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Impossible : cet auteur possède des livres associés.'];
        }
        $stmt = $this->pdo->prepare("DELETE FROM auteurs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return ['success' => true, 'message' => 'Auteur supprimé avec succès.'];
    }
}
