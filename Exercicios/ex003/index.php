<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos primitivos em PHP</title>
</head>
<body>
    <h1>Teste de Tipos Primitivos</h1>
    <?php 
        // $num = 010;
        // echo "O valor da variável é $num";

        // $v = "Guanabara";
        // var_dump($v);

        // $num = (integer) 3e2; // 3 x 10(2) = 300 coerção
        // // echo "O valor é $num";

        // $num = (double)"950";
        // var_dump($num);

        // $casado = false;
        // //var_dump($casado);
        // print "O valor para casado é $casado";
    // $vet = [6,2.5, "maria",false, 8 ,9];
    // var_dump($vet);

    class pessoa {
        private string $nome;
    }
    $p = new pessoa;
    var_dump($p);

    ?>
</body>
</html>