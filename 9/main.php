<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Response Atividade 9</title>
</head>
<body>
    <h1>
        <?php 
        
        $celsius = (float)  $_REQUEST["temperaturaEmCelsius"];
        $fahrenheit = (($celsius * 9/5) + 32);

        echo "fahrenheit: $fahrenheit"
        
        ?>
    </h1>
</body>
</html>