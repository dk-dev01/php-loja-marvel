<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADOS CLIENTE</title>
</head>
<body>
    <form method="POST" action="e2.php">   <!-- ENVIA DADOS PARA receb.php-->
       
    <!-- PREENCHER CAMPO - DADOS CLIENTE-->
    <h1>DADOS CLIENTE</h1><br>
        <fieldset style="width: 50%">
            <legend><h2>PREENCHER DADOS PESSOAIS</h2></legend>
            NOME: <input type="text" name="nome" size="50" maxlenght="45" required><br><br>
            CPF: <input placeholder="Ex: 000.000.000-00" type="number" name="cpf" size="50" maxlenght="45" required><br><br>
            E-MAIL: <input placeholder="Ex: neda123@gmail.com"type="email" name="email" size="50" maxlenght="45" required><br><br>
            TELEFONE: <input placeholder="Ex: (14) 99999-9999"type="nubmer" name="tel" size="25" maxlenght="20" required><br><br>
            CIDADE: <input type="text" name="cid" size="50" maxlenght="45" required><br><br>
            LOGRADOURO: <input type="text" name="log" size="40" maxlenght="30" required><br><br>
            NÚMERO/BLOCO: <input type="text" name="n" size="30" maxlenght="25" required><br>
        </fieldset>
        <br><button type="submit">CONTINUAR</button>
    </form>
</body>
</html>