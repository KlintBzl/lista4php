<style>
    body{
        background-color: beige;
    }
</style>

<?php

$url = "https://jsonplaceholder.typicode.com/posts";

$resposta = file_get_contents($url);

$posts = json_decode($resposta, true);

$contador = 0;

foreach($posts as $post){

    if($post['userId'] == 1){

        echo "<h3>Post ID: " . htmlspecialchars($post['id']) . "</h3>";
        echo "<b>Título:</b> " . htmlspecialchars($post['title']) . "<br>";
        echo "<b>Conteúdo:</b> " . htmlspecialchars($post['body']) . "<br><hr>";

        $contador++;

        // Limitar a 10 posts
        if($contador == 10){
            break;
        }
    }

}

?>