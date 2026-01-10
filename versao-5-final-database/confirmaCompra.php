<?php
    session_start();

    $id2 = $_SESSION["id2"];
    $id = $_SESSION["id"];
    $data = $_SESSION["data"];
    $ent = $_SESSION["ent"];
    $f = $_SESSION["f"];
    $pag = $_SESSION["pag"];
    $id1 = $_SESSION["id1"];
    $q = $_SESSION["q"];
    $p = $_SESSION["p"];
    $subt = $_SESSION["subt"];
    $tot = $_SESSION["tot"];

    if($f==1){
        $f="Correios Básico";
    }
    else if($f==2){
        $f="Correios Rápido";
    }
    else {
        $f="Correios Premium";
    }

    if($pag==1){
        $pag="Pix";
    }
    else if($pag==2){
        $pag="Boleto";
    }
    else if($pag==3){
        $pag="Cartão de Crédito";
    }
    else if($pag==4){
        $pag="Cartão de Crédito - 3x";
    }
    else {
        $pag="Cartão de Crédito - 6x";
    }

    echo "<strong> DADOS PEDIDO </strong><br><br>";
    echo "ID - COMPRA: $id2 <br>";
    echo "ID - CLIENTE: $id <br>";
    echo "DATA: $data <br>";
    echo "ENDEREÇO DE ENTREGA: $ent <br>";
    echo "FORMA DE ENTREGA: $f <br>";
    echo "FORMA DE PAGAMENTO: $pag <br>";
    echo "ID - PRODUTO: $id1 <br>";
    echo "QUANTIDADE: $1 <br>";
    echo "PREÇO: $p <br>";
    echo "SUBTOTAL: $subt <br>";
    echo "TOTAL: $tot <br>";

    require("database.php");

    $mysqli->query("INSERT INTO dadosCompra values ('$id2', '$id', '$data', '$ent', '$f', '$pag', '$id1', '$q', '$p', '$subt', '$tot')");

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