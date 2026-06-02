<?php
require_once '../classes/Categorie.php';

$catModel    = new Categorie();
$message     = '';
$messageType = '';
$editData    = null;

// ── Traitement POST ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $ok          = $catModel->create($_POST['libelle']);
        $message     = $ok ? 'Catégorie ajoutée.' : 'Erreur lors de l\'ajout.';
        $messageType = $ok ? 'success' : 'danger';

    } elseif ($action === 'update') {
        $ok          = $catModel->update((int)$_POST['id'], $_POST['libelle']);
        $message     = $ok ? 'Catégorie mise à jour.' : 'Erreur.';
        $messageType = $ok ? 'success' : 'danger';

    } elseif ($action === 'delete') {
        $res         = $catModel->delete((int)$_POST['id']);
        $message     = $res['message'];
        $messageType = $res['success'] ? 'success' : 'danger';
    }
}

if (isset($_GET['edit'])) {
    $editData = $catModel->getById((int)$_GET['edit']);
}

$categories = $catModel->getAll();
$pageTitle  = 'Catégories';
include 'layout/header.php';
?>

<div class="container">

  <div class="page-header">
    <h1>Gestion des <span>Catégories</span></h1>
  </div>

  <?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <!-- Formulaire -->
  <div class="card" style="margin-bottom:2rem;">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1.25rem;">
      <?= $editData ? '✏️ Modifier la catégorie' : '➕ Nouvelle catégorie' ?>
    </h2>

    <form method="post" action="categories.php">
      <input type="hidden" name="action" value="<?= $editData ? 'update' : 'create' ?>">
      <?php if ($editData): ?>
        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
      <?php endif; ?>

      <div class="form-grid" style="grid-template-columns: 1fr auto;">
        <div class="form-group">
          <label for="libelle">Libellé de la catégorie</label>
          <input type="text" id="libelle" name="libelle" required
                 value="<?= htmlspecialchars($editData['libelle'] ?? '') ?>"
                 placeholder="ex. Roman, Informatique, Histoire…">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <?= $editData ? 'Enregistrer' : 'Ajouter' ?>
        </button>
        <?php if ($editData): ?>
          <a href="categories.php" class="btn btn-outline">Annuler</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Liste -->
  <div class="card">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1.25rem;">
      Catégories disponibles (<?= count($categories) ?>)
    </h2>

    <?php if (empty($categories)): ?>
      <p style="color:var(--ink-muted);font-style:italic;">Aucune catégorie enregistrée.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Libellé</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $c): ?>
          <tr>
            <td class="muted"><?= $c['id'] ?></td>
            <td><span class="badge badge-cat"><?= htmlspecialchars($c['libelle']) ?></span></td>
            <td>
              <a href="categories.php?edit=<?= $c['id'] ?>" class="btn btn-outline btn-sm">✏️ Modifier</a>
              <form method="post" action="categories.php" style="display:inline;"
                    onsubmit="return confirm('Supprimer cette catégorie ?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"     value="<?= $c['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">🗑 Supprimer</button>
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
