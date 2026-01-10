<?php
    session_start();
   
    #criando variavel para validar informacoes
    $enome= "";
    $ecpf= "";
    $eemail= "";
    $enasc= "";
    $etel= "";
    $eloc= "";
    $ecid= "";
    $ebar= "";
    $erua= "";
    $en= "";
    $eqtd= 0;
 
    #se nao clicar em 'PRÓXIMO'
    if (isset($_POST["next"])) {
        $_SESSION["nome"] = $_POST["nome"];
        $_SESSION["cpf"] = $_POST["cpf"];
        $_SESSION["email"] = $_POST["email"];
        $_SESSION["nasc"] = $_POST["nasc"];
        $_SESSION["tel"] = $_POST["tel"];
        $_SESSION["loc"] = $_POST["loc"];
        $_SESSION["bar"] = $_POST["bar"];
        $_SESSION["cid"] = $_POST["cid"];
        $_SESSION["rua"] = $_POST["rua"];
        $_SESSION["n"] = $_POST["n"];
 
        #verifica se campo esta vazio
        if ($_SESSION["nome"]== ""){
            $enome = "<span style='color:red'>Digite seu nome</span>";
            $eqtd++;
        }
        if($_SESSION["cpf"]==""){
            $ecpf = "<span style='color:red'>Informe seu CPF</span>";
            $eqtd++;
        }
        if ($_SESSION["email"]== ""){
            $eemail = "<span style='color:red'>Digite seu e-mail</span>";
            $eqtd++;
        }
        if($_SESSION["nasc"]==""){
            $enasc = "<span style='color:red'>Diga quando nasceu</span>";
            $eqtd++;
        }
        if ($_SESSION["tel"]== ""){
            $etel = "<span style='color:red'>Passe seu telefone ou celular</span>";
            $eqtd++;
        }
        if($_SESSION["loc"]==""){
            $eloc = "<span style='color:red'>Informe sua localização</span>";
            $eqtd++;
        }
        if ($_SESSION["cid"]== ""){
            $ecid = "<span style='color:red'>Informe sua cidade</span>";
            $eqtd++;
        }
        if($_SESSION["bar"]==""){
            $ebar = "<span style='color:red'>Informe seu bairro</span>";
            $eqtd++;
        }
        if ($_SESSION["rua"]== ""){
            $erua = "<span style='color:red'>Informe sua rua</span>";
            $eqtd++;
        }
        if($_SESSION["n"]==""){
            $en = "<span style='color:red'>Digite o número de sua casa ou bloco de seu apartamento</span>";
            $eqtd++;
        }
 
        if ($eqtd==0){
            header("location: et2.php");  #se todos campos estiverem preenchidos, proxima pagina
        }
    }
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLIENTE</title>
    <link rel="stylesheet" href="style-cliente.css">
</head>
<body>
    <form method="POST" action="et1.php">   <!-- volta para a mesma pagina se faltar peencher algum campo-->
       
    <!-- PREENCHER CAMPO - DADOS CLIENTE-->
    <h1>DADOS CLIENTE</h1><br>
        <fieldset style="width: 50%">
            <legend><h2>PREENCHER DADOS PESSOAIS</h2></legend>
            NOME: <input placeholder="Ex: Irineu Pinto" type="text" name="nome" size="50" maxlength="45" value="<?php if (isset($_SESSION["cpf"])) echo $_SESSION["nome"] ?>"> <!--grava o historico-->
            <?php echo $enome ?>  <!--printa o span -->
            <br><br>
 
            CPF: <input placeholder="Ex: 000.000.000-00" type="number" name="cpf" size="20" maxlength="15"
            value="<?php if (isset($_SESSION["cpf"])) echo $_SESSION["cpf"] ?>">
            <?php echo $ecpf ?>
            <br><br>
 
            E-MAIL: <input placeholder="Ex: neda123@gmail.com" type="email" name="email" size="35" maxlength="30"
            value="<?php if (isset($_SESSION["email"])) echo $_SESSION["email"] ?>">
            <?php echo $eemail ?>
            <br><br>
 
            NASCIMENTO: <input type="date" name="nasc" size="15" maxlength="10"
            value="<?php if (isset($_SESSION["nasc"])) echo $_SESSION["nasc"] ?>">
            <?php echo $enasc ?>
            <br><br>
 
            TELEFONE/CELULAR: <input placeholder="Ex: (14) 99999-9999"type="number" name="tel" size="25" maxlength="20"
            value="<?php if (isset($_SESSION["tel"])) echo $_SESSION["tel"] ?>">
            <?php echo $etel ?>
            <br><br>
 
            LOCALIZAÇÃO: <input placeholder="Ex: Brasil"type="text" name="loc" size="25" maxlength="20"
            value="<?php if (isset($_SESSION["loc"])) echo $_SESSION["loc"] ?>">
            <?php echo $eloc ?>
            <br><br>
 
            BAIRRO: <input placeholder="Ex: Alto Paraíso" type="text" name="bar" size="30" maxlength="25"
            value="<?php if (isset($_SESSION["bar"])) echo $_SESSION["bar"] ?>">
            <?php echo $ebar ?>
            <br><br>
 
            CIDADE: <input placeholder="Ex: Bauru" type="text" name="cid" size="50" maxlength="45"
            value="<?php if (isset($_SESSION["cid"])) echo $_SESSION["cid"] ?>">
            <?php echo $ecid ?>
            <br><br>
 
            RUA: <input placeholder="Ex: Ory Pinheiro Brisola" type="text" name="rua" size="40" maxlength="30"
            value="<?php if (isset($_SESSION["rua"])) echo $_SESSION["rua"] ?>">
            <?php echo $erua ?>
            <br><br>
 
            NÚMERO/BLOCO: <input placeholder="Ex: 9-15" type="text" name="n" size="30" maxlength="25"
            value="<?php if (isset($_SESSION["n"])) echo $_SESSION["n"] ?>">
            <?php echo $en ?><br>
        </fieldset>
        <br>
        <div class="botoes">
            <button type="submit" name="next">CONTINUAR</button>
            <button type="button" onclick="window.location.href='index.php'" align="right">VOLTAR</button>
        </div>
    </form>
</body>
</html>