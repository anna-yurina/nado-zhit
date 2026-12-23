<?php
/**
 * Одноразовый скрипт для создания highload-блока "Регистрации на мероприятия"
 *
 * При повторном запуске проверяет существование блока и полей,
 * чтобы не создавать дубликаты.
 */

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../..');
const NO_KEEP_STATISTIC = true;
const NOT_CHECK_PERMISSIONS = true;
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;

// Подключаем модуль highloadblock
if (!Loader::includeModule('highloadblock')) {
    die("Ошибка: Модуль 'highloadblock' не установлен\n");
}

// ==================== 1. Создание highload-блока ====================

function createRegistrationHLBlock()
{
    $hlBlockName = 'RegistrationsOnEvents';
    $hlBlockTable = 'registrations_on_events';

    // Проверяем, существует ли highload-блок
    $existing = HighloadBlockTable::getList([
        'filter' => ['=NAME' => $hlBlockName],
        'limit' => 1,
    ])->fetch();

    if ($existing) {
        echo "Highload-блок '{$hlBlockName}' уже существует (ID: {$existing['ID']})\n";
        return $existing['ID'];
    }

    // Создаем highload-блок
    $result = HighloadBlockTable::add([
        'NAME' => $hlBlockName,
        'TABLE_NAME' => $hlBlockTable,
    ]);

    if (!$result->isSuccess()) {
        echo "Ошибка создания highload-блока: " . implode(', ', $result->getErrorMessages()) . "\n";
        return false;
    }

    $hlBlockId = $result->getId();
    echo "Highload-блок '{$hlBlockName}' создан (ID: {$hlBlockId})\n";

    // ==================== 2. Добавление полей ====================

    $fields = [
        [
            'FIELD_NAME' => 'UF_EVENT_ID',
            'USER_TYPE_ID' => 'integer',
            'EDIT_FORM_LABEL' => ['ru' => 'ID мероприятия', 'en' => 'Event ID'],
            'SORT' => 100,
        ],
        [
            'FIELD_NAME' => 'UF_EVENT_NAME',
            'USER_TYPE_ID' => 'string',
            'EDIT_FORM_LABEL' => ['ru' => 'Название мероприятия', 'en' => 'Event Name'],
            'SETTINGS' => ['SIZE' => 255],
            'SORT' => 200,
        ],
        [
            'FIELD_NAME' => 'UF_NAME',
            'USER_TYPE_ID' => 'string',
            'EDIT_FORM_LABEL' => ['ru' => 'ФИО', 'en' => 'Full Name'],
            'SETTINGS' => ['SIZE' => 255],
            'MANDATORY' => 'Y',
            'SORT' => 300,
        ],
        [
            'FIELD_NAME' => 'UF_EMAIL',
            'USER_TYPE_ID' => 'string',
            'EDIT_FORM_LABEL' => ['ru' => 'Email', 'en' => 'Email'],
            'SETTINGS' => ['SIZE' => 255],
            'MANDATORY' => 'Y',
            'SORT' => 400,
        ],
        [
            'FIELD_NAME' => 'UF_PHONE',
            'USER_TYPE_ID' => 'string',
            'EDIT_FORM_LABEL' => ['ru' => 'Телефон', 'en' => 'Phone'],
            'SETTINGS' => ['SIZE' => 50],
            'SORT' => 500,
        ],
        [
            'FIELD_NAME' => 'UF_CITY',
            'USER_TYPE_ID' => 'string',
            'EDIT_FORM_LABEL' => ['ru' => 'Город', 'en' => 'City'],
            'SETTINGS' => ['SIZE' => 100],
            'SORT' => 600,
        ],
        [
            'FIELD_NAME' => 'UF_REGISTRATION_DATE',
            'USER_TYPE_ID' => 'datetime',
            'EDIT_FORM_LABEL' => ['ru' => 'Дата регистрации', 'en' => 'Registration Date'],
            'SORT' => 700,
        ],
        [
            'FIELD_NAME' => 'UF_EVENT_DATE',
            'USER_TYPE_ID' => 'datetime',
            'EDIT_FORM_LABEL' => ['ru' => 'Дата мероприятия', 'en' => 'Event Date'],
            'SORT' => 800,
        ],
    ];

    $userField = new \CUserTypeEntity();

    foreach ($fields as $fieldData) {
        // Проверяем существование поля через CUserTypeEntity::GetList()
        $existingField = \CUserTypeEntity::GetList(
            [],
            [
                'ENTITY_ID' => 'HLBLOCK_' . $hlBlockId,
                'FIELD_NAME' => $fieldData['FIELD_NAME'],
            ]
        )->Fetch();

        if ($existingField) {
            echo "Поле '{$fieldData['FIELD_NAME']}' уже существует (ID: {$existingField['ID']})\n";
            continue;
        }

        // Добавляем обязательные параметры
        $fieldData['ENTITY_ID'] = 'HLBLOCK_' . $hlBlockId;
        $fieldData['SHOW_IN_LIST'] = 'Y';
        $fieldData['EDIT_IN_LIST'] = 'Y';

        // Создаем поле
        $fieldId = $userField->Add($fieldData);

        if ($fieldId) {
            echo "Поле '{$fieldData['FIELD_NAME']}' создано (ID: {$fieldId})\n";
        } else {
            // Получаем ошибку через GetException()
            global $APPLICATION;
            $exception = $APPLICATION->GetException();
            if ($exception) {
                echo "Ошибка создания поля '{$fieldData['FIELD_NAME']}': " . $exception->GetString() . "\n";
            } else {
                echo "Ошибка создания поля '{$fieldData['FIELD_NAME']}'\n";
            }
        }
    }

    return $hlBlockId;
}

// ==================== Выполнение ====================

echo "=== Начинаем создание highload-блока для регистраций ===\n\n";

$hlBlockId = createRegistrationHLBlock();

if ($hlBlockId) {
    echo "\n=== Highload-блок успешно создан ===\n";
    echo "ID: {$hlBlockId}\n";
    echo "Название: RegistrationsOnEvents\n";
    echo "Таблица: registrations_on_events\n";
} else {
    echo "\n❌ Ошибка при создании highload-блока\n";
}