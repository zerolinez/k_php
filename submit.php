<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

set_exception_handler(function($e) {
    echo json_encode(['status'=>'error','message'=>'Исключение: '.$e->getMessage()]);
    exit;
});
set_error_handler(function($errno, $errstr) {
    echo json_encode(['status'=>'error','message'=>"Ошибка PHP: $errstr"]);
    exit;
});

try {
    require 'db.php';

    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if (empty($name) || empty($email) || empty($phone)) {
        echo json_encode(['status'=>'error','message'=>'Все поля обязательны для заполнения!']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status'=>'error','message'=>'Неверный формат email']);
        exit;
    }

    if (!preg_match('/^\+?\d{10,15}$/', $phone)) {
        echo json_encode(['status'=>'error','message'=>'Неверный формат телефона']);
        exit;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contacts (
            id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $stmt = $pdo->prepare("
        SELECT * FROM contacts
        WHERE name = :name AND email = :email AND phone = :phone
        AND created_at >= NOW() - INTERVAL 5 MINUTE
    ");
    $stmt->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone]);
    $duplicate = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($duplicate) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Такая заявка уже была отправлена менее 5 минут назад.'
        ]);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO contacts (name,email,phone) VALUES (:name,:email,:phone)");
    $stmt->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone]);

    echo json_encode(['status'=>'success','message'=>'Данные успешно отправлены!']);

} catch (PDOException $e) {
    echo json_encode(['status'=>'error','message'=>'Ошибка базы данных: '.$e->getMessage()]);
}
