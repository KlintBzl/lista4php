<style>
    body{
        background-color: aliceblue;
    }
</style>

<?php

$url = "https://jsonplaceholder.typicode.com/users";

$resposta = file_get_contents($url);

$usuarios = json_decode($resposta, true);

file_put_contents("usuarios_api.json", json_encode($usuarios, JSON_PRETTY_PRINT));

echo "Dados salvos com sucesso no arquivo usuarios_api.json";

?>

<?php

$arquivo = file_get_contents("usuarios_api.json");

$usuarios = json_decode($arquivo, true);

foreach($usuarios as $u){

    echo "<h3>" . htmlspecialchars($u['name']) . "</h3>";

    echo "Email: " . htmlspecialchars($u['email']) . "<br>";
    echo "Telefone: " . htmlspecialchars($u['phone']) . "<br>";
    echo "Cidade: " . htmlspecialchars($u['address']['city']) . "<br>";

    echo "<hr>";
}

?>