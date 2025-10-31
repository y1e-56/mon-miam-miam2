<?php
header('Content-Type: application/json');
// Simulation : renvoyer un plat du jour statique (adapter à une BDD selon besoin)
$daily = [
    "id" => 42,
    "name" => "Poulet Yassa Maison",
    "description" => "Un incontournable aux saveurs sénégalaises, servi avec du riz basmati."
];
echo json_encode(["success" => true, "item" => $daily]);
