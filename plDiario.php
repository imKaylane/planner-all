<?php include "conexao.php";?>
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

        <h2>Planejamento Diário</h2>

        <!------ DATA HOJE ------>
        <p id="data"></p>

        <script>
            document.getElementById("data").innerHTML =
                new Date().toLocaleDateString("pt-BR", {
                    weekday: "long",
                    day: "numeric",
                    month: "long",
                    year: "numeric"
                });
        </script>

        <!-- FORM -->
        <form method="POST">
            <div class="row g-2 mt-3">

            <div class="col-md-2">
                <input type="time" name="horaTD" class="form-control">
            </div>

            <div class="col-md-2">
                <select name="categoriaTD" class="form-select">
                 <option selected disabled>categoria</option>
                 <option>Estudos</option>
                 <option>Saude</option>
                 <option>Pessoal</option>
                 <option>Trabalho</option>
                 <option>Financeiro</option>
                </select>
            </div>

            <div class="col-md-6">
                <input type="text" name="descricaoTD" class="form-control" placeholder="Adicionar nova tarefa...">
            </div>

            <div class="col-md-2">
                <button class="btn btn-roxo w-100">
                + Adicionar
                </button>
            </div>

        </div>
        </form>
        </div>
        
        <!-- carde tarefas -->
        <div class="card card-planejamento text-center">
            <p>Nenhuma tarefa semanal definida.</p>
            <small>Adicione tarefas que se repetem todos os dias!</small>
        </div>
      
<script src="funcoes.js"></script>

</body>
</html>
