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
         <h1 class="centro">Conversor de Moedas v2.0</h1>
        <?php 
         
            $inicio = date("Y-m-d");
            $fim = date("Y-m-d");
            $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=' . $inicio . '&@dataFinalCotacao=' . $fim . '&$top=1&$skip=0&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';

            $dadosJson = @file_get_contents($url);
            if ($dadosJson === false) {
                echo "<p>Não foi possível acessar o serviço de cotação. Tente novamente mais tarde.</p>";
            } else {
                $dados = json_decode($dadosJson, true);

                if (isset($dados['value'][0]['cotacaoCompra']) && $dados['value'][0]['cotacaoCompra'] > 0) {
                    $cotacao = $dados['value'][0]['cotacaoCompra'];
                    $real = $_REQUEST["dinheiro"] ?? 0;
                    $dolar = $real / $cotacao;
                    $padrao = numfmt_create("pt_BR", NumberFormatter::CURRENCY);
                    echo "Seus " . numfmt_format_currency($padrao, $real, "BRL")  . " equivalem a " . numfmt_format_currency($padrao, $dolar, "USD");
                } else {
                    echo "<p>Não foi possível obter a cotação do dólar. Tente novamente mais tarde.</p>";
                }
            }
        ?>

        <a href="index.html"> <button><- Voltar</button></a>
    
    </main>

</body>
</html>