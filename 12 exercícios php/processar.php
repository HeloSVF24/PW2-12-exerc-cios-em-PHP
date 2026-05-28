<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="resultado">

<?php

$exercicio = $_POST["exercicio"];

switch($exercicio){

    case 1:

        $numero = $_POST["numeroTabuada"];

        echo "<h1>Tabuada do $numero</h1>";

        for($i=1; $i<=10; $i++){
            echo "<p>$numero x $i = " . ($numero*$i) . "</p>";
        }

    break;

    case 2:

        $preco = $_POST["preco"];
        $desconto = $_POST["desconto"];

        $valorDesconto = $preco * ($desconto/100);

        $final = $preco - $valorDesconto;

        echo "<h1>Desconto</h1>";
        echo "<p class='info'>Valor final: R$ $final</p>";

    break;

    case 3:

        $media = (
            $_POST["n1"] +
            $_POST["n2"] +
            $_POST["n3"] +
            $_POST["n4"]
        ) / 4;

        echo "<h1>Resultado do Aluno</h1>";
        echo "<p>Média: $media</p>";

        if($media >= 5){
            echo "<p class='sucesso'>Aprovado</p>";
        } else {
            echo "<p class='erro'>Reprovado</p>";
        }

    break;

    case 4:

        $a = $_POST["a"];
        $b = $_POST["b"];

        $temp = $a;
        $a = $b;
        $b = $temp;

        echo "<h1>Troca de Valores</h1>";

        echo "<p>Valor de A: $a</p>";
        echo "<p>Valor de B: $b</p>";

    break;

    case 5:

        $q1 = $_POST["q1"];
        $q2 = $_POST["q2"];
        $q3 = $_POST["q3"];

        $soma =
            ($q1*$q1) +
            ($q2*$q2) +
            ($q3*$q3);

        echo "<h1>Soma dos Quadrados</h1>";

        echo "<p class='info'>Resultado: $soma</p>";

    break;

    case 6:

        $salario = $_POST["salario"];

        $gratificacao = $salario * 0.10;

        $imposto = $salario * 0.20;

        $liquido = $salario + $gratificacao - $imposto;

        echo "<h1>Salário Líquido</h1>";

        echo "<p class='info'>Salário final: R$ $liquido</p>";

    break;

    case 7:

        $media = (
            $_POST["m1"] +
            $_POST["m2"] +
            $_POST["m3"] +
            $_POST["m4"]
        ) / 4;

        echo "<h1>Situação do Aluno</h1>";

        echo "<p>Média: $media</p>";

        if($media >= 6){
            echo "<p class='sucesso'>Aprovado</p>";
        }
        else if($media < 3){
            echo "<p class='erro'>Retido</p>";
        }
        else{
            echo "<p class='info'>Exame</p>";
        }

    break;

    case 8:

        $n1 = $_POST["num1"];
        $n2 = $_POST["num2"];
        $n3 = $_POST["num3"];

        $maior = max($n1, $n2, $n3);
        $menor = min($n1, $n2, $n3);

        echo "<h1>Maior e Menor</h1>";

        echo "<p>Maior número: $maior</p>";
        echo "<p>Menor número: $menor</p>";

    break;

    case 9:

        $inicio = $_POST["inicio"];
        $fim = $_POST["fim"];

        $soma = 0;

        for($i=$inicio; $i<=$fim; $i++){

            if($i % 2 != 0){
                $soma += $i;
            }

        }

        echo "<h1>Soma dos Ímpares</h1>";

        echo "<p class='info'>Resultado: $soma</p>";

    break;

    case 10:

        $numero = $_POST["parimpar"];

        echo "<h1>Par ou Ímpar</h1>";

        if($numero % 2 == 0){
            echo "<p class='sucesso'>Número PAR</p>";
        } else {
            echo "<p class='erro'>Número ÍMPAR</p>";
        }

    break;

    case 11:

        $v1 = $_POST["valor1"];
        $v2 = $_POST["valor2"];
        $op = $_POST["operador"];

        echo "<h1>Calculadora</h1>";

        switch($op){

            case "+":
                echo "<p class='info'>Resultado: " . ($v1 + $v2) . "</p>";
            break;

            case "-":
                echo "<p class='info'>Resultado: " . ($v1 - $v2) . "</p>";
            break;

            case "*":
                echo "<p class='info'>Resultado: " . ($v1 * $v2) . "</p>";
            break;

            case "/":

                if($v2 == 0){
                    echo "<p class='erro'>Não existe divisão por zero</p>";
                }
                else{
                    echo "<p class='info'>Resultado: " . ($v1 / $v2) . "</p>";
                }

            break;

            default:
                echo "<p class='erro'>Operador inválido</p>";
        }

    break;

    case 12:

        $inicio = $_POST["inicio2"];
        $fim = $_POST["fim2"];

        echo "<h1>Ímpares Decrescentes</h1>";

        for($i=max($inicio,$fim); $i>=min($inicio,$fim); $i--){

            if($i % 2 != 0){
                echo "<p>$i</p>";
            }

        }

    break;

}

?>

<br><br>

<a href="index.php" class="voltar">
    Voltar
</a>

</div>

</body>
</html>