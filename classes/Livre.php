<?php
require_once __DIR__ . '/../config/database.php';

class Livre {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    /** Récupère tous les livres avec nom auteur et catégorie */
    public function getAll(): array {
        $sql = "SELECT l.*, 
                       CONCAT(a.prenom, ' ', a.nom) AS auteur_nom,
                       c.libelle AS categorie_libelle
                FROM livres l
                LEFT JOIN auteurs    a ON l.auteur_id    = a.id
                LEFT JOIN categories c ON l.categorie_id = c.id
                ORDER BY l.titre";
        return $this->pdo->query($sql)->fetchAll();
    }

    /** Récupère un livre par son ID */
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare(
            "SELECT l.*, 
                    CONCAT(a.prenom, ' ', a.nom) AS auteur_nom,
                    c.libelle AS categorie_libelle
             FROM livres l
             LEFT JOIN auteurs    a ON l.auteur_id    = a.id
             LEFT JOIN categories c ON l.categorie_id = c.id
             WHERE l.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Recherche des livres par titre ou auteur */
    public function search(string $query): array {
        $q = '%' . $query . '%';
        $stmt = $this->pdo->prepare(
            "SELECT l.*, 
                    CONCAT(a.prenom, ' ', a.nom) AS auteur_nom,
                    c.libelle AS categorie_libelle
             FROM livres l
             LEFT JOIN auteurs    a ON l.auteur_id    = a.id
             LEFT JOIN categories c ON l.categorie_id = c.id
             WHERE l.titre LIKE :q OR a.nom LIKE :q2 OR a.prenom LIKE :q3
             ORDER BY l.titre"
        );
        $stmt->execute([':q' => $q, ':q2' => $q, ':q3' => $q]);
        return $stmt->fetchAll();
    }

    /** Crée un nouveau livre */
    public function create(string $titre, string $isbn, int $annee, int $quantite, int $auteur_id, int $categorie_id): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id)
             VALUES (:titre, :isbn, :annee, :quantite, :auteur_id, :categorie_id)"
        );
        return $stmt->execute([
            ':titre'       => htmlspecialchars(trim($titre)),
            ':isbn'        => htmlspecialchars(trim($isbn)),
            ':annee'       => $annee,
            ':quantite'    => $quantite,
            ':auteur_id'   => $auteur_id,
            ':categorie_id'=> $categorie_id,
        ]);
    }

    /** Met à jour un livre */
    public function update(int $id, string $titre, string $isbn, int $annee, int $quantite, int $auteur_id, int $categorie_id): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE livres 
             SET titre = :titre, isbn = :isbn, annee = :annee, quantite = :quantite,
                 auteur_id = :auteur_id, categorie_id = :categorie_id
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id'          => $id,
            ':titre'       => htmlspecialchars(trim($titre)),
            ':isbn'        => htmlspecialchars(trim($isbn)),
            ':annee'       => $annee,
            ':quantite'    => $quantite,
            ':auteur_id'   => $auteur_id,
            ':categorie_id'=> $categorie_id,
        ]);
    }

    /** Supprime un livre */
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM livres WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Décrémente la quantité disponible (lors d'un emprunt) */
    public function decrementQuantite(int $id): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE livres SET quantite = quantite - 1 WHERE id = :id AND quantite > 0"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /** Incrémente la quantité disponible (lors d'un retour) */
    public function incrementQuantite(int $id): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE livres SET quantite = quantite + 1 WHERE id = :id"
        );
        return $stmt->execute([':id' => $id]);
    }
}
