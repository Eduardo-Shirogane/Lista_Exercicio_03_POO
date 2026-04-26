<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 02</title>
</head>
<body>
    <?php

      $distancia = 2490;
      $combustivel = 10;
      $consumo;

      $consumo = $distancia / $combustivel;

      echo '<h4 text-center mt-5>' . "O consumo médio do veículo foi de " . $consumo . "km/l . '</h4>'";

    ?>
    
</body>
</html>