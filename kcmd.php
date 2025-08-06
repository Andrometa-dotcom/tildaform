<?php
// ==================== НАСТРОЙКИ ====================
$admin_email   = "andrometa.design@gmail.com"; // Куда отправлять заявки
$admin_subject = "Новая заявка с сайта";
$auto_subject  = "Спасибо за вашу заявку";

// ==================== ПОЛУЧЕНИЕ ДАННЫХ ====================
$formData = $_POST;

// На случай, если Tilda отправляет JSON (редко, но бывает)
if (empty($formData) && ($json = file_get_contents('php://input'))) {
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $formData = $decoded;
    }
}

// ==================== ПОИСК EMAIL ПОЛЬЗОВАТЕЛЯ ====================
$user_email = '';
foreach ($formData as $key => $value) {
    if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
        $user_email = $value;
        break;
    }
}

// ==================== СООБЩЕНИЕ АДМИНУ ====================
$admin_message = "<h2>Новая заявка с сайта</h2><ul>";
foreach ($formData as $key => $value) {
    $admin_message .= "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($value) . "</li>";
}
$admin_message .= "</ul>";

$admin_headers  = "MIME-Version: 1.0\r\n";
$admin_headers .= "Content-type: text/html; charset=UTF-8\r\n";
$admin_headers .= "From: no-reply@" . $_SERVER['SERVER_NAME'] . "\r\n";

// Отправка админу
@mail($admin_email, $admin_subject, $admin_message, $admin_headers);

// ==================== АВТООТВЕТ ПОЛЬЗОВАТЕЛЮ ====================
if ($user_email) {
    $auto_message = "
        <p>Здравствуйте!</p>
        <p>Спасибо, что оставили заявку на нашем сайте. Мы свяжемся с вами в ближайшее время.</p>
        <p>С уважением,<br>Команда сайта</p>
    ";

    $auto_headers  = "MIME-Version: 1.0\r\n";
    $auto_headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $auto_headers .= "From: andrometa.design@gmail.com" . $_SERVER['SERVER_NAME'] . "\r\n";

    @mail($user_email, $auto_subject, $auto_message, $auto_headers);
}

// ==================== ОТВЕТ ДЛЯ TILDA ====================
header('Content-Type: application/json; charset=UTF-8');
echo json_encode(["status" => "success", "message" => "Форма отправлена и автоответ выслан"]);
?>
