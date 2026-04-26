<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 01</title>
</head>
<body>
    <?php
      
     $salarioBase = 1200.00;
     $bonus = 550.00;
     $salarioFinal;

     $salarioFinal = $salarioBase + $bonus;

     echo '<h4 text-center mt-5>' . "O salario final do funcionario é de R$" . $salarioFinal . '</h4>';

    ?>
</body>
</html>