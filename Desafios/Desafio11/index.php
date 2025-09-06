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
$segundos = $_GET['preço'] ?? 0;

?>

<main>
    <h1>Calculadora de Tempo</h1>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="get">
        <label for="segundos">Qula é o total de segundos?</label>
        <input type="number" name="segundos" id="segundos" value="<?php echo $segundos; ?>">

    
        <input type="submit" value="Calcular">
    </form>
</main>

<section id="resultado">
    <h2>Totalizando tudo</h2>
    <?php  
   
$segundos = $_GET['segundos'] ?? 0;

$semanas = intdiv($segundos, 604800); // 1 semana = 7 dias x 24h x 60min x 60s
$resto = $segundos % 604800;

$dias = intdiv($resto, 86400); // 1 dia = 86400 segundos
$resto %= 86400;

$horas = intdiv($resto, 3600); // 1 hora = 3600 segundos
$resto %= 3600;

$minutos = intdiv($resto, 60); // 1 minuto = 60 segundos
$seg_restantes = $resto % 60;

echo "<p>Analisando o valor que você digitou, $segundos segundos equivalem a:</p>";
echo "<ul>";
echo "<li>$semanas semanas</li>";
echo "<li>$dias dias</li>";
echo "<li>$horas horas</li>";
echo "<li>$minutos minutos</li>";
echo "<li>$seg_restantes segundos</li>";
echo "</ul>";
?>


</section>




</body>
</html>