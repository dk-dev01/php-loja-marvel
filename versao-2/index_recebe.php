<?php
    #dados cliente (B)
    $cpf=$_POST["cpf"];
    $nome=$_POST["nome"];
    $end=$_POST["end"];
    $cep=$_POST["cep"];
    $cid=$_POST["cid"];
    $estado=$_POST["estado"];
    $sexo=$_POST["sexo"];

    $rec = $_POST["rec"];
    $perso=$_POST["perso"];

    #dados produto (A)
    $prod=$_POST["prod"];
    $preco=$_POST["preco"];
    $qtd=$_POST["qtd"];

    #A
    echo "<h1> DADOS DO CLIENTE </h1>";
    echo "CPF: $cpf <br>";
    echo "Cliente: $nome <br>";
    echo "Logradouro: $end <br>";
    echo "CEP: $cep <br>";
    echo "Cidade: $cid <br>";
    echo "Estdo: $estado <br>";
    echo "Sexo: $sexo <br>";
    echo "Desejo receber notificações: $rec <br>";
    echo "Personagem Favorito: $perso <br><br>";

    #B
    echo "<h1> DADOS DO PEDIDO </h1>";
    echo "Produto: $prod <br>";
    echo "Preço: $preco <br>";
    echo "Quantidade: $qtd <br>";

    $vTotal=$preco*$qtd;
    echo "Valor Total: $vTotal <br><br>";

    #C

    $pix=$vTotal*0.9;
    $tParcelado=$vTotal*1.1;
    $pix=$vTotal*0.9;

    echo "<h1> FORMAS DE PAGAMENTO </h1>";
    echo "PIX (10%% de desconto): R$$pix <br>";
    echo "À VISTA (Cartão de Crédito): R$$vTotal <br><br>";
    echo "PARCELADO (3x): R$$tParcelado <br>";

    $vParcela=$tParcelado/3;
    echo "VALOR DA PARCELA: R$$vParcela <br>";
?>