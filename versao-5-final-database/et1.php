<?php
    session_start();
   
    #criando variavel para validar informacoes
    $enome= "";
    $ecpf= "";
    $eid= "";
    $etel= "";
    $eemail="";
    $eend= "";
    $ebar= "";
    $ecomp="";
    $ecid= "";
    $eest= "";
    $ecep= "";
    $eqtd= 0;
 
    #se nao clicar em 'PRÓXIMO'
    if (isset($_POST["next"])) {
        $_SESSION["nome"] = $_POST["nome"];
        $_SESSION["cpf"] = $_POST["cpf"];
        $_SESSION["id"] = $_POST["id"];
        $_SESSION["tel"] = $_POST["tel"];
        $_SESSION["email"] = $_POST["email"];
        $_SESSION["end"] = $_POST["end"];
        $_SESSION["bar"] = $_POST["bar"];
        $_SESSION["cid"] = $_POST["cid"];
        $_SESSION["est"] = $_POST["est"];
        $_SESSION["comp"] = $_POST["comp"];
        $_SESSION["cep"] = $_POST["cep"];
 
        #verifica se campo esta vazio
        if ($_SESSION["nome"]== ""){
            $enome = "<span style='color:red'>Digite seu nome</span>";
            $eqtd++;
        }
        if($_SESSION["cpf"]==""){
            $ecpf = "<span style='color:red'>Informe seu CPF</span>";
            $eqtd++;
        }
        if($_SESSION["id"]==""){
            $eid = "<span style='color:red'>Informe seu ID</span>";
            $eqtd++;
        }
        if ($_SESSION["tel"]== ""){
            $etel = "<span style='color:red'>Passe seu telefone ou celular</span>";
            $eqtd++;
        }
        if ($_SESSION["email"]== ""){
            $eemail = "<span style='color:red'>Digite seu e-mail</span>";
            $eqtd++;
        }
        if($_SESSION["end"]==""){
            $eend = "<span style='color:red'>Informe sua localização</span>";
            $eqtd++;
        }
        if($_SESSION["bar"]==""){
            $ebar = "<span style='color:red'>Informe seu bairro</span>";
            $eqtd++;
        }
        if ($_SESSION["comp"]== ""){
            $ecomp = "<span style='color:red'>Informe um complemento (casa/bloco)</span>";
            $eqtd++;
        }
        if ($_SESSION["cid"]== ""){
            $ecid = "<span style='color:red'>Informe sua cidade</span>";
            $eqtd++;
        }
        if ($_SESSION["est"]== ""){
            $eest = "<span style='color:red'>Informe seu Estado</span>";
            $eqtd++;
        }
        if($_SESSION["cep"]==""){
            $ecep = "<span style='color:red'>Informe CEP válido</span>";
            $eqtd++;
        }
 
        if ($eqtd==0){
            header("location: confirmaCliente.php");  #se todos campos estiverem preenchidos, proxima pagina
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
    <form method="POST" action="et1.php">   <!-- volta para a mesma pagina se faltar peencher algum campo-->
       
    <!-- PREENCHER CAMPO - DADOS CLIENTE-->
    <h1>DADOS CLIENTE</h1><br>
        <fieldset style="width: 50%">
            <legend><h2>PREENCHER DADOS PESSOAIS</h2></legend>
            NOME: <input placeholder="Ex: Irineu Pinto" type="text" name="nome" size="50" maxlength="45"
            value="<?php if (isset($_SESSION["nome"])) echo $_SESSION["nome"] ?>">
            <?php echo $enome ?>  <!--printa o span -->
            <br><br>
 
            CPF: <input placeholder="Ex: 000.000.000-00" type="text" name="cpf" size="20" maxlength="15"
            value="<?php if (isset($_SESSION["cpf"])) echo $_SESSION["cpf"] ?>">
            <?php echo $ecpf ?>
            <br><br>

            ID - CLIENTE: <input type="number" name="id" size="20" maxlength="15"
            value="<?php if (isset($_SESSION["id"])) echo $_SESSION["id"] ?>">
            <?php echo $eid ?>
            <br><br>

            TELEFONE/CELULAR: <input placeholder="Ex: (14) 99999-9999"type="number" name="tel" size="25" maxlength="20"
            value="<?php if (isset($_SESSION["tel"])) echo $_SESSION["tel"] ?>">
            <?php echo $etel ?>
            <br><br>
 
            E-MAIL: <input placeholder="Ex: neda123@gmail.com" type="email" name="email" size="35" maxlength="30"
            value="<?php if (isset($_SESSION["email"])) echo $_SESSION["email"] ?>">
            <?php echo $eemail ?>
            <br><br>
 
            ENDEREÇO: <input type="text" name="end" size="50" maxlength="45"
            value="<?php if (isset($_SESSION["end"])) echo $_SESSION["end"] ?>">
            <?php echo $eend ?>
            <br><br>
 
            BAIRRO: <input placeholder="Ex: Alto Paraíso" type="text" name="bar" size="30" maxlength="25"
            value="<?php if (isset($_SESSION["bar"])) echo $_SESSION["bar"] ?>">
            <?php echo $ebar ?>
            <br><br>

            COMPLEMENTO: <input placeholder="Ex: Casa" type="text" name="comp" size="30" maxlength="25"
            value="<?php if (isset($_SESSION["comp"])) echo $_SESSION["comp"] ?>">
            <?php echo $ecomp ?>
            <br><br>
 
            CIDADE: <input placeholder="Ex: Bauru" type="text" name="cid" size="50" maxlength="45"
            value="<?php if (isset($_SESSION["cid"])) echo $_SESSION["cid"] ?>">
            <?php echo $ecid ?>
            <br><br>
 
            ESTADO: <input placeholder="Ex: SP" type="text" name="est" size="5" maxlength="2"
            value="<?php if (isset($_SESSION["est"])) echo $_SESSION["est"] ?>">
            <?php echo $eest ?>
            <br><br>
 
            CEP: <input placeholder="Ex: 17.055-270" type="text" name="cep" size="30" maxlength="10"
            value="<?php if (isset($_SESSION["cep"])) echo $_SESSION["cep"] ?>">
            <?php echo $ecep ?><br>
        </fieldset>
        <br><button type="submit" name="next">CONTINUAR</button><br><br>
        <button><a href="index.php">VOLTAR</a></button>
    </form>
</body>
</html>