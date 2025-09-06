<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php
// Capturando os dados do formulário retroalimentado    
$numero = $_GET['ss'] ?? 0;
?>

<main>
    <h1>Informe um Número</h1>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="get">
        <label for="ss">Número</label>
        <input type="number" name="ss" id="ss" value="<?php echo $numero; ?>">
    
        <input type="submit" value="Calcular Raízes">
    </form>
</main>

<section id="resultado">
    <h2>Resultado Final</h2>
    <?php 
    // Verifica se o número é negativo'
        $raizQuadrada = sqrt($numero);
        echo "<p>Analisando o <strong>número $numero</strong>, temos:</p>";
        echo "<ul>A sua raiz quadrada é <strong>" . number_format($raizQuadrada, 2). "</strong></ul>" ;
        $raizCubica = pow($numero, 1/3);
        echo "<ul>A sua raiz cúbica é <strong>" . number_format($raizCubica, 2) . "</strong></ul>";
    ?>
</section>




</body>
</html>