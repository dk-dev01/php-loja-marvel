<?php
    session_start();
   
    #criando variavel para validar informacoes
    $eid1= "";
    $enomep= "";
    $ed= "";
    $em= "";
    $ep= "";
    $eq="";
    $ecor= "";
    $eta= "";
    $ee="";
    $eqtd1=0;

    #se nao clicar em 'PRÓXIMO'
    if (isset($_POST["next"])) {
        $_SESSION["id1"] = $_POST["id1"];
        $_SESSION["nomep"] = $_POST["nomep"];
        $_SESSION["d"] = $_POST["d"];
        $_SESSION["m"] = $_POST["m"];
        $_SESSION["p"] = $_POST["p"];
        $_SESSION["e"] = $_POST["e"];
        $_SESSION["q"] = $_POST["q"];
        $_SESSION["cor"] = $_POST["cor"];
        $_SESSION["ta"] = $_POST["ta"];
 
        #verifica se campo esta vazio
        if($_SESSION["id1"]==""){
            $eid1 = "<span style='color:red'>Informe o ID do rpoduto correto</span>";
            $eqtd1++;
        }
        if ($_SESSION["nomep"]== ""){
            $enomep= "<span style='color:red'>Informe o nome do produto</span>";
            $eqtd1++;
        }
        if ($_SESSION["d"]== ""){
            $ed = "<span style='color:red'>Descreva o produto</span>";
            $eqtd1++;
        }
        if($_SESSION["m"]==""){
            $em = "<span style='color:red'>Informe a marca ou fabricante</span>";
            $eqtd1++;
        }
        if($_SESSION["p"]==""){
            $ep = "<span style='color:red'>Informe o preço</span>";
            $eqtd1++;
        }
        if ($_SESSION["e"]== ""){
            $eq = "<span style='color:red'>Diga o estoque </span>";
            $eqtd1++;
        }
        if ($_SESSION["q"]== ""){
            $eq = "<span style='color:red'>Diga a quantidade </span>";
            $eqtd1++;
        }
        if ($_SESSION["cor"]== ""){
            $ecor = "<span style='color:red'>Informe sua cor preferida</span>";
            $eqtd1++;
        }
        if ($_SESSION["ta"]== ""){
            $eta = "<span style='color:red'>Informe seu tamanho</span>";
            $eqtd1++;
        }
        
        if ($eqtd1==0){
            header("location: confirmaPedido.php");  #se todos campos estiverem preenchidos, proxima pagina
        }
    }
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADOS CLIENTE</title>
</head>
<body>
    <form method="POST" action="et2.php">   <!-- volta para a mesma pagina se faltar peencher algum campo-->
       
    <!-- PREENCHER CAMPO - DADOS CLIENTE-->
    <h1>DADOS - PRODUTO</h1><br>
        <fieldset style="width: 50%">
            <legend><h2>PREENCHER DADOS PRODUTO</h2></legend>
            ID - PRODUTO: <input type="number" name="id1" size="5" maxlength="4"
            value="<?php if (isset($_SESSION["id1"])) echo $_SESSION["id1"] ?>">
            <?php echo $eid1 ?>  <!--printa o span -->
            <br><br>
 
            NOME - PRODUTO: <input type="text" name="nomep" size="50" maxlength="45"
            value="<?php if (isset($_SESSION["nomep"])) echo $_SESSION["nomep"] ?>">
            <?php echo $enomep ?>
            <br><br>

            DESCRIÇÃO: <input type="text" name="d" size="110" maxlength="100"
            value="<?php if (isset($_SESSION["d"])) echo $_SESSION["d"] ?>">
            <?php echo $ed ?>
            <br><br>

            MARCA/FABRICANTE: <input type="text" name="m" size="25" maxlength="20"
            value="<?php if (isset($_SESSION["m"])) echo $_SESSION["m"] ?>">
            <?php echo $em ?>
            <br><br>
 
            PREÇO: <input type="text" name="p" size="10" maxlength="8"
            value="<?php if (isset($_SESSION["p"])) echo $_SESSION["p"] ?>">
            <?php echo $ep ?>
            <br><br>

            ESTOQUE: <input style='color:red' placeholder="Estoque = 2537" type="number" name="e" size="10" maxlength="5"
            value="2537">
            <br><br>
 
            QUANTIDADE: <input type="text" name="q" size="10" maxlength="3"
            value="<?php if (isset($_SESSION["q"])) echo $_SESSION["q"] ?>">
            <?php echo $eq ?>
            <br><br>
 
            COR: <input placeholder="Ex: Roxo" type="text" name="cor" size="30" maxlength="25"
            value="<?php if (isset($_SESSION["cor"])) echo $_SESSION["cor"] ?>">
            <?php echo $ecor ?>
            <br><br>

            TAMANHO: <input placeholder="Ex: GG" type="text" name="ta" size="10" maxlength="2"
            value="<?php if (isset($_SESSION["ta"])) echo $_SESSION["ta"] ?>">
            <?php echo $eta ?>
            <br><br>
        </fieldset>
        <br><button type="submit" name="next">CONTINUAR</button><br><br>
        <button><a href="index.php">VOLTAR</a></button>
    </form>
</body>
</html>