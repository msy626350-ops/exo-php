<?php
require_once 'config/database.php';
$pdo = Database::getInstance();

$nb_livres     = $pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn();
$nb_auteurs    = $pdo->query("SELECT COUNT(*) FROM auteurs")->fetchColumn();
$nb_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$nb_emprunts   = $pdo->query("SELECT COUNT(*) FROM emprunts WHERE date_retour IS NULL")->fetchColumn();

$derniers_livres = $pdo->query(
    "SELECT l.titre, l.annee, CONCAT(a.prenom,' ',a.nom) AS auteur, c.libelle AS categorie
     FROM livres l
     LEFT JOIN auteurs a    ON l.auteur_id    = a.id
     LEFT JOIN categories c ON l.categorie_id = c.id
     ORDER BY l.id DESC LIMIT 5"
)->fetchAll();

$pageTitle = 'Accueil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BiblioApp — Tableau de bord</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
  <a class="nav-brand" href="index.php">📚 BiblioApp</a>
  <a href="pages/livres.php">Livres</a>
  <a href="pages/auteurs.php">Auteurs</a>
  <a href="pages/categories.php">Catégories</a>
  <a href="pages/emprunts.php">Emprunts</a>
</nav>

<div class="container">

  <div class="page-header">
    <h1>Tableau de <span>bord</span></h1>
    <a href="pages/livres.php" class="btn btn-primary">+ Ajouter un livre</a>
  </div>

  <!-- Statistiques -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-num"><?= $nb_livres ?></div>
      <div class="stat-label">Livres</div>
    </div>
    <div class="stat-card">
      <div class="stat-num"><?= $nb_auteurs ?></div>
      <div class="stat-label">Auteurs</div>
    </div>
    <div class="stat-card">
      <div class="stat-num"><?= $nb_categories ?></div>
      <div class="stat-label">Catégories</div>
    </div>
    <div class="stat-card" style="--gold:#c44a27;">
      <div class="stat-num" style="color:var(--accent);"><?= $nb_emprunts ?></div>
      <div class="stat-label">Emprunts en cours</div>
    </div>
  </div>

  <!-- Derniers livres ajoutés -->
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
      <h2 style="font-family:'Playfair Display',serif;font-size:1.3rem;">Derniers livres ajoutés</h2>
      <a href="pages/livres.php" class="btn btn-outline btn-sm">Voir tout →</a>
    </div>

    <?php if (empty($derniers_livres)): ?>
      <p style="color:var(--ink-muted);font-style:italic;">Aucun livre enregistré pour l'instant.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Année</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($derniers_livres as $l): ?>
          <tr>
            <td><strong><?= htmlspecialchars($l['titre']) ?></strong></td>
            <td class="muted"><?= htmlspecialchars($l['auteur']) ?></td>
            <td><span class="badge badge-cat"><?= htmlspecialchars($l['categorie']) ?></span></td>
            <td class="muted"><?= $l['annee'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Raccourcis rapides -->
  <div style="display:flex;gap:1rem;margin-top:1.5rem;flex-wrap:wrap;">
    <a href="pages/auteurs.php"    class="btn btn-secondary">Gérer les auteurs</a>
    <a href="pages/categories.php" class="btn btn-secondary">Gérer les catégories</a>
    <a href="pages/emprunts.php"   class="btn btn-gold">Gérer les emprunts</a>
  </div>

</div>
<?php include 'pages/layout/footer.php'; ?>
