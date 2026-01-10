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
    $brinde = $_POST["brinde"];

    $m = $_POST["m"];
    $m1 = $_POST["m1"];
    $m2 = $_POST["m2"];
    $m3 = $_POST["m3"];
    $m4 = $_POST["m4"];

    // Estes valores já vêm do formulário anterior, então não precisam ser redefinidos aqui.
    $sub1 = $_POST["sub1"];
    $sub2 = $_POST["sub2"];
    $sub3 = $_POST["sub3"];
    $sub4 = $_POST["sub4"];
    $sub5 = $_POST["sub5"];

    $p = $_POST["p"];
    $en = $_POST["en"];
    $no = $_POST["no"];

    echo "<h2> DADOS CLIENTE </h2>";
    echo "<strong> NOME: </strong>$nome <br>";
    echo "<strong> CPF: </strong> $cpf <br>";
    echo "<strong> E-MAIL: </strong> $email <br>";
    echo "<strong> TELEFONE: </strong> $tel <br><br>";

    echo "<h2> ENDEREÇO </h2>";
    echo "<strong> CIDADE: </strong>  $cid <br>";
    echo "<strong> LOGRADOURO: </strong> $log <br>";
    echo "<strong> NÚMERO/BLOCO: </strong> $n <br><br>";

    // Se a quantidade for 0, não exibe o produto.
    if ($q1 > 0) {
        echo "<h2> 1º CAMISETA ESCOLHIDA </h2>";
        echo "<strong> Modelo: </strong>  $m <br>";
        echo "<strong> Valor: </strong>  R$$sub1 <br>";
        echo "<strong> Quantidade: </strong>  $q1 <br><br>";
    }

    if ($q2 > 0) {
        echo "<h2> 2º CAMISETA ESCOLHIDA </h2>";
        echo "<strong> Modelo: </strong>  $m1 <br>";
        echo "<strong> Valor: </strong>  R$$sub2 <br>";
        echo "<strong> Quantidade: </strong>  $q2 <br><br>";
    }
    
    // Se o colar foi escolhido, exibe.
    if ($co != 6) {
        echo "<h2> COLAR+PINGENTE ESCOLHIDO </h2>";
        echo "<strong> Modelo: </strong>  $m2 <br>";
        echo "<strong> Valor: </strong>  R$$sub3 <br><br>";
    }

    if ($q3 > 0) {
        echo "<h2> CANECA ESCOLHIDA </h2>";
        echo "<strong> Modelo: </strong>  $m3 <br>";
        echo "<strong> Valor: </strong>  R$$sub4 <br>";
        echo "<strong> Quantidade: </strong>  $q3 <br>";
    }
    
    // Se um brinde foi selecionado, exibe.
    if ($m4 != "Nenhum") {
        echo "<h2> BRINDE ESCOLHIDO </h2>";
        echo "<strong> Modelo: </strong>  $m4 <br>";
        echo "<strong> Valor: </strong>  R$$sub5 <br>";
    }
    
    #calcular totais
    $total1 = $sub1 * $q1;
    $total2 = $sub2 * $q2;
    $total3 = $sub3; // Não tem quantidade, é uma unidade
    $total4 = $sub4 * $q3;
    $total5 = $sub5; // Não tem quantidade

    $subtotal_produtos = $total1 + $total2 + $total3 + $total4 + $total5;

    #entrega
    if ($en == 1) {
        $frete = 0;
    } else {
        $frete = 5.00;
    }
    
    $total = $subtotal_produtos + $frete;

    #pagamento
    if ($p == 1) {
        $vt = $total * 0.9;
    } elseif ($p == 2) {
        $vt = $total * 0.95;
    } elseif ($p == 3) {
        $vt = $total;
    } elseif ($p == 4) {
        $vt = $total;
    } else {
        $vt = $total * 1.1;
    }

    echo "<h1>TOTAL A PAGAR: </h1> R$".number_format($vt, 2, ',', '.');
?>