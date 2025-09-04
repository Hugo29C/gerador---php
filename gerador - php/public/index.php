<?php
// public/index.php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gerador de Currículo - Formulário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">
  <main class="container my-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h4 mb-3">Preencha seus dados</h1>
        <form action="generate.php" method="POST" id="cvForm">
          <!-- Dados pessoais -->
          <div class="mb-3">
            <label class="form-label">Nome Completo</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Data de Nascimento</label>
            <input type="date" name="birthdate" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Idade</label>
            <input type="number" name="age" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Telefone</label>
            <input type="text" name="phone" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Resumo/Objetivo</label>
            <textarea name="summary" rows="3" class="form-control"></textarea>
          </div>
          
          <!-- Experiências -->
          <h2 class="h5">Experiências Profissionais</h2>
          <div id="experienceList"></div>
          <button type="button" class="btn btn-sm btn-outline-primary mb-3" id="addExperience">+ Adicionar Experiência</button>

          <!-- Formação -->
          <h2 class="h5">Formação</h2>
          <div id="educationList"></div>
          <button type="button" class="btn btn-sm btn-outline-primary mb-3" id="addEducation">+ Adicionar Formação</button>

          <!-- Referências -->
          <h2 class="h5">Referências</h2>
          <div id="referenceList"></div>
          <button type="button" class="btn btn-sm btn-outline-primary mb-3" id="addReference">+ Adicionar Referência</button>

          <div>
            <button type="submit" class="btn btn-primary">Gerar Currículo</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/js/form.js"></script>
</body>
</html>