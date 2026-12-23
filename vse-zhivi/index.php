<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("Все живы");

$APPLICATION->IncludeComponent("bitrix:news", ".default", [
    "IBLOCK_TYPE" => "articles",
    "IBLOCK_ID" => "12",
    "SEF_MODE" => "Y",
    "SEF_FOLDER" => "/vse-zhivi/",
    "SEF_URL_TEMPLATES" => [
        "news" => "",
        "detail" => "#ELEMENT_ID#/",
    ],
    "NEWS_COUNT" => "20",
    "SORT_BY1" => "SORT",
    "SORT_ORDER1" => "ASC",
    "SORT_BY2" => "NAME",
    "SORT_ORDER2" => "ASC",
    "CHECK_DATES" => "Y",
    "DISPLAY_DATE" => "Y",
    "DISPLAY_PICTURE" => "Y",
    "DISPLAY_PREVIEW_TEXT" => "Y",
    "DISPLAY_NAME" => "N",
    "LIST_ACTIVE_DATE_FORMAT" => "d.m.Y",
    "DETAIL_ACTIVE_DATE_FORMAT" => "d.m.Y",
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "Y",
    "PAGER_TITLE" => "Статьи",
    "PAGER_TEMPLATE" => "",
    "PAGER_SHOW_ALWAYS" => "N",
    "PAGER_SHOW_ALL" => "N",
    "PAGER_DESC_NUMBERING" => "N",
    "PAGER_DESC_NUMBERING_CACHE_TIME" => "0",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "ADD_ELEMENT_CHAIN" => "Y",
    "SET_TITLE" => "Y",
    "SET_STATUS_404" => "Y",
    "SHOW_404" => "Y",
    "USE_REVIEW" => "N",
    "CACHE_TYPE" => "N",
]);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
