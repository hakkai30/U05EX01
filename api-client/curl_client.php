<?php
// curl_client.php
require_once 'config.php';

// 1. GET: Llistar posts (mínimo 5 resultados)
function getPosts() {
    $ch = curl_init(API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $resposta = curl_exec($ch);
    curl_close($ch);
    
    $dades = json_decode($resposta, true);
    // Devolvemos solo los 5 primeros como pide el ejercicio
    return array_slice($dades, 0, 5); 
}

// 2. GET per ID: Obtener un post concreto
function getPostById($id) {
    $ch = curl_init(API_URL . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $resposta = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($resposta, true);
}

// 3. POST: Enviar JSON y crear registro
function createPost($data) {
    $ch = curl_init(API_URL);
    $jsonData = json_encode($data); // Convertimos el array PHP a JSON
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($jsonData)
    ]);
    
    $resposta = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($resposta, true);
}

// 4. PUT: Modificar un registro
function updatePost($id, $data) {
    $ch = curl_init(API_URL . '/' . $id);
    $jsonData = json_encode($data);
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT"); // Especificamos método PUT
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    
    $resposta = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($resposta, true);
}

// 5. DELETE: Eliminar un registro
function deletePost($id) {
    $ch = curl_init(API_URL . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE"); // Especificamos método DELETE
    
    $resposta = curl_exec($ch);
    curl_close($ch);
    
    return $resposta;
}
?>