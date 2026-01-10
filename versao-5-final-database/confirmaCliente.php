<?php
    session_start();

    $nome = $_SESSION["nome"];
    $cpf = $_SESSION["cpf"];
    $id = $_SESSION["id"];
    $tel = $_SESSION["tel"];
    $email = $_SESSION["email"];
    $end = $_SESSION["end"];
    $bar = $_SESSION["bar"];
    $comp = $_SESSION["comp"];
    $cid = $_SESSION["cid"];
    $est = $_SESSION["est"];
    $cep = $_SESSION["cep"];

    echo "<strong> DADOS CLIENTE </strong><br><br>";
    echo "Nome: $nome <br>";
    echo "CPF: $cpf <br>";
    echo "ID: $id <br>";
    echo "Telefone: $tel <br>";
    echo "E-mail: $email <br>";
    echo "Endereço: $end <br>";
    echo "Bairro: $bar <br>";
    echo "Complemento: $comp <br>";
    echo "Cidade: $cid <br>";
    echo "Estado: $est <br>";
    echo "CEP: $cep <br>";

    require("database.php");

    $mysqli->query("INSERT INTO dadosCliente values ('$cpf', '$nome', '$id', '$tel', '$email', '$end', '$bar', '$comp', '$cid', '$est', '$cep')");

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