<?php
require_once '../classes/Emprunt.php';
require_once '../classes/Livre.php';

$empruntModel = new Emprunt();
$livreModel   = new Livre();

$message     = '';
$messageType = '';

// ── Traitement POST ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $res         = $empruntModel->create(
            (int)$_POST['livre_id'],
            $_POST['emprunteur'],
            $_POST['date_emprunt']
        );
        $message     = $res['message'];
        $messageType = $res['success'] ? 'success' : 'danger';

    } elseif ($action === 'retour') {
        $res         = $empruntModel->retourner((int)$_POST['id']);
        $message     = $res['message'];
        $messageType = $res['success'] ? 'success' : 'danger';

    } elseif ($action === 'delete') {
        $ok          = $empruntModel->delete((int)$_POST['id']);
        $message     = $ok ? 'Emprunt supprimé.' : 'Erreur.';
        $messageType = $ok ? 'success' : 'danger';
    }
}

// ── Données ─────────────────────────────────────────────────────────
// Onglet actif : 'tous' ou 'en_cours'
$tab     = $_GET['tab'] ?? 'en_cours';
$livres  = $livreModel->getAll();
$emprunts = ($tab === 'tous') ? $empruntModel->getAll() : $empruntModel->getEnCours();

$pageTitle = 'Emprunts';
include 'layout/header.php';
?>

<div class="container">

  <div class="page-header">
    <h1>Gestion des <span>Emprunts</span></h1>
  </div>

  <?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <!-- Formulaire nouvel emprunt -->
  <div class="card" style="margin-bottom:2rem;">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1.25rem;">
      ➕ Enregistrer un emprunt
    </h2>

    <form method="post" action="emprunts.php">
      <input type="hidden" name="action" value="create">

      <div class="form-grid">
        <div class="form-group">
          <label for="livre_id">Livre</label>
          <select id="livre_id" name="livre_id" required>
            <option value="">— Choisir un livre —</option>
            <?php foreach ($livres as $l): ?>
              <option value="<?= $l['id'] ?>" <?= (int)$l['quantite'] === 0 ? 'disabled' : '' ?>>
                <?= htmlspecialchars($l['titre']) ?>
                <?= (int)$l['quantite'] === 0 ? ' (épuisé)' : " ({$l['quantite']} dispo.)" ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="emprunteur">Nom de l'emprunteur</label>
          <input type="text" id="emprunteur" name="emprunteur" required
                 placeholder="Prénom Nom">
        </div>

        <div class="form-group">
          <label for="date_emprunt">Date d'emprunt</label>
          <input type="date" id="date_emprunt" name="date_emprunt"
                 value="<?= date('Y-m-d') ?>" required>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-gold">Enregistrer l'emprunt</button>
      </div>
    </form>
  </div>

  <!-- Onglets -->
  <div class="tabs">
    <a href="emprunts.php?tab=en_cours"
       class="tab-btn <?= $tab === 'en_cours' ? 'active' : '' ?>">
      En cours
    </a>
    <a href="emprunts.php?tab=tous"
       class="tab-btn <?= $tab === 'tous' ? 'active' : '' ?>">
      Tous les emprunts
    </a>
  </div>

  <!-- Liste emprunts -->
  <div class="card">
    <?php if (empty($emprunts)): ?>
      <p style="color:var(--ink-muted);font-style:italic;">
        <?= $tab === 'en_cours' ? 'Aucun emprunt en cours.' : 'Aucun emprunt enregistré.' ?>
      </p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Livre</th>
            <th>Auteur</th>
            <th>Emprunteur</th>
            <th>Date emprunt</th>
            <th>Date retour</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($emprunts as $e):
            $enCours = $e['date_retour'] === null;
          ?>
          <tr>
            <td class="muted"><?= $e['id'] ?></td>
            <td><strong><?= htmlspecialchars($e['livre_titre']) ?></strong></td>
            <td class="muted"><?= htmlspecialchars($e['auteur_nom']) ?></td>
            <td><?= htmlspecialchars($e['emprunteur']) ?></td>
            <td class="muted"><?= date('d/m/Y', strtotime($e['date_emprunt'])) ?></td>
            <td class="muted">
              <?= $enCours ? '<em>—</em>' : date('d/m/Y', strtotime($e['date_retour'])) ?>
            </td>
            <td>
              <span class="badge <?= $enCours ? 'badge-warn' : 'badge-ok' ?>">
                <?= $enCours ? 'En cours' : 'Retourné' ?>
              </span>
            </td>
            <td style="display:flex;gap:.4rem;flex-wrap:wrap;">
              <?php if ($enCours): ?>
              <form method="post" action="emprunts.php"
                    onsubmit="return confirm('Confirmer le retour de ce livre ?')">
                <input type="hidden" name="action" value="retour">
                <input type="hidden" name="id"     value="<?= $e['id'] ?>">
                <button type="submit" class="btn btn-success btn-sm">↩ Retour</button>
              </form>
              <?php endif; ?>

              <form method="post" action="emprunts.php"
                    onsubmit="return confirm('Supprimer cet enregistrement ?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"     value="<?= $e['id'] ?>">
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
