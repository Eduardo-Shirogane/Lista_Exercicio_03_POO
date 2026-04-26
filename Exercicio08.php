<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 08</title>
</head>
<body>
    <?php
 
       $valorCompra = 120.10;
       $valorPago = 150.25;
       $troco;

       $troco = $valorPago - $valorCompra;

       echo '<h4 text-center mt-5>' . "O troco a ser devolvido é R$" . $troco . '</h4>';
    
    ?>
</body>
</html>