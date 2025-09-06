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
$nascimento = $_GET['nascimento'] ?? 0;
$ano = $_GET['ano'] ?? 0;
?>

<main>
    <h1>Informe um Número</h1>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="get">
        <label for="nascimento">Em que ano você nasceu?</label>
        <input type="number" name="nascimento" id="nascimento" value="<?php echo $nascimento; ?>">

        <label for="ano">Quer saber sua idade em que ano? (atualmente estamos em <strong><?php echo "<b>".date("Y")."</b>"; ?>)</strong></label>
        <input type="number" name="ano" id="ano" value="<?php echo $ano; ?>">
    
        <input type="submit" value="Qual será minha idade?">
    </form>
</main>

<section id="resultado">
    <h2>Resultado</h2>
    <?php  
    $idade = $ano - $nascimento;

    echo "<p>Quem nasceu em $nascimento vai ter <strong> $idade anos</strong> em $ano</p>"


    ?>
</section>




</body>
</html>