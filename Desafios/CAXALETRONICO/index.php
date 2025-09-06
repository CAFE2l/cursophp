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
$SACO = $_GET['SACO'] ?? 0;

?>

<main>
    <h1>CAXALETRÔNICO</h1> 
    <img id="caxa"src="img/CAXA.png" width="100px" height="100px" margin="0 auto" alt="Caxa Eletrônica">
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="get">
        <label for="SACO">Qual valor você deseja sacar? (R$)*</label>
        <input type="number" name="SACO" id="SACO" value="<?php echo $SACO; ?>">

    
        <input type="submit" value="SACQUE">
    </form>
</main>

<section id="resultado">
    <h2>Saque de R$<?php echo $SACO?> realizado</h2>
    <?php  
    echo "O caixa eletrônico vai te entregaras seguintes notas: <br>" ;

    // Definindo as variáveis para as notas
    $CEM = 0;   
    $CINQUENTA = 0;
    $VINTE = 0;
    $DEZ = 0;
    $CINCO = 0;
    $DOIS = 0;
    $UM = 0;
    // Verificando o valor do saque e calculando as notas
    if ($SACO >= 100) {
        $CEM = floor($SACO / 100);
        $SACO -= $CEM * 100;
    }
    if ($SACO >= 50) {
        $CINQUENTA = floor($SACO / 50);
        $SACO -= $CINQUENTA * 50;
    }   
    if ($SACO >= 20) {
        $VINTE = floor($SACO / 20);
        $SACO -= $VINTE * 20;
    }
    if ($SACO >= 10) {
        $DEZ = floor($SACO / 10);
        $SACO -= $DEZ * 10;
    }
    if ($SACO >= 5) {
        $CINCO = floor($SACO / 5);
        $SACO -= $CINCO * 5;
    }
    if ($SACO >= 2) {
        $DOIS = floor($SACO / 2);
        $SACO -= $DOIS * 2;
    }
    if ($SACO >= 1) {
        $UM = floor($SACO / 1);
        $SACO -= $UM * 1;
    }
    // Exibindo as notas


    echo"<ul>";
        echo '<li><img src="img/100-reais.jpg">x' .$CEM .'</li>';
        echo '<li><img src="img/50-reais.jpg">x' .$CINQUENTA .'</li>';
        echo '<li><img src="img/20-reais.jpg">x' .$VINTE .'</li>';
        echo '<li><img src="img/10-reais.jpg">x' .$DEZ .'</li>';
        echo '<li><img src="img/5-reais.jpg">x' .$CINCO .'</li>';
        echo '<li><img src="img/2-reais.jpg">x' .$DOIS .'</li>';
        echo '<li><img src="img/1-real.jpg">x' .$UM .'</li>';
    echo"</ul>";


   ?>

</section>




</body>
</html>