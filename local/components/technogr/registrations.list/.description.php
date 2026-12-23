<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arComponentDescription = [
    "NAME" => "Список регистраций на мероприятия",
    "DESCRIPTION" => "Выводит список зарегистрированных пользователей с фильтрацией",
    "SORT" => 10,
    "CACHE_PATH" => "Y",
    "PATH" => [
        "ID" => "technogr",
        "NAME" => "Технограф",
        "CHILD" => [
            "ID" => "events",
            "NAME" => "Мероприятия",
        ],
    ],
];
?>