<?php

// URL da API
$url = "https://jsonplaceholder.typicode.com/users";

// Consumindo a API
$resposta = file_get_contents($url);

// Convertendo JSON em array
$usuarios = json_decode($resposta, true);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Lista de Usuários</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<h2>Usuários da API</h2>

<div class="container">

<?php

foreach($usuarios as $u){

    echo "<div class='caixa'>";

    echo "<div class='nome'>" . htmlspecialchars($u['name']) . "</div><br>";

    echo "Email: " . htmlspecialchars($u['email']) . "<br>";
    echo "Telefone: " . htmlspecialchars($u['phone']) . "<br>";
    echo "Cidade: " . htmlspecialchars($u['address']['city']) . "<br>";

    echo "</div>";
}

?>

</div>

</body>
</html>