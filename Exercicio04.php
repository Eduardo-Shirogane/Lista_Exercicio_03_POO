<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 04</title>
</head>
<body>
    <?php

      $percentual = 25;
      $valor = 150;
      $desconto;
      $valorFinal;

      $desconto = $valor * ($percentual / 100);
      $valorFinal = $valor - $desconto;

      echo '<h4 text-center mt-5>' . "O valor final do produto será de R$ " . $valorFinal . '</h4>';
      
    ?>
</body>
</html>