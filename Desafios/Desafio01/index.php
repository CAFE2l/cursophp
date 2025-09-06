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
         <h1 class="centro">Resultado Final</h1>
        <?php 
       $numero = $_GET['numero']; 
        echo "O número escolhido foi <b>$numero</b><br>"; 
       $antecessor = $numero - 1;
        echo "O seu antecessor é <b>$antecessor</b> <br>"; 
       $sucessor = $numero + 1;
        echo "O seu sucessor é <b>$sucessor</b><br>"; 
        ?>

        <a href="index.html"> <button><- Voltar</button></a>
    
    </main>

</body>
</html>