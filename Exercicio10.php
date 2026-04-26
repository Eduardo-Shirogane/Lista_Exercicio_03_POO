<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 10</title>
</head>
<body>
    <?php

      $valorProduto = 250.00;
      $desconto;
      $percentualDesconto = 30;
      $valorFinal;

      $desconto = $valorProduto * ($percentualDesconto / 100);
      $valorFinal = $valorProduto - $desconto;

      echo '<h4 text-center mt-5>' . "O cliente João comprou um produto de R$" . $valorProduto . ", recebeu " . $desconto . " de desconto e pagar� R$" . $valorFinal . '</h4>';

    ?>
</body>
</html>