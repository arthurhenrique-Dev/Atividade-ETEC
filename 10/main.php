<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Response Atividade 10</title>
</head>
<body>
    <h1>
        <?php 

        $n1 = $_REQUEST["nota1"];
        $n2 = $_REQUEST["nota2"];
        $n3 = $_REQUEST["nota3"];

        $notaTotal = $n1 + $n2 + $n3;

        $media = $notaTotal / 3;

        echo"A media é $media"
        ?>
    </h1>
</body>
</html>