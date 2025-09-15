<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Response Atividade 6</title>
</head>
<body>
    <?php 

        $n1 = $_REQUEST["numero"];
        $resultado = $n1 %2;

        if ($resultado == 0) {
            echo "par";
        } else {
            echo "impar";
        }
?>
</body>
</html>