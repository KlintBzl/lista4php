<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Consulta de CEP</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<h2>Consultar CEP</h2>

<form method="POST">
    Digite o CEP:<br>
    <input type="text" name="cep">
    <br><br>
    <button type="submit">Consultar</button>
</form>

<?php

$arquivo = "consultas.json";

if(isset($_POST['cep'])){

    $cep = trim($_POST['cep']);

    // validar CEP (8 números)
    if(!preg_match('/^[0-9]{8}$/', $cep)){
        echo "CEP inválido. Digite apenas 8 números.<br><br>";
    }else{

        $url = "https://viacep.com.br/ws/$cep/json/";

        $resposta = file_get_contents($url);
        $dados = json_decode($resposta, true);

        if(isset($dados['erro'])){
            echo "CEP não encontrado.<br><br>";
        }else{

            $logradouro = htmlspecialchars($dados['logradouro']);
            $bairro = htmlspecialchars($dados['bairro']);
            $cidade = htmlspecialchars($dados['localidade']);
            $estado = htmlspecialchars($dados['uf']);

            echo "<h3>Resultado</h3>";

            echo "Logradouro: $logradouro <br>";
            echo "Bairro: $bairro <br>";
            echo "Cidade: $cidade <br>";
            echo "Estado: $estado <br><br>";

            // nova consulta
            $novaConsulta = [
                "cep" => $cep,
                "logradouro" => $dados['logradouro'],
                "bairro" => $dados['bairro'],
                "cidade" => $dados['localidade'],
                "estado" => $dados['uf'],
                "data_hora" => date("d/m/Y H:i:s")
            ];

            // ler histórico
            if(file_exists($arquivo)){
                $historico = json_decode(file_get_contents($arquivo), true);
            }else{
                $historico = [];
            }

            // adicionar nova consulta
            $historico[] = $novaConsulta;

            // salvar novamente
            file_put_contents($arquivo, json_encode($historico, JSON_PRETTY_PRINT));
        }
    }
}

?>

<h2>Histórico de Consultas</h2>

<table>
<tr>
<th>CEP</th>
<th>Logradouro</th>
<th>Bairro</th>
<th>Cidade</th>
<th>Estado</th>
<th>Data e Hora</th>
</tr>

<?php

if(file_exists($arquivo)){

    $historico = json_decode(file_get_contents($arquivo), true);

    foreach($historico as $c){

        echo "<tr>";

        echo "<td>".htmlspecialchars($c['cep'])."</td>";
        echo "<td>".htmlspecialchars($c['logradouro'])."</td>";
        echo "<td>".htmlspecialchars($c['bairro'])."</td>";
        echo "<td>".htmlspecialchars($c['cidade'])."</td>";
        echo "<td>".htmlspecialchars($c['estado'])."</td>";
        echo "<td>".htmlspecialchars($c['data_hora'])."</td>";

        echo "</tr>";
    }

}

?>

</table>

</body>
</html>