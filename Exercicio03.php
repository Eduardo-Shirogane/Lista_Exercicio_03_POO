<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 03</title>
</head>
<body>
    <?php

      $nota1 = 5;
      $nota2 = 10;
      $nota3 = 3;
      $media;

      $media = ($nota1 + $nota2 + $nota3) / 3;

      echo '<h4 text-center mt-5>' . "A média final do aluno(a) foi de " . $media . "!" . '</h4>';

    ?>
</body>
</html>