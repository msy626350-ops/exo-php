<?php
require_once __DIR__ . '/../config/database.php';

class Categorie {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    /** Récupère toutes les catégories */
    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY libelle");
        return $stmt->fetchAll();
    }

    /** Récupère une catégorie par son ID */
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Crée une nouvelle catégorie */
    public function create(string $libelle): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO categories (libelle) VALUES (:libelle)"
        );
        return $stmt->execute([':libelle' => htmlspecialchars(trim($libelle))]);
    }

    /** Met à jour une catégorie */
    public function update(int $id, string $libelle): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE categories SET libelle = :libelle WHERE id = :id"
        );
        return $stmt->execute([
            ':id'      => $id,
            ':libelle' => htmlspecialchars(trim($libelle)),
        ]);
    }

    /** Supprime une catégorie (vérifie s'il y a des livres) */
    public function delete(int $id): array {
        $check = $this->pdo->prepare("SELECT COUNT(*) FROM livres WHERE categorie_id = :id");
        $check->execute([':id' => $id]);
        if ($check->fetchColumn() > 0) {
            return ['success' => false, 'message' => 'Impossible : des livres appartiennent à cette catégorie.'];
        }
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return ['success' => true, 'message' => 'Catégorie supprimée avec succès.'];
    }
}
