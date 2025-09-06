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
$salário = $_GET['ss'] ?? 0;
?>

<main>
    <h1>Informe seu Salário</h1>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="get">
        <label for="ss">Salário (R$)</label>
        <input type="number" name="ss" id="ss" value="<?php echo $salário; ?>">
        
        <p>Considerando o salário mínimo de <strong>R$1.525,00</strong></p>
        <input type="submit" value="Calcular">
    </form>
</main>

<section id="resultado">
    <h2>Resultado Final</h2>
    <?php 
        $padrão = numfmt_create("pt_BR", NumberFormatter::CURRENCY);
        $salarioMinimo = 1525;

        $quantidade = intdiv($salário, $salarioMinimo); // Parte inteira
        $resto = $salário % $salarioMinimo; // Resto da divisão

        echo "<p>Quem recebe um salário de " . numfmt_format_currency($padrão, $salário, "BRL") . 
             " ganha $quantidade salários mínimos";

        if ($resto > 0) {
            echo " + " . numfmt_format_currency($padrão, $resto, "BRL");
        }

        echo ".</p>";
    ?>
</section>




</body>
</html>