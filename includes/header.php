<?php /** Variabel: $title, $active, $user */ ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - SIMANTIK FTI</title>
  <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body>
<div class="app">
  <?php require __DIR__ . '/sidebar.php'; ?>
  <div class="content">
    <?php require __DIR__ . '/navbar.php'; ?>
    <main class="p-3 p-lg-4">
      <h1 class="h4 mb-3"><?= e($title) ?></h1>
      <?php require __DIR__ . '/alerts.php'; ?>
