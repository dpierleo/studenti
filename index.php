<?php

header("Content-Type: application/json");

require "config/dbconn.php";
require "model/Studente.php";

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER["REQUEST_METHOD"];
$uri = explode("/", trim($_SERVER["REQUEST_URI"], "/"));

/*
 esempio:
 /api/studenti/17

 [0] => api
 [1] => studenti
 [2] => 17
*/

$resource = $uri[0] ?? null;
$id = $uri[1] ?? null;

if ($resource !== "studenti") {
    http_response_code(404);
    echo json_encode(["errore" => "Risorsa inesistente"]);
    exit;
}

$studente = new Studente($db);

/* ======================
        GET
====================== */

if ($method === "GET") {

    // GET /studenti
    if (!$id) {
        $stmt = $studente->readAll();
        http_response_code(200);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }
    
    // GET /studenti/count
    if ($id === "count") {
        $data = $studente->count();
        http_response_code(200);
        echo json_encode($data);
        exit;
    }

    // GET /studenti/17
    $studente->id = $id;
    $data = $studente->readOne();

    if ($data) {
        http_response_code(200);
        echo json_encode($data);
    } else {
        http_response_code(404);
        echo json_encode(["errore" => "Studente non trovato"]);
    }
}

/* ======================
        POST
====================== */

elseif ($method === "POST") {

    // POST /studenti
    $input = json_decode(file_get_contents("php://input"));

    if (!$input->nome || !$input->email) {
        http_response_code(400);
        echo json_encode(["errore" => "Dati mancanti"]);
        exit;
    }

    $studente->nome = $input->nome;
    $studente->email = $input->email;

    if ($studente->create()) {
        http_response_code(201);
        echo json_encode(["messaggio" => "Studente creato"]);
    }
}

/* ======================
        PUT
====================== */

elseif ($method === "PUT" && $id) {

    $input = json_decode(file_get_contents("php://input"));

    $studente->id = $id;
    $studente->nome = $input->nome;
    $studente->email = $input->email;

    if ($studente->update()) {
        http_response_code(200);
        echo json_encode(["messaggio" => "Studente aggiornato"]);
    }
}

/* ======================
        DELETE
====================== */

elseif ($method === "DELETE" && $id) {

    $studente->id = $id;

    if ($studente->delete()) {
        http_response_code(204);
        exit;
    }
}

/* ======================
        ALTRO
====================== */

else {
    http_response_code(405);
    echo json_encode(["errore" => "Metodo non consentito"]);
}
