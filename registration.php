<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

global $APPLICATION;

$APPLICATION->SetTitle("Зарегистрированные участники");

$APPLICATION->IncludeComponent(
    "technogr:registrations.list",
    ".default",
    [
        "ELEMENTS_COUNT" => 10,
        "CACHE_TIME" => 3600,
        "CACHE_GROUPS" => "Y",
    ],
    false
);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
?>