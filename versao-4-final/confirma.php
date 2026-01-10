<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FINALIZAÇÃO</title>
    <link rel="stylesheet" href="style-confirmacao.css">
</head>
<body>
<div class="container">

 <?php
session_start();

#et1 - Dados do cliente
$nome = $_SESSION["nome"];
$cpf = $_SESSION["cpf"];
$email = $_SESSION["email"];
$nasc = $_SESSION["nasc"];
$tel = $_SESSION["tel"];
$loc = $_SESSION["loc"];
$cid = $_SESSION["cid"];
$bar = $_SESSION["bar"];
$rua = $_SESSION["rua"];
$n = $_SESSION["n"];

#et2 - Produtos
$ca1 = $_SESSION["ca1"];
$q1 = $_SESSION["q1"];
$ca2 = $_SESSION["ca2"];
$q2 = $_SESSION["q2"];
$co = $_SESSION["co"];
$ca = $_SESSION["ca"];
$brinde = $_SESSION["brinde"] ?? [];

# Camiseta 1
$sub1 = 99.99;
if ($ca1 == 1) {
    $m = "Marvel Claro";
} elseif ($ca1 == 2) {
    $m = "Homem Aranha";
} elseif ($ca1 == 3) {
    $m = "Homem de Ferro";
} elseif ($ca1 == 4) {
    $m = "Cavaleiro da Lua";
} else if ($ca1==5){
    $m = "Capitão America";
}

# Camiseta 2
$sub2 = 94.99;
if ($ca2 == 1) {
    $m1 = "Marvel Escuro";
} elseif ($ca2 == 2) {
    $m1 = "Venom";
} elseif ($ca2 == 3) {
    $m1 = "Patriota de Ferro";
} elseif ($ca2 == 4) {
    $m1 = "Justiceiro";
} elseif ($ca2 == 5) {
    $m1 = "Capitão Soviético";
} else {
    $sub2 = 0;
    $m1 = "Nenhum";
}

# Colar + pingente
$sub3 = 329.99;
if ($co == 1) {
    $m2 = "Jóia da Alma";
} elseif ($co == 2) {
    $m2 = "Jóia do Espaço";
} elseif ($co == 3) {
    $m2 = "Jóia da Mente";
} elseif ($co == 4) {
    $m2 = "Jóia do Poder";
} elseif ($co == 5) {
    $m2 = "Jóia da Realidade";
} elseif ($co == 6) {
    $m2 = "Jóia do Tempo";
} else {
    $sub3 = 0;
    $m2 = "Nenhum";
}

# Caneca
$sub4 = 35.99;
if ($ca == 0) {
    $m3 = "Nenhum";
    $sub4 = 0;
} elseif ($ca == 1) {
    $m3 = "Jóias do Infinito";
} elseif ($ca == 2) {
    $m3 = "Doutor Destino";
} elseif ($ca == 3) {
    $m3 = "Surfista Prateado";
} elseif ($ca == 4) {
    $m3 = "Motoqueiro Fantasma";
} else {
    $m3 = "Magneto";
}

# Brinde
$sub5 = 0;
$m4 = [];

if (in_array(1, $brinde)) {
    $sub5 += 24.99;
    $m4[] = "Boné Marvel";
}
if (in_array(2, $brinde)) {
    $sub5 += 7.99;
    $m4[] = "Par de Meia Marvel";
}
if (in_array(3, $brinde)) {
    $sub5 += 69.99;
    $m4[] = "Garrafa Térmica Marvel";
}
if (empty($brinde) || in_array(4, $brinde)) {
    $m4[] = "Nenhum";
}

# Calcular totais
$total1 = $sub1 * $q1;
$total2 = $sub2 * $q2;
$total3 = $sub3;
$total4 = $sub4;
$total5 = $sub5;

$subtotal = $total1 + $total2 + $total3 + $total4 + $total5;

# Etapa 3 - Entrega e pagamento
$f = $_SESSION["f"];
$p = $_SESSION["p"];

# Frete
if ($f == 1) {
    $frete = 5.00;
    $tipo_frete = "Normal";
} elseif ($f == 2) {
    $frete = 10.00;
    $tipo_frete = "Rápido";
} else {
    $frete = 25.00;
    $tipo_frete = "Express";
}

$total = $subtotal + $frete;

# Pagamento
if ($p == 1) {
    $vt = $total * 0.9;
    $pagamento = "PIX (10% de desconto)";
} elseif ($p == 2) {
    $vt = $total * 0.95;
    $pagamento = "Débito (5% de desconto)";
} elseif ($p == 3) {
    $vt = $total;
    $pagamento = "Crédito à vista";
} elseif ($p == 4) {
    $vt = $total * 1.05;
    $pagamento = "Crédito 2x (5% de juros)";
} else {
    $vt = $total * 1.1;
    $pagamento = "Crédito 3x ou mais (10% de juros)";
}

# Exibir tudo
echo "<h1><strong>COMPRA FINALIZADA</strong></h1>";
echo "<h2>📋 Dados do Cliente</h2>";
echo "Nome: $nome <br>";
echo "CPF: $cpf <br>";
echo "Email: $email <br>";
echo "Data de Nascimento: $nasc <br>";
echo "Telefone: $tel <br>";
echo "Endereço: Rua $rua, Nº $n, Bairro $bar, Cidade $cid - $loc <br>";

echo "<h2>🛒 Produtos Selecionados</h2>";
echo "Camiseta 1: $m (Qtd: $q1) - R$ " . number_format($total1, 2, ',', '.') . "<br>";
echo "Camiseta 2: $m1 (Qtd: $q2) - R$ " . number_format($total2, 2, ',', '.') . "<br>";
echo "Colar/Pingente: $m2 - R$ " . number_format($total3, 2, ',', '.') . "<br>";
echo "Caneca: $m3 - R$ " . number_format($total4, 2, ',', '.') . "<br>";
echo "Brindes: " . implode(", ", $m4) . " - R$ " . number_format($total5, 2, ',', '.') . "<br>";

echo "<h2>📦 Frete</h2>";
echo "Tipo de entrega: $tipo_frete - R$ " . number_format($frete, 2, ',', '.') . "<br>";

echo "<h2>💳 Forma de Pagamento</h2>";
echo "Método: $pagamento<br>";

echo "<h1>💰 VALOR TOTAL: R$ " . number_format($total, 2, ',', '.') . "</h1>";
echo "<h1>💰 TOTAL A PAGAR: R$ " . number_format($vt, 2, ',', '.') . "</h1>";

echo "<button type='button' onclick=\"window.location.href='index.php'\">VOLTAR AO INÍCIO</button>";
?>

</div>
</body>
</html>