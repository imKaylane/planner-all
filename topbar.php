   <?php
    $paginaAtual = basename($_SERVER['PHP_SELF']);
    ?>

  <div class="topbar">
        
        <h3 class="titulo">Meu Planejamento</h3>
        
        <div>
            
            <button class="btn <?= $paginaAtual == 'plDiario.php' ? 'btn-roxo' : 'btn-light' ?> me-2"
            onclick="irPara('plDiario.php')"> 📅 Diário </button>

            <button class="btn <?= $paginaAtual == 'plSemanal.php' ? 'btn-roxo' : 'btn-ligth' ?> me-2" 
            onclick="irPara('plSemanal.php')"> 📅 Semanal </button>
            
            <button class="btn <?= $paginaAtual == 'plMensal.php' ? 'btn-roxo' : 'btn-ligth' ?> me-2"
            onclick="irPara('plMensal.php')"> 📅 Mensal </button>

            <button class="btn <?= $paginaAtual == 'plAnual.php' ? 'btn-roxo' : 'btn-ligth' ?> me-2"
            onclick="irPara('plAnual.php')"> 📅 Anual </button>
            
        </div>
        
    </div>