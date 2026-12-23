<?php
/**
 * AJAX-обработчик для регистрации на мероприятие
 *
 * Принимает POST-запрос с данными формы и сохраняет в highload-блок
 */

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../..');
const NO_KEEP_STATISTIC = true;
const NOT_CHECK_PERMISSIONS = true;
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Type\DateTime;

// Устанавливаем заголовок JSON
header('Content-Type: application/json');

// Проверяем метод запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Метод не поддерживается'
    ]);
    die();
}

// Проверяем наличие модуля
if (!Loader::includeModule('highloadblock')) {
    echo json_encode([
        'success' => false,
        'message' => 'Модуль highloadblock не установлен'
    ]);
    die();
}

// Получаем данные
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    // Если JSON не пришел, пробуем получить POST-данные
    $data = [
        'eventId' => $_POST['eventId'] ?? null,
        'eventName' => $_POST['eventName'] ?? '',
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'city' => $_POST['city'] ?? '',
        'eventDate' => $_POST['eventDate'] ?? '',
    ];
}

// Валидация
$errors = [];

if (empty($data['name']) || trim($data['name']) === '') {
    $errors['name'] = 'ФИО обязательно для заполнения';
}

if (empty($data['email']) || !strpos($data['email'], '@')) {
    $errors['email'] = 'Введите корректный email';
}

if (empty($data['phone']) || !preg_match('/^\+?[\d\s\-()]+$/', $data['phone'])) {
    $errors['phone'] = 'Введите корректный номер телефона';
}

if (empty($data['city']) || trim($data['city']) === '') {
    $errors['city'] = 'Город обязателен для заполнения';
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'errors' => $errors,
        'message' => 'Пожалуйста, исправьте ошибки'
    ]);
    die();
}

// ==================== Сохранение в highload-блок ====================

try {
    // Получаем highload-блок по имени
    $hlBlock = HighloadBlockTable::getList([
        'filter' => ['=NAME' => 'RegistrationsOnEvents'],
        'limit' => 1,
    ])->fetch();

    if (!$hlBlock) {
        throw new \Exception('Highload-блок "RegistrationsOnEvents" не найден');
    }

    // Получаем класс сущности для работы с данными
    $entity = HighloadBlockTable::compileEntity($hlBlock);
    $entityDataClass = $entity->getDataClass();

    // Подготавливаем данные для вставки
    $fields = [
        'UF_EVENT_ID' => (int)$data['eventId'],
        'UF_EVENT_NAME' => trim($data['eventName']),
        'UF_NAME' => trim($data['name']),
        'UF_EMAIL' => trim($data['email']),
        'UF_PHONE' => trim($data['phone']),
        'UF_CITY' => trim($data['city']),
        'UF_REGISTRATION_DATE' => new DateTime(),
        'UF_EVENT_DATE' => $data['eventDate'],
    ];

    // Проверяем, есть ли уже регистрация на это мероприятие с этим email
    $existing = $entityDataClass::getList([
        'filter' => [
            '=UF_EVENT_ID' => $data['eventId'],
            '=UF_EMAIL' => $data['email'],
        ],
        'limit' => 1,
    ])->fetch();

    if ($existing) {
        echo json_encode([
            'success' => false,
            'message' => 'Вы уже зарегистрированы на это мероприятие',
        ]);
        die();
    }

    // Добавляем запись
    $result = $entityDataClass::add($fields);

    if ($result->isSuccess()) {
        echo json_encode([
            'success' => true,
            'message' => 'Вы успешно зарегистрировались!',
            'id' => $result->getId(),
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Ошибка сохранения: ' . implode(', ', $result->getErrorMessages()),
        ]);
    }

} catch (\Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка: ' . $e->getMessage(),
    ]);
}