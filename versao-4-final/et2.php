<?php
    session_start();

    $eca2="";
    $eq2="";
    $eco="";
    $ebrinde="";
    $eqtd2=0;

    if(isset($_POST["next"]))
    {
        $_SESSION["ca1"]=$_POST["ca1"] ?? "";
        $_SESSION["q1"]=$_POST["q1"] ?? "";
        $_SESSION["ca2"]=$_POST["ca2"] ?? "";
        $_SESSION["q2"]=$_POST["q2"] ?? "";
        $_SESSION["co"]=$_POST["co"] ?? "";
        $_SESSION["ca"]=$_POST["ca"] ?? "";
        $_SESSION["brinde"]=$_POST["brinde"] ?? "";

        if($_SESSION["ca2"]==""){
                $eca2 = "<span style='color:blue'>Escolha uma Opção!</span>";
                $eqtd2++;
        }
        if($_SESSION["ca2"]!=6 && $_SESSION["q2"]==0){
                $eq2 = "<span style='color:blue'>Selecione a Quantidade!</span>";
                $eqtd2++;
        }
        if($_SESSION["co"]==""){
                $eco = "<span style='color:blue'>Escolha uma Opção!</span>";
                $eqtd2++;
        }
        if($_SESSION["brinde"]==""){
                $ebrinde = "<span style='color:blue'>Escolha uma Opção!</span>";
                $eqtd2++;
        }

        if($eqtd2==0){
            header ("location:et3.php");
        }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PEDIDO</title>
    <link rel="stylesheet" href="style-pedido.css">
</head>
<body>
    <form method="POST" action="et2.php">
        <h1>DADOS PEDIDO</h1>
        <fieldset style="width:50%">
        <legend><h4>ESCOLHER 1° CAMISETA - R$99,99 CADA</h4></legend>
            <input name="ca1" type="radio" value="1" checked>  Marvel Claro<br>
            <input name="ca1" type="radio" value="2">  Homem Aranha<br>
            <input name="ca1" type="radio" value="3">  Homem de Ferro<br>
            <input name="ca1" type="radio" value="4">  Cavaleiro da Lua<br>
            <input name="ca1" type="radio" value="5">  Capitão America<br>
 
            <br><strong>QUANTIDADE:</strong>            
            <select name="q1">
            <option value="1"> 1 </option>
            <option value="2"> 2 </option>
            <option value="3"> 3 </option>
            </select>
        </fieldset>
<br><br>    
        <fieldset>
            <!-- ESCOLHER OPÇÃO - CAMISETA 2 -->
            <legend><h4>ESCOLHER 2° CAMISETA - R$94,99 CADA</h4></legend>
            <input name="ca2" type="radio" value="1"> Marvel Escuro<br>
            <input name="ca2" type="radio" value="2"> Venom <br>
            <input name="ca2" type="radio" value="3"> Patriota de Ferro <br>
            <input name="ca2" type="radio" value="4"> Justiceiro <br>
            <input name="ca2" type="radio" value="5"> Capitão Sociético <br>
            <input name="ca2" type="radio" value="6"> Nenhum <br>
            <?php echo $eca2 ?>
             
            <br><strong>QUANTIDADE:</strong>            
            <select name="q2">
                <option value="0"> - </option>
                <option value="1"> 1 </option>
                <option value="2"> 2 </option>
                <option value="3"> 3 </option>
            </select>
            <?php echo $eq2 ?>
        </fieldset>
<br><br>
        <fieldset>
            <!-- ESCOLHER OPÇÃO - COLAR -->
            <legend><h4> ESCOLHER COLAR + PINGENTE - R$329,99 CADA</h4></legend>
            <input name="co" type="radio" value="1"> Jóia da Alma <br>
            <input name="co" type="radio" value="2"> Jóia da Espaço <br>
            <input name="co" type="radio" value="3"> Jóia da Mente <br>
            <input name="co" type="radio" value="4"> Jóia do Poder <br>
            <input name="co" type="radio" value="5"> Jóia da Realidade <br>
            <input name="co" type="radio" value="6"> Jóia do Tempo <br>
            <input name="co" type="radio" value="7"> Nenhum <br>
            <?php echo $eco ?>
        </fieldset>  
 <br><br>    
        <fieldset>    
            <!-- ESCOLHER OPÇÃO - DADOS PEDIDO - COPO -->
            <legend><h4> ESCOLHER CANECAS - R$35,99 CADA</h4></legend>
            <select name="ca">
                <option value="0"> ----------------------------------- </option>
                <option value="1"> Jóias do Infinito</option>
                <option value="2"> Doutor Destino</option>
                <option value="3"> Surfista Prateado<option>
                <option value="4"> Motoqueiro Fantasma<option>
                <option value="5"> Magneto </option>
            </select>
        </fieldset>
<br><br>
        <fieldset>
            <legend><h4> ESCOLHER BRINDES</h4></legend>
            <input type="checkbox" name="brinde[]" value="1"> Boné Marvel - R$24,99 <br>
            <input type="checkbox" name="brinde[]" value="2"> Par de Meia Marvel - R$7,99 <br>
            <input type="checkbox" name="brinde[]" value="3"> Garrafa Térmica Marvel - R$69,99 <br>
            <input type="checkbox" name="brinde[]" value="4"> Nenhum <br>
            <?php echo $ebrinde ?>
        </fieldset>
        <br>
        <div class="botoes">
            <button type="submit" name="next">CONTINUAR</button>
            <button type="button" onclick="window.location.href='et1.php'" align="right">VOLTAR</button>
        </div>
    </form>
</body>
</html>