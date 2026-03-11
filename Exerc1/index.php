<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 1</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    
<?php

// lê o arquivo JSON
$json = file_get_contents("produtos.json");

// converte para array
$produtos = json_decode($json, true);

// exibe os produtos
foreach ($produtos as $produto) {

    echo "Nome: " . $produto["nome"] . "<br>";
    echo "Preço: R$ " . $produto["preco"] . "<br>";
    echo "Categoria: " . $produto["categoria"] . "<br>";
    echo "<hr>";

}

?>
</body>
</html>