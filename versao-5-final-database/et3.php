<?php
    session_start();

    $eid2 = "";
    $eid = "";
    $edata = "";
    $eent = "";
    $ef = "";
    $epag = "";
    $eid1 = "";
    $eq = "";
    $ep = "";
    $esubt = "";
    $etot = "";
    $eqtd2=0;

    if (isset($_POST["next"])) {

        $_SESSION["id2"]=$_POST["id2"];
        $_SESSION["id"]=$_POST["id"];
        $_SESSION["data"]=$_POST["data"];
        $_SESSION["ent"]=$_POST["ent"];
        $_SESSION["f"]=$_POST["f"];
        $_SESSION["pag"]=$_POST["pag"];
        $_SESSION["id1"]=$_POST["id1"];
        $_SESSION["q"]=$_POST["q"];
        $_SESSION["p"]=$_POST["p"];
        $_SESSION["subt"]=$_POST["subt"];
        $_SESSION["tot"]=$_POST["tot"];

        if ($_SESSION["id2"] == ""){
            $eid2 = '<span style="color:purple">Informe o ID da compra</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["id"] == ""){
            $eid = '<span style="color:purple">Informe seu ID cliente</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["data"] == ""){
            $edata = '<span style="color:purple">Escolha a data</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["ent"] == ""){
            $eent = '<span style="color:purple">Informe endereço</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["f"] == ""){
            $ef = '<span style="color:purple">Escolha a forma de entrega desejada</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["pag"] == 0){
            $epag = '<span style="color:purple">Escolha uma forma de pagamento</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["id1"] == ""){
            $eid1 = '<span style="color:purple">Informe o ID do produto</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["q"] == ""){
            $eq = '<span style="color:purple">Informe a quantidade</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["p"] == ""){
            $ep = '<span style="color:purple">Informe o preço do produto</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["subt"] == ""){
            $esubt = '<span style="color:purple">Informe o subtotal da compra</span>';
            $eqtd2 ++;
        }
        if ($_SESSION["tot"] == ""){
            $etot = '<span style="color:purple">Informe o total da compra</span>';
            $eqtd2 ++;
        }

        if ($eqtd2 == 0) {
            header("Location:confirmaCompra.php");
        }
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
    <form method="POST" action="et3.php">
        <legend><h2>FINALIZAÇÃO DE PEDIDO</h2></legend>
        <fieldset style="width: 50%">
    <!-- PREENCHER CAMPO - DADOS CLIENTE-->
    <h1>DADOS - COMPRA</h1><br>
        <fieldset style="width: 75%">
            <legend><h2>PREENCHER DADOS COMPRA</h2></legend>
            ID - COMPRA: <input type="number" name="id2" size="5" maxlength="4"
            value="<?php if (isset($_SESSION["id2"])) echo $_SESSION["id2"] ?>">
            <?php echo $eid2 ?>  <!--printa o span -->
            <br><br>

            ID - CLIENTE: <input type="number" name="id" size="5" maxlength="4"
            value="<?php if (isset($_SESSION["id"])) echo $_SESSION["id"] ?>">
            <?php echo $eid ?>
            <br><br>
 
            DATA - COMPRA: <input type="date" name="data"
            value="<?php if (isset($_SESSION["data"])) echo $_SESSION["data"] ?>">
            <?php echo $edata ?>
            <br><br>

            ENDEREÇO - ENTREGA: <input type="text" name="ent" size="50" maxlength="40"
            value="<?php if (isset($_SESSION["ent"])) echo $_SESSION["ent"] ?>">
            <?php echo $eent ?>
            <br><br>

            TIPO DE ENTREGA<br>
            <input type="radio" name="f" value="1" checked> Correios Básico - R$5,00 <br>
            <input type="radio" name="f" value="2"> Correios Rápido - R$10,00 <br>
            <input type="radio" name="f" value="3"> Correios Premium - R$25,00 <br>
            <?php echo $ef ?>
            <br><br>

            FORMA DE PAGAMENTO
            <select name="pag" value="<?php if (isset($_SESSION["pag"])) echo $_SESSION["pag"] ?>">
                <option value="0"> -----------------------------------------------</option>  
                <option value="1"> Pix - 10% desconto </option>
                <option value="2"> Boleto - 5% desconto </option>
                <option value="3"> Cartão de Crédito - À vista </option>
                <option value="4"> Cartão de Crédito - 3x com 5% juros</option>
                <option value="5"> Cartão de Crédito - 6x com 10% juros</option>
            </select>
            <?php echo $epag ?>
            <br><br>

            ID - PRODUTO: <input type="number" name="id1" size="5" maxlength="4"
            value="<?php if (isset($_SESSION["id1"])) echo $_SESSION["id1"] ?>">
            <?php echo $eid1 ?>
            <br><br>
 
            QUANTIDADE: <input type="text" name="q" size="10" maxlength="3"
            value="<?php if (isset($_SESSION["q"])) echo $_SESSION["q"] ?>">
            <?php echo $eq ?>
            <br><br>
 
            PREÇO: <input type="text" name="p" size="30" maxlength="25"
            value="<?php if (isset($_SESSION["p"])) echo $_SESSION["p"] ?>">
            <?php echo $ep ?>
            <br><br>

            SUBTOTAL(PREÇO x QUANTIDADE + FRETE): <input type="text" name="subt" size="10" maxlength="6"
            value="<?php if (isset($_SESSION["subt"])) echo $_SESSION["subt"] ?>">
            <?php echo $esubt ?>
            <br><br>

            TOTAL: <input type="text" name="tot" size="10" maxlength="6"
            value="<?php if (isset($_SESSION["tot"])) echo $_SESSION["tot"] ?>">
            <?php echo $etot ?>
            <br><br>
        </fieldset>
        <br><button type="submit" name="next">CONTINUAR</button><br><br>
        <button><a href="index.php">VOLTAR</a></button>
    </form>
</body>
</html>