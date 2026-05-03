<?php
// index.php
require_once 'curl_client.php';

header('Content-Type: text/plain');

echo "=== 1. PRUEBA GET (5 POSTS) ===\n";
print_r(getPosts());


echo "\n\n=== 2. PRUEBA GET POR ID (POST ID 1) ===\n";
print_r(getPostById(1));


echo "\n\n=== 3. PRUEBA POST (CREAR REGISTRO) ===\n";
$newData = [
    "title" => "Nou post de prova",
    "body" => "Aquest es el contingut del post",
    "userId" => 1
];
print_r(createPost($newData));


echo "\n\n=== 4. PRUEBA PUT (MODIFICAR REGISTRO 1) ===\n";
$updateData = [
    "title" => "Post actualitzat",
    "body" => "Nou contingut modificat",
    "userId" => 1
];
print_r(updatePost(1, $updateData));


echo "\n\n=== 5. PRUEBA DELETE (ELIMINAR REGISTRO 1) ===\n";
$deleteResult = deletePost(1);
echo "Resultat Delete (si està buit, s'ha eliminat correctament): " . $deleteResult . "\n";
?>