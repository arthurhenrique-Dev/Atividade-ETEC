<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 7</title>
</head>
<body>
    <?php 
    
        $var1 = (int) 10;
        $var2 = (string) "10";

        if (var_dump($var1) == var_dump($var2)) {
            echo "teste de valor semelhante deu certo";
        } else {
            echo "teste de valor semelhante deu errado";
        }
        if (var_dump($var1) === var_dump($var2)) {
            echo "teste de tipagem semelhante deu certo";
        } else {
            echo "teste de tipagem semelhante deu errado";
        }
    ?>
</body>
</html>