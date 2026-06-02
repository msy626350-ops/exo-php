<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Livre.php';

class Emprunt {
    private PDO $pdo;
    private Livre $livreModel;

    public function __construct() {
        $this->pdo        = Database::getInstance();
        $this->livreModel = new Livre();
    }

    /** Récupère tous les emprunts avec détails */
    public function getAll(): array {
        $sql = "SELECT e.*,
                       l.titre AS livre_titre,
                       CONCAT(a.prenom, ' ', a.nom) AS auteur_nom
                FROM emprunts e
                JOIN livres  l ON e.livre_id = l.id
                JOIN auteurs a ON l.auteur_id = a.id
                ORDER BY e.date_emprunt DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    /** Récupère les emprunts en cours (non retournés) */
    public function getEnCours(): array {
        $stmt = $this->pdo->prepare(
            "SELECT e.*,
                    l.titre AS livre_titre,
                    CONCAT(a.prenom, ' ', a.nom) AS auteur_nom
             FROM emprunts e
             JOIN livres  l ON e.livre_id = l.id
             JOIN auteurs a ON l.auteur_id = a.id
             WHERE e.date_retour IS NULL
             ORDER BY e.date_emprunt DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Crée un nouvel emprunt */
    public function create(int $livre_id, string $emprunteur, string $date_emprunt): array {
        // Vérifier la disponibilité
        if (!$this->livreModel->decrementQuantite($livre_id)) {
            return ['success' => false, 'message' => 'Ce livre n\'est plus disponible (quantité = 0).'];
        }
        $stmt = $this->pdo->prepare(
            "INSERT INTO emprunts (livre_id, emprunteur, date_emprunt)
             VALUES (:livre_id, :emprunteur, :date_emprunt)"
        );
        $stmt->execute([
            ':livre_id'     => $livre_id,
            ':emprunteur'   => htmlspecialchars(trim($emprunteur)),
            ':date_emprunt' => $date_emprunt,
        ]);
        return ['success' => true, 'message' => 'Emprunt enregistré avec succès.'];
    }

    /** Enregistre le retour d'un livre */
    public function retourner(int $id): array {
        // Récupérer le livre_id
        $stmt = $this->pdo->prepare("SELECT livre_id, date_retour FROM emprunts WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $emprunt = $stmt->fetch();

        if (!$emprunt) {
            return ['success' => false, 'message' => 'Emprunt introuvable.'];
        }
        if ($emprunt['date_retour'] !== null) {
            return ['success' => false, 'message' => 'Ce livre a déjà été retourné.'];
        }

        // Marquer le retour
        $upd = $this->pdo->prepare(
            "UPDATE emprunts SET date_retour = CURDATE() WHERE id = :id"
        );
        $upd->execute([':id' => $id]);

        // Remettre en stock
        $this->livreModel->incrementQuantite($emprunt['livre_id']);

        return ['success' => true, 'message' => 'Retour enregistré avec succès.'];
    }

    /** Supprime un emprunt */
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM emprunts WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
