<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Buscar País</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<h2>Consulta de País</h2>

<form method="POST">
    Digite o nome do país:<br>
    <input type="text" name="pais">
    <br><br>
    <button type="submit">Buscar</button>
</form>

<?php

if(isset($_POST['pais'])){

    $pais = trim($_POST['pais']);

    if(empty($pais)){
        echo "Digite o nome de um país.";
        exit;
    }

    $url = "https://restcountries.com/v3.1/name/" . urlencode($pais);

    $resposta = @file_get_contents($url);

    if($resposta === false){
        echo "País não encontrado.";
        exit;
    }

    $dados = json_decode($resposta, true);

    if(!isset($dados[0])){
        echo "País não encontrado.";
        exit;
    }

    $paisInfo = $dados[0];

    $nome = htmlspecialchars($paisInfo['name']['official']);
    $capital = htmlspecialchars($paisInfo['capital'][0] ?? "Não informado");
    $regiao = htmlspecialchars($paisInfo['region']);
    $populacao = htmlspecialchars($paisInfo['population']);
    $bandeira = htmlspecialchars($paisInfo['flags']['png']);

    echo "<h3>Resultado</h3>";

    echo "Nome oficial: $nome <br>";
    echo "Capital: $capital <br>";
    echo "Região: $regiao <br>";
    echo "População: $populacao <br><br>";

    echo "<img src='$bandeira' width='200'>";

}

?>

</body>
</html>