<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title class="text-info display-3 text-center mt-3">Exercicio 06</title>
</head>
<body>
    <?php
       $anoAtual = 2026;
       $anoNascimento = 2006;
       $idade1;
       $idade2;

       $idade1 = $anoAtual - $anoNascimento;
       $idade2 = $idade1 - 1;

       echo '<h4 text-center mt-5>' . "A idade da pessoa é entre " . $idade2 . " ou " . $idade1 . '</h4>';
      
    ?>
</body>
</html>