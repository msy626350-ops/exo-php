<?php
// pages/layout/header.php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Bibliothèque' ?> — BiblioApp</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav>
  <a class="nav-brand" href="../index.php">📚 BiblioApp</a>
  <a href="livres.php"     class="<?= $currentPage === 'livres'      ? 'active' : '' ?>">Livres</a>
  <a href="auteurs.php"    class="<?= $currentPage === 'auteurs'     ? 'active' : '' ?>">Auteurs</a>
  <a href="categories.php" class="<?= $currentPage === 'categories'  ? 'active' : '' ?>">Catégories</a>
  <a href="emprunts.php"   class="<?= $currentPage === 'emprunts'    ? 'active' : '' ?>">Emprunts</a>
</nav>
