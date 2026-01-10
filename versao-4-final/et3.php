<?php
session_start();

$ep = "";
$ef = "";
$eqtd3=0;

if (isset($_POST["next3"])) {

	if (isset($_POST["p"])) {
		$_SESSION["p"] = $_POST["p"];
	} else {
		$eqtd3 ++;
		$ep = '<span style="color:purple">Selecione uma das opções</span>';
	}

    if (isset($_POST["f"])) {
		$_SESSION["f"] = $_POST["f"];
	} else {
		$eqtd3 ++;
		$ef = '<span style="color:purple">Selecione uma das opções</span>';
	}

	if ($eqtd3 == 0) {
		header("Location:confirma.php");
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAGAMENTO</title>
    <link rel="stylesheet" href="style-pagamento.css">
</head>
<body>
    <form method="POST" action="et3.php">
        <legend><h2>DADOS PAGAMENTO</h2></legend>
        <fieldset style="width: 50%">
            <h3>FORMA DE PAGAMENTO</h3>
            <select name="p">  
                <option value="1" selected> Pix - 10% desconto </option>
                <option value="2"> Boleto - 5% desconto </option>
                <option value="3"> Cartão de Crédito - À vista </option>
                <option value="4"> Cartão de Crédito - 3x com 5% juros</option>
                <option value="5"> Cartão de Crédito - 6x com 10% juros</option>
            </select>
<br><br>
            <h3>ENTREGA</h3>
            <input type="radio" name="f" value="1"> Frete Básico - R$5,00 <br>
            <input type="radio" name="f" value="2"> Frete Rápido - R$10,00 <br>
            <input type="radio" name="f" value="3"> Frete Premium - R$25,00 <br>
            <?php echo $ef ?>
<br><br>
            <button type="submit" name="next3"> CONFIRMAR PAGAMENTO </button><br><br>
            <button type="button" onclick="window.location.href='et2.php'">VOLTAR</button>
        </fieldset>
    </form>
</body>
</html>