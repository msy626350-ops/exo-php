<?php
require_once '../classes/Livre.php';
require_once '../classes/Auteur.php';
require_once '../classes/Categorie.php';

$livreModel  = new Livre();
$auteurModel = new Auteur();
$catModel    = new Categorie();

$message     = '';
$messageType = '';
$editData    = null;

// ── Traitement POST ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $titre        = $_POST['titre']        ?? '';
    $isbn         = $_POST['isbn']         ?? '';
    $annee        = (int)($_POST['annee']  ?? 0);
    $quantite     = (int)($_POST['quantite'] ?? 1);
    $auteur_id    = (int)($_POST['auteur_id'] ?? 0);
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);

    if ($action === 'create') {
        $ok          = $livreModel->create($titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id);
        $message     = $ok ? 'Livre ajouté avec succès.' : 'Erreur lors de l\'ajout.';
        $messageType = $ok ? 'success' : 'danger';

    } elseif ($action === 'update') {
        $ok          = $livreModel->update((int)$_POST['id'], $titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id);
        $message     = $ok ? 'Livre mis à jour avec succès.' : 'Erreur.';
        $messageType = $ok ? 'success' : 'danger';

    } elseif ($action === 'delete') {
        $ok          = $livreModel->delete((int)$_POST['id']);
        $message     = $ok ? 'Livre supprimé.' : 'Erreur.';
        $messageType = $ok ? 'success' : 'danger';
    }
}

if (isset($_GET['edit'])) {
    $editData = $livreModel->getById((int)$_GET['edit']);
}

// ── Recherche ────────────────────────────────────────────────────────
$search = trim($_GET['search'] ?? '');
$livres = $search ? $livreModel->search($search) : $livreModel->getAll();

$auteurs    = $auteurModel->getAll();
$categories = $catModel->getAll();
$pageTitle  = 'Livres';
include 'layout/header.php';
?>

<div class="container">

  <div class="page-header">
    <h1>Gestion des <span>Livres</span></h1>
  </div>

  <?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <!-- Formulaire Ajout/Édition -->
  <div class="card" style="margin-bottom:2rem;">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1.25rem;">
      <?= $editData ? '✏️ Modifier le livre' : '➕ Nouveau livre' ?>
    </h2>

    <form method="post" action="livres.php">
      <input type="hidden" name="action" value="<?= $editData ? 'update' : 'create' ?>">
      <?php if ($editData): ?>
        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
      <?php endif; ?>

      <div class="form-grid">
        <div class="form-group" style="grid-column: 1/-1;">
          <label for="titre">Titre</label>
          <input type="text" id="titre" name="titre" required
                 value="<?= htmlspecialchars($editData['titre'] ?? '') ?>"
                 placeholder="Titre du livre">
        </div>

        <div class="form-group">
          <label for="isbn">ISBN</label>
          <input type="text" id="isbn" name="isbn"
                 value="<?= htmlspecialchars($editData['isbn'] ?? '') ?>"
                 placeholder="978-...">
        </div>

        <div class="form-group">
          <label for="annee">Année de parution</label>
          <input type="number" id="annee" name="annee" min="1000" max="<?= date('Y') ?>"
                 value="<?= $editData['annee'] ?? date('Y') ?>">
        </div>

        <div class="form-group">
          <label for="quantite">Quantité en stock</label>
          <input type="number" id="quantite" name="quantite" min="0"
                 value="<?= $editData['quantite'] ?? 1 ?>">
        </div>

        <div class="form-group">
          <label for="auteur_id">Auteur</label>
          <select id="auteur_id" name="auteur_id" required>
            <option value="">— Sélectionner —</option>
            <?php foreach ($auteurs as $a): ?>
              <option value="<?= $a['id'] ?>"
                <?= (isset($editData['auteur_id']) && $editData['auteur_id'] == $a['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="categorie_id">Catégorie</label>
          <select id="categorie_id" name="categorie_id" required>
            <option value="">— Sélectionner —</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= $c['id'] ?>"
                <?= (isset($editData['categorie_id']) && $editData['categorie_id'] == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['libelle']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <?= $editData ? 'Enregistrer les modifications' : 'Ajouter le livre' ?>
        </button>
        <?php if ($editData): ?>
          <a href="livres.php" class="btn btn-outline">Annuler</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Barre de recherche -->
  <form method="get" action="livres.php" class="search-bar">
    <input type="text" name="search" placeholder="🔍 Rechercher par titre ou auteur…"
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-secondary">Rechercher</button>
    <?php if ($search): ?>
      <a href="livres.php" class="btn btn-outline">✕ Effacer</a>
    <?php endif; ?>
  </form>

  <!-- Liste des livres -->
  <div class="card">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1.25rem;">
      <?= $search ? "Résultats pour « $search »" : "Catalogue" ?> (<?= count($livres) ?>)
    </h2>

    <?php if (empty($livres)): ?>
      <p style="color:var(--ink-muted);font-style:italic;">Aucun livre trouvé.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Catégorie</th>
            <th>Année</th>
            <th>ISBN</th>
            <th>Stock</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($livres as $l):
            $stock = (int)$l['quantite'];
            $badgeClass = $stock === 0 ? 'badge-danger' : ($stock <= 2 ? 'badge-warn' : 'badge-ok');
          ?>
          <tr>
            <td><strong><?= htmlspecialchars($l['titre']) ?></strong></td>
            <td class="muted"><?= htmlspecialchars($l['auteur_nom'] ?? '—') ?></td>
            <td><span class="badge badge-cat"><?= htmlspecialchars($l['categorie_libelle'] ?? '—') ?></span></td>
            <td class="muted"><?= $l['annee'] ?></td>
            <td class="muted" style="font-size:.82rem;"><?= htmlspecialchars($l['isbn']) ?></td>
            <td><span class="badge <?= $badgeClass ?>"><?= $stock ?></span></td>
            <td>
              <a href="livres.php?edit=<?= $l['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
              <form method="post" action="livres.php" style="display:inline;"
                    onsubmit="return confirm('Supprimer ce livre définitivement ?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"     value="<?= $l['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">🗑</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php include 'layout/footer.php'; ?>
