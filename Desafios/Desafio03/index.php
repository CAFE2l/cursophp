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
         <h1 class="centro">Conversor de Moedas v1.0</h1>
        <?php 
            $Real = $_GET['numero'];
            $dolar = 5.55; // Valor do Dólar
            $convert = $Real / $dolar;
            $formatado = number_format($convert, 2);
            echo "<p>Seus R$$Real equivalem a <strong>US$$formatado</strong></p>";
            echo "<p>Cotação fixa de R$5,55 informada diretamente do código</p>";
        ?>

        <a href="index.html"> <button><- Voltar</button></a>
    
    </main>

</body>
</html>