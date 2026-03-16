<?php

if (isset($_POST["cadastrar"])) {

    $nome = trim($_POST["nome"]);
    $idade = trim($_POST["idade"]);
    $curso = trim($_POST["curso"]);

    if (empty($nome) || empty($idade) || empty($curso)) {

        echo htmlspecialchars("Preencha todos os campos.");

    } else {

        $arquivo = "alunos.json";

        if (file_exists($arquivo)) {
            $conteudo = file_get_contents($arquivo);
            $alunos = json_decode($conteudo, true);

            if (!is_array($alunos)) {
                $alunos = [];
            }
        } else {
            $alunos = [];
        }

        $novoAluno = [
            "nome" => $nome,
            "idade" => $idade,
            "curso" => $curso
        ];

        $alunos[] = $novoAluno;

        $json = json_encode($alunos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        file_put_contents($arquivo, $json);

        echo htmlspecialchars("Aluno cadastrado com sucesso!");
    }

}



$arquivo = "alunos.json";

if (file_exists($arquivo)) {
    $conteudo = file_get_contents($arquivo);
    $alunos = json_decode($conteudo, true);
} else {
    $alunos = [];
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Lista de Alunos</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<h2>Alunos Cadastrados</h2>

<form method="POST">

Nome do aluno:<br>
<input type="text" name="nome"><br><br>

Idade:<br>
<input type="number" name="idade"><br><br>

Curso:<br>
<input type="text" name="curso"><br><br>

<button type="submit" name="cadastrar">Cadastrar</button>

</form>

<table border="1">

<tr>
<th>Nome</th>
<th>Idade</th>
<th>Curso</th>
</tr>

<?php

foreach ($alunos as $aluno) {

    echo "<tr>";
    echo "<td>" . htmlspecialchars($aluno["nome"]) . "</td>";
    echo "<td>" . htmlspecialchars($aluno["idade"]) . "</td>";
    echo "<td>" . htmlspecialchars($aluno["curso"]) . "</td>";
    echo "</tr>";

}

?>

</table>

</body>
</html>