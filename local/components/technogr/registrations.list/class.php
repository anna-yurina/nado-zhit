<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;

class TechnogrRegistrationsListComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        $arParams['ELEMENTS_COUNT'] = (int)($arParams['ELEMENTS_COUNT'] ?? 10);
        $arParams['PAGE_NUMBER'] = (int)($arParams['PAGE_NUMBER'] ?? 1);
        $arParams['CACHE_TIME'] = (int)($arParams['CACHE_TIME'] ?? 3600);
        $arParams['CACHE_GROUPS'] = $arParams['CACHE_GROUPS'] ?? 'Y';

        return $arParams;
    }

    public function executeComponent()
    {
        if (!Loader::includeModule('highloadblock')) {
            ShowError('Модуль "Highload-блоки" не установлен');
            return;
        }

        $this->arResult['HLBLOCK_ID'] = $this->getIDfromCode('RegistrationsOnEvents');

        if (empty($this->arResult['HLBLOCK_ID'])) {
            ShowError('Не указан ID Highload-блока');
            return;
        }

        // Получаем данные с кешированием
        $this->arResult = $this->getRegistrations();
        $this->arResult['ELEMENTS_COUNT'] = $this->arParams['ELEMENTS_COUNT'];
        $this->arResult['PAGE_NUMBER'] = $this->arParams['PAGE_NUMBER'];

        $this->includeComponentTemplate();
    }

    private function getRegistrations()
    {
        $cacheId = $this->getCacheId();
        $cachePath = $this->getComponentCachePath();

        $cache = \Bitrix\Main\Data\Cache::createInstance();

        if ($cache->initCache($this->arParams['CACHE_TIME'], $cacheId, $cachePath)) {
            $result = $cache->getVars();
        } elseif ($cache->startDataCache()) {
            $result = $this->getRegistrationsFromDb();
            $cache->endDataCache($result);
        }

        return $result;
    }

    private function getRegistrationsFromDb()
    {
        $result = [
            'ITEMS' => [],
            'EVENTS' => [],
            'NAV' => null,
            'COUNT' => 0,
        ];

        // Получаем класс сущности Highload-блока
        $hlBlock = HighloadBlockTable::getById($this->arResult['HLBLOCK_ID'])->fetch();
        if (!$hlBlock) {
            return $result;
        }

        $entity = HighloadBlockTable::compileEntity($hlBlock);
        $entityDataClass = $entity->getDataClass();

        // Формируем фильтр
        $filter = [];

        // Фильтр по мероприятию (из GET-параметра)
        $eventId = (int)($_GET['EVENT_ID'] ?? 0);
        if ($eventId > 0) {
            $filter['=UF_EVENT_ID'] = $eventId;
        }

        // Поиск по ФИО и Email
        $search = trim($_GET['q'] ?? '');
        if (!empty($search)) {
            $filter[] = [
                'LOGIC' => 'OR',
                '%UF_NAME' => $search,
                '%UF_EMAIL' => $search,
            ];
        }

        // Сортировка
        $order = ['ID' => 'DESC'];

        // Пагинация
        $nav = new \Bitrix\Main\UI\PageNavigation('registrations');
        $nav->allowAllRecords(false)
            ->setPageSize($this->arParams['ELEMENTS_COUNT'])
            ->initFromUri();

        // Получаем общее количество
        $countResult = $entityDataClass::getList([
            'filter' => $filter,
            'select' => ['CNT'],
            'runtime' => [
                new \Bitrix\Main\Entity\ExpressionField('CNT', 'COUNT(*)')
            ],
        ])->fetch();

        $totalCount = (int)($countResult['CNT'] ?? 0);
        $nav->setRecordCount($totalCount);

        // Получаем записи с пагинацией
        $rsData = $entityDataClass::getList([
            'select' => ['ID', 'UF_EVENT_ID', 'UF_EVENT_NAME', 'UF_NAME', 'UF_EMAIL', 'UF_PHONE', 'UF_CITY', 'UF_REGISTRATION_DATE'],
            'filter' => $filter,
            'order' => $order,
            'limit' => $nav->getLimit(),
            'offset' => $nav->getOffset(),
        ]);

        $items = [];
        $eventIds = [];

        while ($arItem = $rsData->fetch()) {
            // Форматируем дату
            if (!empty($arItem['UF_REGISTRATION_DATE'])) {
                $arItem['UF_REGISTRATION_DATE_FORMATTED'] = $arItem['UF_REGISTRATION_DATE']->toString();
            }

            $items[] = $arItem;

            // Собираем ID мероприятий для фильтра
            if (!empty($arItem['UF_EVENT_ID'])) {
                $eventIds[$arItem['UF_EVENT_ID']] = $arItem['UF_EVENT_NAME'] ?? 'Мероприятие #' . $arItem['UF_EVENT_ID'];
            }
        }

        // Получаем список всех мероприятий для выпадающего списка
        $allEvents = $entityDataClass::getList([
            'select' => ['UF_EVENT_ID', 'UF_EVENT_NAME'],
            'group' => ['UF_EVENT_ID', 'UF_EVENT_NAME'],
            'order' => ['UF_EVENT_NAME' => 'ASC'],
        ])->fetchAll();

        $eventsList = [];
        foreach ($allEvents as $event) {
            if (!empty($event['UF_EVENT_ID'])) {
                $eventsList[$event['UF_EVENT_ID']] = $event['UF_EVENT_NAME'] ?: 'Мероприятие #' . $event['UF_EVENT_ID'];
            }
        }

        $result['ITEMS'] = $items;
        $result['EVENTS'] = $eventsList;
        $result['COUNT'] = $totalCount;
        $result['NAV'] = $nav;

        return $result;
    }

    public function getCacheId($additionalCacheID = false)
    {
        $cacheId = 'technogr_registrations_' . $this->arResult['HLBLOCK_ID']
            . '_event_' . (int)($_GET['EVENT_ID'] ?? 0)      // ← Фильтр по мероприятию
            . '_search_' . md5($_GET['q'] ?? '')             // ← Поиск
            . '_page_' . (int)($_GET['PAGEN_1'] ?? 1);       // ← Страница

        if ($this->arParams['CACHE_GROUPS'] === 'Y') {
            global $USER;
            $cacheId .= '_' . implode('_', $USER->GetUserGroupArray());
        }

        if ($additionalCacheID) {
            $cacheId .= '_' . $additionalCacheID;
        }

        return $cacheId;
    }

    public function getIDfromCode($hlblockCode)
    {
        return HighloadBlockTable::getList([
            'filter' => ['=NAME' => $hlblockCode],
            'select' => ['ID'],
            'limit' => 1,
        ])->fetch()['ID'] ?? null;
    }

    private function getComponentCachePath()
    {
        return '/technogr/registrations.list/' . $this->arResult['HLBLOCK_ID'];
    }
}