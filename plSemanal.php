<?include "conexao.php";?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>planner all</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="base.css" rel="stylesheet">

</head>
 
<header>
      <!-- TOPO -->
  <?php include 'topbar.php'; ?>
  <div class="container">

</header>

<body>

  <!-- CARD CENTRAL -->
  <div class="row justify-content-center mt-5">
  <div class="col-md-8">
  <div class="card card-planejamento">

        <h2>Planejamento Semanal</h2>
        <p class="text-muted">Organize suas tarefas fixas da semana</p>

      <form method="POST">
      <div class="row g-2 mt-3">

        <!---- down list ---->
        <div class="col-md-2">
          <select class="form-control">
            <option>Segunda-feira</option>
            <option>Terça-feira</option>
            <option>Quarta-feira</option>
            <option>Quinta-feira</option>
            <option>Sexta-feira</option>
            <option>Sábado</option>
            <option>Domingo</option>
          </select>
        </div>

        <!--- horario -->
        <div class="col-md-2">
          <input type="time" class="form-control">
        </div>

        <!--- text box --->
        <div class="col-md-6">
          <input type="text" class="form-control" placeholder="Adicionar tarefa semanal fixa...">
        </div>

        <!--- botao add --->
        <div class="col-md-2">
          <button class="btn btn-roxo w-100">+ Adicionar</button>
        </div>

        <!--- todos os dias --->
        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox">
          <label class="form-check-label">
          Adicionar a todos os dias
          </label>
        </div>
      </div>
      </form>
  </div>

      <!-- carde tarefas -->
      <div class="card card-planejamento text-center">
        <p>Nenhuma tarefa semanal definida.</p>
        <small>Adicione tarefas que se repetem toda semana!</small>
      </div>

<script src="funcoes.js"></script>

</body>
</html>