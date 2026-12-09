<?php
//$email = $_GET["email"];
//$password = $_GET["psw"];
//$passwordRep = $_GET["psw-repeat"];

$errors = [];
if (isset($_GET['name'])){
    $name = $_GET['name'];
    if (strlen($name) < 2) {
        $errors['name'] = 'ИМЯ ДОЛЖНО БЫТЬ БОЛЬШЕ ДВУХ';
    }
} else {
    $errors['name'] = 'ИМЯ ДОЛЖНО БЫТЬ заполнено';
}

if (isset($_GET['email'])){
    $email = $_GET['email'];
    if (strlen($email) < 2) {
        $errors['email'] = 'email < 2';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'email nevernyi';
    }
}else {
    $errors['email'] = 'email ДОЛЖНО БЫТЬ заполнено';
}

if (isset($_GET['psw']) && $_GET['psw'] !== '') {
    $password = $_GET['psw'];

    if (strlen($password) < 6) {
        $errors['psw'] = 'Пароль должен быть не меньше 6 символов';
    }
} else {
    $errors['psw'] = 'Пароль должен быть заполнен';
}
if (isset($_GET['psw-repeat']) && $_GET['psw-repeat'] !== '') {
    $passwordRep = $_GET['psw-repeat'];

    if (isset($password) && $password !== $passwordRep) {
        $errors['psw-repeat'] = 'Пароли не совпадают';
    }
} else {
    $errors['psw-repeat'] = 'Подтверждение пароля должно быть заполнено';
}

if (empty($errors)) {
    $pdo = new PDO ('pgsql:host=postgres_db;port=5432;dbname=mydb', 'user', 'pass');
    $pdo->exec("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
    echo 'ВЫ ЗАРЕГИСТРИРОВАНЫ, ПОЗДРАВЛЯЕМ!!!';
} else {
    print_r($errors);
}
?>
<form action="handle_registration_form.php">
    <div class="container">
        <h1>Register</h1>
        <p>Please fill in this form to create an account.</p>
        <hr>

        <label for="name"><b>Name</b></label>
        <?php if (isset($errors['name'])):?>
            <label style="color: red"><?php echo  $errors['name'];?></label>
        <?php endif; ?>
        <input type="text" placeholder="Enter Name" name="name" id="name" required>

        <label for="email"><b>Email</b></label>
        <?php if (isset($errors['email'])):?>
            <label style="color: red"><?php echo  $errors['email'];?></label>
        <?php endif; ?>
        <input type="text" placeholder="Enter Email" name="email" id="email" required>

        <label for="psw"><b>Password</b></label>
        <?php if (isset($errors['psw'])):?>
            <label style="color: red"><?php echo  $errors['psw'];?></label>
        <?php endif; ?>
        <input type="password" placeholder="Enter Password" name="psw" id="psw" required>

        <label for="psw-repeat"><b>Repeat Password</b></label>
        <?php if (isset($errors['psw-repeat'])):?>
            <label style="color: red"><?php echo   $errors['psw-repeat'];?></label>
        <?php endif; ?>
        <input type="password" placeholder="Repeat Password" name="psw-repeat" id="psw-repeat" required>
        <hr>

        <p>By creating an account you agree to our <a href="#">Terms & Privacy</a>.</p>
        <button type="submit" class="registerbtn">Register</button>
    </div>

    <div class="container signin">
        <p>Already have an account? <a href="#">Sign in</a>.</p>
    </div>
</form>

<style>
    * {box-sizing: border-box}

    /* Add padding to containers */
    .container {
        padding: 16px;
    }

    /* Full-width input fields */
    input[type=text], input[type=password] {
        width: 100%;
        padding: 15px;
        margin: 5px 0 22px 0;
        display: inline-block;
        border: none;
        background: #f1f1f1;
    }

    input[type=text]:focus, input[type=password]:focus {
        background-color: #ddd;
        outline: none;
    }

    /* Overwrite default styles of hr */
    hr {
        border: 1px solid #f1f1f1;
        margin-bottom: 25px;
    }

    /* Set a style for the submit/register button */
    .registerbtn {
        background-color: #04AA6D;
        color: white;
        padding: 16px 20px;
        margin: 8px 0;
        border: none;
        cursor: pointer;
        width: 100%;
        opacity: 0.9;
    }

    .registerbtn:hover {
        opacity:1;
    }

    /* Add a blue text color to links */
    a {
        color: dodgerblue;
    }

    /* Set a grey background color and center the text of the "sign in" section */
    .signin {
        background-color: #f1f1f1;
        text-align: center;
    }
</style>


// 1. сделать сохранение данных пользователя в бд
// 2. вывести данные из бд только что сохраненного пользователя
// 3. сделать валидацию, если нетВАЛ-е выдать ошибку