<?php
require "funcoesBD.php";

$lista = listarJogos();

if (count($lista) == 0) {
    echo "<p>Nenhum jogo cadastrado.</p>";
} else {
    echo "<ul>";
    foreach ($lista as $j) {
        echo "<li><b>{$j['nome']}</b> — De R$ {$j['preco_original']} por R$ {$j['preco_promocional']}</li>";
    }
    echo "</ul>";
}