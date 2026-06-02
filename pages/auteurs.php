<?php
require_once '../classes/Auteur.php';

$auteurModel = new Auteur();
$message     = '';
$messageType = '';
$editData    = null;

// ── Traitement des actions POST ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $ok = $auteurModel->create($_POST['nom'], $_POST['prenom'], $_POST['nationalite']);
        $message     = $ok ? 'Auteur ajouté avec succès.' : 'Erreur lors de l\'ajout.';
        $messageType = $ok ? 'success' : 'danger';

    } elseif ($action === 'update') {
        $ok = $auteurModel->update((int)$_POST['id'], $_POST['nom'], $_POST['prenom'], $_POST['nationalite']);
        $message     = $ok ? 'Auteur mis à jour avec succès.' : 'Erreur lors de la mise à jour.';
        $messageType = $ok ? 'success' : 'danger';

    } elseif ($action === 'delete') {
        $res         = $auteurModel->delete((int)$_POST['id']);
        $message     = $res['message'];
        $messageType = $res['success'] ? 'success' : 'danger';
    }
}

// ── Chargement du formulaire d'édition ──────────────────────────────
if (isset($_GET['edit'])) {
    $editData = $auteurModel->getById((int)$_GET['edit']);
}

$auteurs   = $auteurModel->getAll();
$pageTitle = 'Auteurs';
include 'layout/header.php';
?>

<div class="container">

  <div class="page-header">
    <h1>Gestion des <span>Auteurs</span></h1>
  </div>

  <?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <!-- ── Formulaire Ajout / Édition ── -->
  <div class="card" style="margin-bottom:2rem;">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1.25rem;">
      <?= $editData ? '✏️ Modifier l\'auteur' : '➕ Nouvel auteur' ?>
    </h2>

    <form method="post" action="auteurs.php">
      <input type="hidden" name="action" value="<?= $editData ? 'update' : 'create' ?>">
      <?php if ($editData): ?>
        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
      <?php endif; ?>

      <div class="form-grid">
        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" required
                 value="<?= htmlspecialchars($editData['nom'] ?? '') ?>"
                 placeholder="ex. Hugo">
        </div>
        <div class="form-group">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom" required
                 value="<?= htmlspecialchars($editData['prenom'] ?? '') ?>"
                 placeholder="ex. Victor">
        </div>
        <div class="form-group">
          <label for="nationalite">Nationalité</label>
          <input type="text" id="nationalite" name="nationalite"
                 value="<?= htmlspecialchars($editData['nationalite'] ?? '') ?>"
                 placeholder="ex. Française">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">
          <?= $editData ? 'Enregistrer les modifications' : 'Ajouter l\'auteur' ?>
        </button>
        <?php if ($editData): ?>
          <a href="auteurs.php" class="btn btn-outline">Annuler</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- ── Liste des auteurs ── -->
  <div class="card">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1.25rem;">
      Liste des auteurs (<?= count($auteurs) ?>)
    </h2>

    <?php if (empty($auteurs)): ?>
      <p style="color:var(--ink-muted);font-style:italic;">Aucun auteur enregistré.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Nationalité</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($auteurs as $a): ?>
          <tr>
            <td class="muted"><?= $a['id'] ?></td>
            <td><strong><?= htmlspecialchars($a['nom']) ?></strong></td>
            <td><?= htmlspecialchars($a['prenom']) ?></td>
            <td class="muted"><?= htmlspecialchars($a['nationalite']) ?></td>
            <td>
              <a href="auteurs.php?edit=<?= $a['id'] ?>" class="btn btn-outline btn-sm">✏️ Modifier</a>

              <form method="post" action="auteurs.php" style="display:inline;"
                    onsubmit="return confirm('Supprimer cet auteur ?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"     value="<?= $a['id'] ?>">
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
