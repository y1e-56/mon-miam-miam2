<?php
header('Content-Type: application/json');
// Exemple statique (adapter pour des users dynamiques via SQL si besoin)
$demo = [
  ["email" => "admin@monmiammiam.com", "password" => "password123", "role" => "Admin"],
  ["email" => "employee@monmiammiam.com", "password" => "password123", "role" => "Employé"],
  ["email" => "student@monmiammiam.com", "password" => "password123", "role" => "Étudiant"],
  ["email" => "gerant@monmiammiam.com", "password" => "password123", "role" => "Gérant"]
];
echo json_encode($demo);
