<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 05</title>
</head>
<body>
    <?php
      
       $celsius = 37;
       $fahrenheit;

       $fahrenheit = ($celsius * 9/5) + 32;

       echo '<h4 text-center mt-5>' . "A temperatura de " . $celsius . "°C corresponde a " . $fahrenheit . "°F" . '</h4>';

    ?>
</body>
</html>