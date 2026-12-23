<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->SetTitle('Журнал интеграции');
$APPLICATION->IncludeComponent(
    'needlive:integration.logs',
    '',
    ['PAGE_SIZE' => 50, 'CACHE_TYPE' => 'N'],
    false
);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
