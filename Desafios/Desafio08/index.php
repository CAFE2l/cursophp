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
$valor1 = $_GET['valor1'] ?? 0;
$peso1 = $_GET['peso1'] ?? 0;
$valor2 = $_GET['valor2'] ?? 0;
$peso2 = $_GET['peso2'] ?? 0;
?>

<main>
    <h1>Informe um Número</h1>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="get">
        <label for="valor1">1) Valor</label>
        <input type="number" name="valor1" id="valor1" value="<?php echo $valor1; ?>">

        <label for="peso1">1) Peso</label>
        <input type="number" name="peso1" id="peso1" value="<?php echo $peso1; ?>">


        <label for="valor2">2) Valor</label>
        <input type="number" name="valor2" id="valor2" value="<?php echo $valor2; ?>">

        <label for="peso2">2) Peso</label>
        <input type="number" name="peso2" id="peso2" value="<?php echo $peso2; ?>">
    
        <input type="submit" value="Calcular Médias">
    </form>
</main>

<section id="resultado">
    <h2>Cálculo das Médias</h2>
    <?php  

    $mediaSimples = ($valor1 + $valor2) / 2;

    $somaPesos = $peso1 + $peso2;
    if ($somaPesos != 0) {
        $mediaPonderada = ($valor1 * $peso1 + $valor2 * $peso2) / $somaPesos;
    } else {
        $mediaPonderada = 0; // evita divisão por zero
    }
    // Verifica se o número foi informado
    echo "<p>Analisando os valores $valor1 e $valor2</p>";
    echo "<ul>A <strong>Média Aritimética Simples</strong> entre os valores é igual a " .  number_format($mediaSimples) ."</ul>";
    echo "<ul>A <strong>Média Aritimética Ponderada</strong> com pesos $peso1 e $peso2 é igual a ". number_format($mediaPonderada, 2) ."</ul>";


    ?>
</section>




</body>
</html>