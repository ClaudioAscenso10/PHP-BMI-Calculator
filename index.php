<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 1</title>
    <style>
        .calculator {
            border: 1px solid black;
            border-radius: 0.375rem;
            width: 300px;
            height: 450px;
            font-family: Arial, sans-serif;
            margin: 0 auto;
            padding: 10px;
        }   
        
        .texto {
            display: block;
            text-align: center;
            font-size: 20px;
        }

        .resultado {
            text-align: center;
            
        }

        .center {
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .output {
            border: 1px solid black;
            border-radius: 0.375rem;
            height: 80px;
            margin-bottom: 10px;
            margin-top: 10px;
            align-items: center;
            padding-right: 10px;
        }
    </style>
</head>
<body>
    <h1 class="texto">Indice de Massa Corporal</h1>
    <form class="calculator" method="POST">
        <label class="texto">Nome:</label>
        <br>
        <input name="nome" class="center" type="text" autocomplete="off">
        <br><br>
        <label class="texto">Peso em quilos:</label>
        <br>
        <input name="peso" class="center" type="number" autocomplete="off">
        <br><br>
        <label class="texto">Altura em metros:</label>
        <br>
        <input name="altura" class="center" type="number" autocomplete="off" step="0.01">
        <br><br>
        <input name="btn" type="submit" class="center" value="Calcular">
        <br><br>
<?php 
    if (isset($_POST['btn'])) {
        $nome = $_POST['nome'];
        $peso = $_POST['peso'];
        $altura = $_POST['altura'];   
        $resultado = $peso / ($altura * $altura);
        $resultado = number_format($resultado,0);
        echo "<center>$nome</center>" . "<center> O seu IMC é de $resultado </center>";
    if ($resultado<=18.5) {
        echo "<center>Está abaixo do peso!</center>";
    } elseif ($resultado>=18.6 && $resultado<=24.9) {
        echo "<center>Está saudável!</center>";
    } elseif ($resultado>=25 && $resultado<=29.9) {
        echo "<center>Tem excesso de peso!</center>";
    } elseif ($resultado>30) {
        echo "<center>CUIDADO, Obesidade!</center>";
    }
    }
?>
    </form>
    
</body>
</html>