<?php

echo 'test<br>';

print_r($_GET);

$name = $_GET["name"];
$email = $_GET["email"];
$password = $_GET["psw"];
$passwordRep = $_GET["psw-repeat"];

if (strlen($name) < 2) {
    echo 'NAME bolshe dvuH';
}

$pdo = new PDO ('pgsql:host=postgres_db;port=5432;dbname=mydb', 'user', 'pass');

$pdo->exec("INSERT INTO users (name, email, password) VALUES ('ivan', '123@email.ru', 'qwert')");

//