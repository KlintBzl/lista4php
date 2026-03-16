<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Consultar CEP</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<h2>Consulta de CEP</h2>

<form method="POST">
    Digite o CEP:<br>
    <input type="text" name="cep">
    <br><br>
    <button type="submit">Consultar</button>
</form>

<?php

if(isset($_POST['cep'])){

    $cep = trim($_POST['cep']);

    if(empty($cep)){
        echo "Preencha o CEP.";
        exit;
    }

    $url = "https://viacep.com.br/ws/$cep/json/";

    $resposta = file_get_contents($url);

    $dados = json_decode($resposta, true);

    if(isset($dados['erro'])){
        echo "CEP não encontrado.";
    }else{

        echo "<h3>Resultado:</h3>";

        echo "Logradouro: " . htmlspecialchars($dados['logradouro']) . "<br>";
        echo "Bairro: " . htmlspecialchars($dados['bairro']) . "<br>";
        echo "Cidade: " . htmlspecialchars($dados['localidade']) . "<br>";
        echo "Estado: " . htmlspecialchars($dados['uf']) . "<br>";
    }
}

?>

</body>
</html>