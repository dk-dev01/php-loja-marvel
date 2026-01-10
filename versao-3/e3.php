<?php
    #dados cliente
    $cpf = $_POST["cpf"];
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $cid = $_POST["cid"];
    $log = $_POST["log"];
    $n = $_POST["n"];

    #dados pedido
    $ca1 = $_POST["ca1"];
    $q1 = $_POST["q1"];
    $ca2 = $_POST["ca2"];
    $q2 = $_POST["q2"];
    $co = $_POST["co"];
    $ca = $_POST["ca"];
    $q3 = $_POST["q3"];
    
    // O campo 'brinde' é um checkbox. Se ele não for marcado, a variável $_POST["brinde"] não existe.
    // O operador ?? serve para atribuir um valor padrão (null, neste caso) se a variável não existir.
    $brinde = $_POST["brinde"] ?? null;

    $sub1 = 99.99;
    $sub2 = 94.99;
    $sub3 = 329.99;
    $sub4 = 35.99;
    $sub5 = 0;

    #camiseta 1
    if ($ca1 == 1) {
        $m = "Marvel Claro";
    } elseif ($ca1 == 2) {
        $m = "Homem Aranha";
    } elseif ($ca1 == 3) {
        $m = "Homem de Ferro";
    } elseif ($ca1 == 4) {
        $m = "Cavaleiro da Lua";
    } else {
        $m = "Capitão America";
    }
    $total1 = $sub1 * $q1;

    #camiseta 2
    if ($ca2 == 1) {
        $m1 = "Marvel Escuro";
    } elseif ($ca2 == 2) {
        $m1 = "Venom";
    } elseif ($ca2 == 3) {
        $m1 = "Patriota de Ferro";
    } elseif ($ca2 == 4) {
        $m1 = "Justiceiro";
    } elseif ($ca2 == 5) {
        $m1 = "Capitão Soviético";
    } else {
        $sub2 = 0;
        $m1 = "Nenhum";
    }
    $total2 = $sub2 * $q2;

    #colar+pingente
    if ($co == 1) {
        $m2 = "Jóia da Alma";
    } elseif ($co == 2) {
        $m2 = "Jóia da Espaço";
    } elseif ($co == 3) {
        $m2 = "Jóia da Mente";
    } elseif ($co == 4) {
        $m2 = "Jóia do Poder";
    } elseif ($co == 5) {
        $m2 = "Jóia da Realidade";
    } elseif ($co == 6) {
        $m2 = "Jóia do Tempo";
    } else {
        $sub3 = 0;
        $m2 = "Nenhum";
    }

    #caneca
    if ($ca == 1) {
        $m3 = "Jóias do Infinito";
    } elseif ($ca == 2) {
        $m3 = "Doutor Destino";
    } elseif ($ca == 3) {
        $m3 = "Surfista Prateado";
    } elseif ($ca == 4) {
        $m3 = "Motoqueiro Fantasma";
    } else {
        $m3 = "Magneto";
    }
    $total4 = $sub4 * $q3;

    #brinde
    if ($brinde == 1) {
        $sub5 = 24.99;
        $m4 = "Boné Marvel";
    } elseif ($brinde == 2) {
        $sub5 = 7.99;
        $m4 = "Par de Meia Marvel";
    } elseif ($brinde == 3) {
        $sub5 = 69.99;
        $m4 = "Garrafa Térmica Marvel";
    } else {
        $sub5 = 0;
        $m4 = "Nenhum";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FINALIZAÇÃO</title>
</head>
<body>
    <form method="POST" action="receb.php">
        
        <input type="hidden" name="cpf" value="<?php echo $cpf;?>">
        <input type="hidden" name="nome" value="<?php echo $nome;?>">
        <input type="hidden" name="email" value="<?php echo $email;?>">
        <input type="hidden" name="tel" value="<?php echo $tel;?>">
        <input type="hidden" name="cid" value="<?php echo $cid;?>">
        <input type="hidden" name="log" value="<?php echo $log;?>">
        <input type="hidden" name="n" value="<?php echo $n;?>">

        <input type="hidden" name="ca1" value="<?php echo $ca1;?>">
        <input type="hidden" name="q1"value="<?php echo $q1;?>">
        <input type="hidden" name="ca2"  value="<?php echo $ca2;?>">
        <input type="hidden" name="q2" value="<?php echo $q2;?>">
        <input type="hidden" name="co"value="<?php echo $co;?>">
        <input type="hidden" name="ca"  value="<?php echo $ca;?>">
        <input type="hidden" name="q3" value="<?php echo $q3;?>">
        <input type="hidden" name="brinde" value="<?php echo $brinde;?>">
        <input type="hidden" name="m" value="<?php echo $m;?>">
        <input type="hidden" name="m1" value="<?php echo $m1;?>">
        <input type="hidden" name="m2" value="<?php echo $m2;?>">
        <input type="hidden" name="m3" value="<?php echo $m3;?>">
        <input type="hidden" name="m4" value="<?php echo $m4;?>">

        <input type="hidden" name="sub1" value="<?php echo $sub1;?>">
        <input type="hidden" name="sub2" value="<?php echo $sub2;?>">
        <input type="hidden" name="sub3" value="<?php echo $sub3;?>">
        <input type="hidden" name="sub4" value="<?php echo $sub4;?>">
        <input type="hidden" name="sub5" value="<?php echo $sub5;?>">

        <legend><h2>FINALIZAÇÃO DE PEDIDO</h2></legend>
        <fieldset style="width: 50%">
            <h3>FORMA DE PAGAMENTO</h3>
            <select name="p">  
                <option value="1" selected> Pix - 10% desconto </option>
                <option value="2"> Boleto - 5% desconto </option>
                <option value="3"> Cartão de Crédito - À vista </option>
                <option value="4"> Cartão de Crédito - 3x </option>
                <option value="5"> Cartão de Crédito - 6x com 10% juros</option>
            </select>
            <br><br>
            <h3>ENTREGA</h3>
            <input type="radio" name="en" value="1" checked> Retirada na Loja <br>
            <input type="radio" name="en" value="2"> Entrega no Endereço - Frete: R$5,00
            <br><br>
            <h3>NOTIFICAÕES - OFERTAS/PROMOÇÕES</h3>
            <input type="radio" name="no" value="1"> E-mail <br>
            <input type="radio" name="no" value="2"> WhatsApp <br>
            <input type="radio" name="no" value="3"> SMS <br>
            <input type="radio" name="no" value="4"> Não desejo receber :( 
            <br><br>
            <button type="submit"> CONFIRMAR PAGAMENTO </button>
        </fieldset>
    </form>
</body>
</html>