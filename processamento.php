<?php
require "funcoesBD.php";

$nome  = $_POST["nome"] ?? "";
$orig  = $_POST["preco_original"] ?? 0;
$promo = $_POST["preco_promocional"] ?? 0;

inserirJogo($nome, $orig, $promo);

header("Location: index.php");
exit;