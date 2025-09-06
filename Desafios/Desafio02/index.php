<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
  <main>
  
        <h1 class="centro">Trabalhando com Números aleatórios</h1>
        <p>Gerando um número aletório entre 0 e 100</p>
    <?php 
     $randomNumber = rand(0, 100);
     echo "<p>O número gerado foi: $randomNumber</p>";
    
    ?>
    <form action="index.php" method="get">
        <button>🔄️Gerar Outro</button> 
        </form>
    
  </main>
</body>
</html>