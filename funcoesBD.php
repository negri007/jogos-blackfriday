<?php

function conectarBD() {
    return new PDO("mysql:host=localhost;dbname=blackfriday;charset=utf8", "root", "");
}

function inserirJogo($nome, $original, $promo) {
    $pdo = conectarBD();
    $sql = "INSERT INTO jogos (nome, preco_original, preco_promocional)
            VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nome, $original, $promo]);
}

function listarJogos() {
    $pdo = conectarBD();
    $sql = "SELECT * FROM jogos ORDER BY id DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}