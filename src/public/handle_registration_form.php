<?php

echo 'test<br>';

print_r($_GET);

$name = $_GET["name"];
$email = $_GET["email"];
$password = $_GET["psw"];
$passwordRep = $_GET["psw-repeat"];

if (strlen($name) < 3) {
    echo 'ИМЯ ДОЛЖНО БЫТЬ БОЛЬШЕ ДВУХ';
}
if (strpos ($email, "@") === false) {
    echo 'email NET SIMVOLA @';
}
if (strlen($password) < 6) {
    echo 'PAROL NE < 6 simvolov';
}
if ($password !== $passwordRep) {
    echo 'PAROLI NE SOVPADAYUT';
}

$pdo = new PDO ('pgsql:host=postgres_db;port=5432;dbname=mydb', 'user', 'pass');

$pdo->exec("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
echo 'USPESHNO';


// 1. сделать сохранение данных пользователя в бд
// 2. вывести данные из бд только что сохраненного пользователя
// 3. сделать валидацию, если нетВАЛ-е выдать ошибку