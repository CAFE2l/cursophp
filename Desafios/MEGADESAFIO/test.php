<pre>
<?php 

    $início = date("m-d-Y");
    $fim = date("m-d-Y");
    $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=\''.$início.'\'&@dataFinalCotacao=\''.$fim.'\'&$top=1&$skip=0&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';

    $dados = json_decode(file_get_contents($url), true);

    $cotação = $dados['value'][0]['cotacaoCompra'];
    echo "Cotação do Dólar: R$ " . $cotação . "<br>";
    $dataHora = $dados['value'][0]['dataHoraCotacao'];

?>
</pre>