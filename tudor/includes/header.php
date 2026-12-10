<?php require_once __DIR__ . '/config.php'; $page = $page ?? 'home'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TUDOR | <?= e(ucfirst($page)) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <nav class="nav container">
    <a href="index.php" class="logo"><span class="logo-icon">&#9672;</span> TUDOR</a>
    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">&#9776;</button>
    <ul class="nav-links">
      <li><a href="index.php"    class="<?= $page==='home'?'active':'' ?>">Home</a></li>
      <li><a href="new.php"      class="<?= $page==='new'?'active':'' ?>">New</a></li>
      <li><a href="products.php" class="<?= $page==='products'?'active':'' ?>">Products</a></li>
      <?php if (!empty($_SESSION['user'])): ?>
        <li><a href="auth.php?action=logout">Logout (<?= e($_SESSION['user']) ?>)</a></li>
      <?php else: ?>
        <li><a href="login.php" class="<?= $page==='login'?'active':'' ?>">Login</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>
<?php if ($f = flash()): ?>
  <div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>
