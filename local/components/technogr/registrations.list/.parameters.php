<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;

if (!Loader::includeModule('highloadblock')) {
    return;
}

// Получаем список Highload-блоков
$arHLBlocks = [];
$rsHLBlock = HighloadBlockTable::getList([
    'select' => ['ID', 'NAME'],
    'order' => ['NAME' => 'ASC'],
]);
while ($arHLBlock = $rsHLBlock->fetch()) {
    $arHLBlocks[$arHLBlock['ID']] = $arHLBlock['NAME'] . ' (ID: ' . $arHLBlock['ID'] . ')';
}

$arComponentParameters = [
    "GROUPS" => [
        "DATA" => [
            "NAME" => "Настройки данных",
        ],
        "PAGINATION" => [
            "NAME" => "Пагинация",
        ],
        "CACHE" => [
            "NAME" => "Кеширование",
        ],
    ],
    "PARAMETERS" => [
        "HLBLOCK_ID" => [
            "PARENT" => "DATA",
            "NAME" => "Highload-блок",
            "TYPE" => "LIST",
            "VALUES" => $arHLBlocks,
            "REFRESH" => "Y",
            "MULTIPLE" => "N",
        ],
        "ELEMENTS_COUNT" => [
            "PARENT" => "PAGINATION",
            "NAME" => "Количество элементов на странице",
            "TYPE" => "STRING",
            "DEFAULT" => 10,
        ],
        "PAGE_NUMBER" => [
            "PARENT" => "PAGINATION",
            "NAME" => "Номер страницы",
            "TYPE" => "STRING",
            "DEFAULT" => 1,
        ],
        "CACHE_TIME" => [
            "PARENT" => "CACHE",
            "NAME" => "Время кеширования (сек)",
            "TYPE" => "STRING",
            "DEFAULT" => 3600,
        ],
        "CACHE_GROUPS" => [
            "PARENT" => "CACHE",
            "NAME" => "Учитывать права доступа",
            "TYPE" => "CHECKBOX",
            "DEFAULT" => "Y",
        ],
    ],
];