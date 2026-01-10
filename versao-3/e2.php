<!DOCTYPE html>

<?php
    #dados cliente
    $cpf=$_POST["cpf"];
    $nome=$_POST["nome"];
    $email=$_POST["email"];
    $tel=$_POST["tel"];
    $cid=$_POST["cid"];
    $log=$_POST["log"];
    $n=$_POST["n"];
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADOS PEDIDO</title>
</head>
<body>
    <form method="POST" action="e3.php">
        <!-- recebendo dados e1-->
        <input type="hidden" name="cpf" value="<?php echo $cpf;?>">
        <input type="hidden" name="nome" value="<?php echo $nome;?>">
        <input type="hidden" name="email" value="<?php echo $email;?>">
        <input type="hidden" name="tel" value="<?php echo $tel;?>">
        <input type="hidden" name="cid" value="<?php echo $cid;?>">
        <input type="hidden" name="log" value="<?php echo $log;?>">
        <input type="hidden" name="n" value="<?php echo $n;?>">

        <h1>DADOS PEDIDO</h1>
        <fieldset style="width:50%">
        <legend><h4>ESCOLHER 1° CAMISETA - R$99,99 CADA</h4></legend>
            <input name="ca1" type="radio" value="1">  Marvel Claro<br>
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
            <input name="ca2" type="radio" value="6" checked> Nenhum <br>
             
            <br><strong>QUANTIDADE:</strong>            
            <select name="q2">
                <option value="0"> - </option>
                <option value="1"> 1 </option>
                <option value="2"> 2 </option>
                <option value="3"> 3 </option>
            </select>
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
            <input name="co" type="radio" value="5"> Jóia do Tempo <br>
            <input name="co" type="radio" value="6" checked> Nenhum <br>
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
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <select name="q3">
                <option value="0"> - </option>
                <option value="1"> 1 </option>
                <option value="2"> 2 </option>
                <option value="3"> 3 </option>
            </select>
        </fieldset>
<br><br>
        <fieldset>
            <legend><h4> ESCOLHER BRINDES</h4></legend>
            <input type="checkbox" name="brinde" value="1"> Boné Marvel - R$24,99 <br>
            <input type="checkbox" name="brinde" value="2"> Par de Meia Marvel - R$7,99 <br>
            <input type="checkbox" name="brinde" value="3"> Garrafa Térmica Marvel - R$69,99 <br>
        </fieldset>
        <br><button type="submit">CONTINUAR</button>
    </form>
</body>
</html>