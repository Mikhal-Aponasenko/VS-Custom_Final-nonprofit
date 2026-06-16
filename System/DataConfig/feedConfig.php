<?php

session_start();

$host = 'localhost';
$dbname = 'vs_feedback';
$user = 'Sus_Lame';
$pass = '$_!!_SuS_Lame_1337_$';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET CHARACTER SET utf8");

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");

    $sql = "CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        firstname VARCHAR(255) NOT NULL,
        surname VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $pdo->exec($sql);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных" . $e->getMessage());
}

$firstname = '';
$surname = '';
$email = '';
$comment = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_comment"])) {
    $firstname = trim($_POST["firstname"] ?? '');
    $surname = trim($_POST["surname"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $comment = trim($_POST["comment"] ?? '');

    $errors = [];

    if (empty($firstname)) $errors[] = 'Введите имя!';
    if (empty($surname)) $errors[] = 'Введите фамилию!';
    if (empty($email)) $errors[] = 'Введите email!';
    if (empty($comment)) $errors[] = 'Оставьте комментарий!';

    if(empty($errors)){
        try {
            $stmt = $pdo->prepare("INSERT INTO comments (firstname, surname, email, comment) VALUES (:firstname, :surname, :email, :comment)");
            $stmt->execute(["firstname" => $firstname, "surname" => $surname, "email" => $email, "comment" => $comment]);
            header("Location: /feedback");
            exit();
        } catch (PDOException $e) {
            $errors[] = "Ошибка при сохранении!" . $e->getMessage();
        }
        $_SESSION['errors'] = $errors;
        header("Location: /feedback");
        exit();
    }
}