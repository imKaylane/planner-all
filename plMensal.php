<?include "conexao.php";?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Planejamento mensal</title>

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

    <h2>Planejamento Mensal</h2>
    <p class="text-muted">Organize suas tarefas mensais</p>

    <form method="POST">
    <div class="row g-2 mt-3">
        <!---- down list ---->
        <div class="col-md-2">
          
           <select class="form-select">
            <option selected disabled>categoria</option>
            <option>Estudos</option>
            <option>Saude</option>
            <option>Pessoal</option>
            <option>Trabalho</option>
            <option>Financeiro</option>
          </select>
        </div>

        <!--- select dia -->
        <div class="col-md-1">
            <input type="number"
            class="form-control"
            min="1"
            max="31"
            placeholder="dia">
            </input>
        </div>

          <div class="col-md-2">
              <select class="form-select">
               <option selected disabled>categoria</option>
               <option>Estudos</option>
               <option>Saude</option>
               <option>Pessoal</option>
               <option>Trabalho</option>
               <option>Financeiro</option>
              </select>
          </div>

          <!--- text box --->
          <div class="col-md-5">
              <input type="text" class="form-control" placeholder="Adicionar tarefa mensal fixa...">
          </div>

          <!--- botao add --->
          <div class="col-md-2">
            <button class="btn btn-roxo w-100">+ Adicionar</button>
          </div>
    </div>
    </form>
  </div>

        <!-- carde tarefas -->
        <div class="card card-planejamento text-center">
            <p>Nenhuma tarefa semanal definida.</p>
            <small>Adicione tarefas que se repetem todo mes!</small>
          </div>
<script src="funcoes.js"></script>

</body>
</html>