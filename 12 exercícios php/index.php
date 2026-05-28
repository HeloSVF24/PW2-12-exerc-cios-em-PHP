<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Exercícios PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Lista de Exercícios PHP</h1>

<!-- Exercício 1 -->
<form action="processar.php" method="POST">
    <h2>1 - Tabuada</h2>

    <input type="number" name="numeroTabuada" placeholder="Digite um número">

    <input type="hidden" name="exercicio" value="1">

    <button type="submit">Calcular</button>
</form>

<!-- Exercício 2 -->
<form action="processar.php" method="POST">
    <h2>2 - Desconto</h2>

    <input type="number" step="0.01" name="preco" placeholder="Preço">

    <input type="number" step="0.01" name="desconto" placeholder="% desconto">

    <input type="hidden" name="exercicio" value="2">

    <button type="submit">Calcular</button>
</form>

<!-- Exercício 3 -->
<form action="processar.php" method="POST">
    <h2>3 - Média do aluno</h2>

    <input type="number" step="0.1" name="n1" placeholder="Nota 1">
    <input type="number" step="0.1" name="n2" placeholder="Nota 2">
    <input type="number" step="0.1" name="n3" placeholder="Nota 3">
    <input type="number" step="0.1" name="n4" placeholder="Nota 4">

    <input type="hidden" name="exercicio" value="3">

    <button type="submit">Verificar</button>
</form>

<!-- Exercício 4 -->
<form action="processar.php" method="POST">
    <h2>4 - Troca de Valores</h2>

    <input type="number" name="a" placeholder="Valor A">
    <input type="number" name="b" placeholder="Valor B">

    <input type="hidden" name="exercicio" value="4">

    <button type="submit">Trocar</button>
</form>

<!-- Exercício 5 -->
<form action="processar.php" method="POST">
    <h2>5 - Soma dos Quadrados</h2>

    <input type="number" name="q1" placeholder="Número 1">
    <input type="number" name="q2" placeholder="Número 2">
    <input type="number" name="q3" placeholder="Número 3">

    <input type="hidden" name="exercicio" value="5">

    <button type="submit">Calcular</button>
</form>

<!-- Exercício 6 -->
<form action="processar.php" method="POST">
    <h2>6 - Salário Líquido</h2>

    <input type="number" step="0.01" name="salario" placeholder="Salário bruto">

    <input type="hidden" name="exercicio" value="6">

    <button type="submit">Calcular</button>
</form>

<!-- Exercício 7 -->
<form action="processar.php" method="POST">
    <h2>7 - Situação do Aluno</h2>

    <input type="number" step="0.1" name="m1" placeholder="Nota 1">
    <input type="number" step="0.1" name="m2" placeholder="Nota 2">
    <input type="number" step="0.1" name="m3" placeholder="Nota 3">
    <input type="number" step="0.1" name="m4" placeholder="Nota 4">

    <input type="hidden" name="exercicio" value="7">

    <button type="submit">Verificar</button>
</form>

<!-- Exercício 8 -->
<form action="processar.php" method="POST">
    <h2>8 - Maior e Menor</h2>

    <input type="number" name="num1" placeholder="Número 1">
    <input type="number" name="num2" placeholder="Número 2">
    <input type="number" name="num3" placeholder="Número 3">

    <input type="hidden" name="exercicio" value="8">

    <button type="submit">Verificar</button>
</form>

<!-- Exercício 9 -->
<form action="processar.php" method="POST">
    <h2>9 - Soma dos Ímpares</h2>

    <input type="number" name="inicio" placeholder="Início">
    <input type="number" name="fim" placeholder="Fim">

    <input type="hidden" name="exercicio" value="9">

    <button type="submit">Somar</button>
</form>

<!-- Exercício 10 -->
<form action="processar.php" method="POST">
    <h2>10 - Par ou Ímpar</h2>

    <input type="number" name="parimpar" placeholder="Digite um número">

    <input type="hidden" name="exercicio" value="10">

    <button type="submit">Verificar</button>
</form>

<!-- Exercício 11 -->
<form action="processar.php" method="POST">
    <h2>11 - Calculadora</h2>

    <input type="number" step="0.01" name="valor1" placeholder="Valor 1">

    <input type="number" step="0.01" name="valor2" placeholder="Valor 2">

    <input type="text" name="operador" placeholder="+ - * /">

    <input type="hidden" name="exercicio" value="11">

    <button type="submit">Calcular</button>
</form>

<!-- Exercício 12 -->
<form action="processar.php" method="POST">
    <h2>12 - Ímpares Decrescentes</h2>

    <input type="number" name="inicio2" placeholder="Início">

    <input type="number" name="fim2" placeholder="Fim">

    <input type="hidden" name="exercicio" value="12">

    <button type="submit">Mostrar</button>
</form>

</body>
</html>