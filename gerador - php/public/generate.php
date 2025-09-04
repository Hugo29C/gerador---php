<?php
// public/generate.php
function e($str) {
  return htmlspecialchars($str ?? "", ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <title>Currículo Gerado</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">
  <main class="container my-4">
    <div class="card shadow-sm p-4">
      <h1><?php echo e($_POST['name']); ?></h1>
      <p><strong>Email:</strong> <?php echo e($_POST['email']); ?> | <strong>Telefone:</strong> <?php echo e($_POST['phone']); ?></p>
      <p><strong>Idade:</strong> <?php echo e($_POST['age']); ?> anos</p>
      
      <h2 class="h5">Resumo</h2>
      <p><?php echo nl2br(e($_POST['summary'])); ?></p>

      <h2 class="h5">Experiências</h2>
      <?php if (!empty($_POST['experiences'])): ?>
        <ul>
          <?php foreach ($_POST['experiences'] as $exp): ?>
            <li><?php echo e($exp['role']); ?> - <?php echo e($exp['company']); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <h2 class="h5">Formação</h2>
      <?php if (!empty($_POST['education'])): ?>
        <ul>
          <?php foreach ($_POST['education'] as $ed): ?>
            <li><?php echo e($ed['course']); ?> - <?php echo e($ed['institution']); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <h2 class="h5">Referências</h2>
      <?php if (!empty($_POST['references'])): ?>
        <ul>
          <?php foreach ($_POST['references'] as $ref): ?>
            <li><?php echo e($ref['name']); ?> (<?php echo e($ref['contact']); ?>)</li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <button onclick="window.print();" class="btn btn-primary mt-3">Imprimir / Salvar PDF</button>
    </div>
  </main>
</body>
</html>