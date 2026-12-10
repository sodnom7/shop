<?php
//$email = $_GET["email"];
//$password = $_GET["psw"];
//$passwordRep = $_GET["psw-repeat"];

$errors = [];
if (isset($_POST['name'])){
    $name = $_POST['name'];
    if (strlen($name) < 2) {
        $errors['name'] = 'ИМЯ ДОЛЖНО БЫТЬ БОЛЬШЕ ДВУХ';
    }
} else {
    $errors['name'] = 'ИМЯ ДОЛЖНО БЫТЬ заполнено';
}

if (isset($_POST['email'])){
    $email = $_POST['email'];
    if (strlen($email) < 2) {
        $errors['email'] = 'email < 2';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'email nevernyi';
    }
}else {
    $errors['email'] = 'email ДОЛЖНО БЫТЬ заполнено';
}

if (isset($_POST['psw']) && $_POST['psw'] !== '') {
    $password = $_POST['psw'];

    if (strlen($password) < 6) {
        $errors['psw'] = 'Пароль должен быть не меньше 6 символов';
    }
} else {
    $errors['psw'] = 'Пароль должен быть заполнен';
}
if (isset($_POST['psw-repeat']) && $_POST['psw-repeat'] !== '') {
    $passwordRep = $_POST['psw-repeat'];

    if (isset($password) && $password !== $passwordRep) {
        $errors['psw-repeat'] = 'Пароли не совпадают';
    }
} else {
    $errors['psw-repeat'] = 'Подтверждение пароля должно быть заполнено';
}

if (empty($errors)) {
    $pdo = new PDO ('pgsql:host=postgres_db;port=5432;dbname=mydb', 'user', 'pass');

    $password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->execute(['name' => $name, 'email' => $email, 'password' => $password]);

    echo 'ВЫ ЗАРЕГИСТРИРОВАНЫ, ПОЗДРАВЛЯЕМ!!!';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $data = $stmt->fetch();
    print_r($data);
}
require_once './registration_form.php'
?>

// 1. сделать сохранение данных пользователя в бд
// 2. вывести данные из бд только что сохраненного пользователя
// 3. сделать валидацию, если нетВАЛ-е выдать ошибку