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
         <h1 class="centro">Analisador de Número Real</h1>
        <?php 
            $numero = $_GET["numero"];
            echo "<p>Analisando o número $numero informado pelo usuário: </p>"
                . "<ul>"
                . "<li>A parte inteira do número é: " . floor($numero) . "</li>"
                . "<li>A parte fracionária do número é: " . number_format(($numero - floor($numero)), 3) . "</li>"
                
                . "</ul>";
        ?>

        <a href="index.html"> <button><- Voltar</button></a>
    
    </main>

</body>
</html>