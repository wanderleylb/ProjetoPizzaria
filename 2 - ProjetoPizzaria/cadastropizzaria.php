<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="author" content="Wanderley Lopes Batista">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CARDÁPIO - PIZZARIA</title>
</head>
<body>

<?php
// ===============================
// EVITA WARNING(aviso) AO INICIALIZAR
// caso não receba alguma informação
// ===============================
$precopagar = 0;
$pedidos = "NENHUM PEDIDO REGISTRADO";

// ===============================
// RECEBE DADOS DO FORMULÁRIO
// ===============================
$pizza = $_POST['tipo_pizza'] ?? '';
$tamanho = $_POST['tamanho_pizza'] ?? '';
$refrigerante = $_POST['tipo_refrigerante'] ?? '';

// ===============================
// CABEÇALHO
// ===============================
echo "########## PIZZARIA DA ALESSANDRA ##############<br>";
echo "***PREZADO(A) CLIENTE, CONFIRA O SEU PEDIDO:***<br>";
echo "___________________________________________________<br><br>";

echo "PIZZA: $pizza <br><br>";
echo "TAMANHO DA PIZZA: $tamanho <br><br>";
echo "REFRIGERANTE: $refrigerante <br><br>";
echo "___________________________________________________<br>";

// ===============================
// ESTRUTURA DE DECISÃO - 27 COMBINAÇÕES (possibilidades)
// ===============================
// Verifica se o pedido corresponde a pizza Calabresa, tamanho pequena e refrigerante Coca-Cola
if (($pizza == "calabresa") && ($tamanho == "pequena") && ($refrigerante == "coca-cola")) {

    // Calcula o preço total somando o valor da pizza pequena (10) com o valor da Coca-Cola (7)
    $precopagar = 10 + 7;
    // Define a descrição do pedido para exibição, usando letras maiúsculas
    $pedidos = "CALABRESA, PEQUENA, COCA-COLA";
} elseif (($pizza == "calabresa") && ($tamanho == "pequena") && ($refrigerante == "guarana")){
    $precopagar = 10 + 6;
    $pedidos = "CALABRESA, PEQUENA, GUARANÁ";
} elseif (($pizza == "calabresa") && ($tamanho == "pequena") && ($refrigerante == "mate-couro")){
    $precopagar = 10 + 5;
    $pedidos = "CALABRESA, PEQUENA, MATE-COURO";
} elseif (($pizza == "calabresa") && ($tamanho == "media") && ($refrigerante == "coca-cola")){
    $precopagar = 15 + 7;
    $pedidos = "CALABRESA, MÉDIA, COCA-COLA";
} elseif (($pizza == "calabresa") && ($tamanho == "media") && ($refrigerante == "guarana")){
    $precopagar = 15 + 6;
    $pedidos = "CALABRESA, MÉDIA, GUARANÁ";
} elseif (($pizza == "calabresa") && ($tamanho == "media") && ($refrigerante == "mate-couro")){
    $precopagar = 15 + 5;
    $pedidos = "CALABRESA, MÉDIA, MATE-COURO";
} elseif (($pizza == "calabresa") && ($tamanho == "grande") && ($refrigerante == "coca-cola")){
    $precopagar = 20 + 7;
    $pedidos = "CALABRESA, GRANDE, COCA-COLA";
} elseif (($pizza == "calabresa") && ($tamanho == "grande") && ($refrigerante == "guarana")){
    $precopagar = 20 + 6;
    $pedidos = "CALABRESA, GRANDE, GUARANÁ";
} elseif (($pizza == "calabresa") && ($tamanho == "grande") && ($refrigerante == "mate-couro")){
    $precopagar = 20 + 5;
    $pedidos = "CALABRESA, GRANDE, MATE-COURO";
} elseif (($pizza == "moda") && ($tamanho == "pequena") && ($refrigerante == "coca-cola")){
    $precopagar = 10 + 7;
    $pedidos = "MODA, PEQUENA, COCA-COLA";
} elseif (($pizza == "moda") && ($tamanho == "pequena") && ($refrigerante == "guarana")){
    $precopagar = 10 + 6;
    $pedidos = "MODA, PEQUENA, GUARANÁ";
} elseif (($pizza == "moda") && ($tamanho == "pequena") && ($refrigerante == "mate-couro")){
    $precopagar = 10 + 5;
    $pedidos = "MODA, PEQUENA, MATE-COURO";
} elseif (($pizza == "moda") && ($tamanho == "media") && ($refrigerante == "coca-cola")){
    $precopagar = 15 + 7;
    $pedidos = "MODA, MÉDIA, COCA-COLA";
} elseif (($pizza == "moda") && ($tamanho == "media") && ($refrigerante == "guarana")){
    $precopagar = 15 + 6;
    $pedidos = "MODA, MÉDIA, GUARANÁ";
} elseif (($pizza == "moda") && ($tamanho == "media") && ($refrigerante == "mate-couro")){
    $precopagar = 15 + 5;
    $pedidos = "MODA, MÉDIA, MATE-COURO";
} elseif (($pizza == "moda") && ($tamanho == "grande") && ($refrigerante == "coca-cola")){
    $precopagar = 20 + 7;
    $pedidos = "MODA, GRANDE, COCA-COLA";
} elseif (($pizza == "moda") && ($tamanho == "grande") && ($refrigerante == "guarana")){
    $precopagar = 20 + 6;
    $pedidos = "MODA, GRANDE, GUARANÁ";
} elseif (($pizza == "moda") && ($tamanho == "grande") && ($refrigerante == "mate-couro")){
    $precopagar = 20 + 5;
    $pedidos = "MODA, GRANDE, MATE-COURO";
} elseif (($pizza == "catupiry") && ($tamanho == "pequena") && ($refrigerante == "coca-cola")){
    $precopagar = 10 + 7;
    $pedidos = "CATUPIRY, PEQUENA, COCA-COLA";
} elseif (($pizza == "catupiry") && ($tamanho == "pequena") && ($refrigerante == "guarana")){
    $precopagar = 10 + 6;
    $pedidos = "CATUPIRY, PEQUENA, GUARANÁ";
} elseif (($pizza == "catupiry") && ($tamanho == "pequena") && ($refrigerante == "mate-couro")){
    $precopagar = 10 + 5;
    $pedidos = "CATUPIRY, PEQUENA, MATE-COURO";
} elseif (($pizza == "catupiry") && ($tamanho == "media") && ($refrigerante == "coca-cola")){
    $precopagar = 15 + 7;
    $pedidos = "CATUPIRY, MÉDIA, COCA-COLA";
} elseif (($pizza == "catupiry") && ($tamanho == "media") && ($refrigerante == "guarana")){
    $precopagar = 15 + 6;
    $pedidos = "CATUPIRY, MÉDIA, GUARANÁ";
} elseif (($pizza == "catupiry") && ($tamanho == "media") && ($refrigerante == "mate-couro")){
    $precopagar = 15 + 5;
    $pedidos = "CATUPIRY, MÉDIA, MATE-COURO";
} elseif (($pizza == "catupiry") && ($tamanho == "grande") && ($refrigerante == "coca-cola")){
    $precopagar = 20 + 7;
    $pedidos = "CATUPIRY, GRANDE, COCA-COLA";
} elseif (($pizza == "catupiry") && ($tamanho == "grande") && ($refrigerante == "guarana")){
    $precopagar = 20 + 6;
    $pedidos = "CATUPIRY, GRANDE, GUARANÁ";
} elseif (($pizza == "catupiry") && ($tamanho == "grande") && ($refrigerante == "mate-couro")){
    $precopagar = 20 + 5;
    $pedidos = "CATUPIRY, GRANDE, MATE-COURO";
}

// ===============================
// SAÍDA FINAL
// ===============================
echo "<br>";
echo "NOTA DE COMPRA - CONSUMO:<br>";
echo "___________________________________________________<br><br>";

// Exibe o valor total a pagar formatado com 2 casas decimais, vírgula como separador decimal 
// e ponto como separador de milhar
// Utilização de concatenações.
echo "TOTAL A PAGAR: R$ " . number_format($precopagar, 2, ',', '.') . "<br><br>"; 

// Exibe os itens do pedido usando interpolação de variável dentro das chaves.
echo "OS PEDIDOS FORAM: {$pedidos} <br><br>";

echo "___________________________________________________<br><br>";
echo "######### BOM APETITE  E  VOLTE SEMPRE ############";
?>

</body>
</html>
