<?php
    session_start();

    $id1 = $_SESSION["id1"];
    $nomep = $_SESSION["nomep"];
    $d = $_SESSION["d"];
    $m = $_SESSION["m"];
    $p = $_SESSION["p"];
    $q = $_SESSION["q"];
    $cor = $_SESSION["cor"];
    $ta = $_SESSION["ta"];
    $e = $_SESSION["e"];

    echo "<strong> DADOS CLIENTE </strong><br><br>";
    echo "ID - PRODUTO: $id1 <br>";
    echo "NOME - PRODUTO: $nomep <br>";
    echo "DESCRIÇÃO: $d <br>";
    echo "MARCA/FABRICANTE: $m <br>";
    echo "PREÇO: $p <br>";
    echo "ESTOQUE: $e<br>";
    echo "QUANTIDADE: $q <br>";
    echo "COR: $cor <br>";
    echo "TAMANHO: $ta <br>";

    require("database.php");

    $mysqli->query("INSERT INTO dadosProduto values ('$id1', '$nomep', '$d', '$m', '$p', '$e', '$q', '$cor', '$ta')");

    echo $mysqli->error;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php"> <button> CONCLUÍDO <button> </a>
</body>
</html>