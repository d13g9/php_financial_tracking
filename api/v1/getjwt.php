<?php
require_once 'vendor/autoload.php';

use Firebase\JWT\JWT;

$secret_key = ENV['JWT_KEY'];

$payload = [
    "iss" => "yourdomain.com",
    "iat" => time(),
    "exp" => time() + 3600,
    "data" => ["id" => 1, "username" => "dlbtar@gmail.com"]
];

$jwt = JWT::encode($payload, $key, 'HS256');
echo json_encode(["token" => $jwt]);




?>