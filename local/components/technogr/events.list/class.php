<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Bitrix\Iblock\ElementTable;
use Bitrix\Iblock\SectionTable;

class TechnogrEventsListComponent extends CBitrixComponent
{
    /**
     * Подготовка параметров компонента
     */
    public function onPrepareComponentParams($arParams)
    {
        $arParams['IBLOCK_ID'] = (int)$arParams['IBLOCK_ID'];
        $arParams['SECTION_ID'] = (int)$arParams['SECTION_ID'];
        $arParams['ELEMENTS_COUNT'] = (int)$arParams['ELEMENTS_COUNT'] > 0 ? (int)$arParams['ELEMENTS_COUNT'] : 10;
        $arParams['CACHE_TIME'] = (int)$arParams['CACHE_TIME'] > 0 ? (int)$arParams['CACHE_TIME'] : 3600;
        $arParams['CACHE_GROUPS'] = $arParams['CACHE_GROUPS'] ?? 'Y';

        return $arParams;
    }

    /**
     * Выполнение компонента
     */
    public function executeComponent()
    {
        // Проверяем подключение модуля
        if (!Loader::includeModule('iblock')) {
            ShowError('Модуль "Инфоблоки" не установлен');
            return;
        }

        // Проверяем обязательные параметры
        if (empty($this->arParams['IBLOCK_ID'])) {
            ShowError('Не указан ID инфоблока');
            return;
        }

        // Проверяем существование инфоблока
        if (!$this->checkIblockExists()) {
            ShowError('Инфоблок не найден');
            return;
        }

        // Получаем данные с кешированием
        $this->arResult = $this->getEvents();

        // Добавляем параметры в результат для доступа в шаблоне
        $this->arResult['IBLOCK_ID'] = $this->arParams['IBLOCK_ID'];
        $this->arResult['SECTION_ID'] = $this->arParams['SECTION_ID'];
        $this->arResult['ELEMENTS_COUNT'] = $this->arParams['ELEMENTS_COUNT'];

        // Подключаем шаблон
        $this->includeComponentTemplate();
    }

    /**
     * Проверка существования инфоблока
     */
    private function checkIblockExists()
    {
        $iblock = CIBlock::GetList(
            [],
            [
                'ID' => $this->arParams['IBLOCK_ID'],
                'ACTIVE' => 'Y',
            ]
        )->Fetch();

        return $iblock !== false;
    }

    /**
     * Получение списка мероприятий с кешированием
     */
    private function getEvents()
    {
        // Кеш-ключ
        $cacheId = $this->getCacheId();
        $cachePath = $this->getComponentCachePath();

        $cache = \Bitrix\Main\Data\Cache::createInstance();

        // Добавляем обработчик для сброса кеша при изменении элементов
        $this->addCacheClearHandler();

        if ($cache->initCache($this->arParams['CACHE_TIME'], $cacheId, $cachePath)) {
            // Данные из кеша
            $result = $cache->getVars();
        } elseif ($cache->startDataCache()) {
            // Получаем данные из базы
            $result = $this->getEventsFromDb();

            // Сохраняем в кеш
            $cache->endDataCache($result);
        }

        return $result;
    }

    /**
     * Получение данных из базы данных
     */
    private function getEventsFromDb()
    {
        $result = [
            'ITEMS' => [],
            'SECTIONS' => [],
        ];

        // Получаем информацию о разделе
        if ($this->arParams['SECTION_ID'] > 0) {
            $section = CIBlockSection::GetByID($this->arParams['SECTION_ID'])->Fetch();
            if ($section) {
                $result['SECTION'] = [
                    'ID' => $section['ID'],
                    'NAME' => $section['NAME'],
                    'CODE' => $section['CODE'],
                    'DESCRIPTION' => $section['DESCRIPTION'],
                    'PICTURE' => $section['PICTURE'],
                ];
            }
        }

        // Формируем фильтр
        $filter = [
            'IBLOCK_ID' => $this->arParams['IBLOCK_ID'],
            'ACTIVE' => 'Y',
        ];

        // Фильтр по разделу
        if ($this->arParams['SECTION_ID'] > 0) {
            $filter['SECTION_ID'] = $this->arParams['SECTION_ID'];
        }

        // Фильтруем завершившиеся мероприятия (только будущие и текущие)
        $now = new DateTime();
        $filter['>PROPERTY_DATE_END'] = $now; // Если есть дата окончания
        // Или если дата окончания не задана, то проверяем дату начала
        $filter[] = [
            'LOGIC' => 'OR',
            ['>PROPERTY_DATE_END' => $now],
            [
                'PROPERTY_DATE_END' => false,
                '>PROPERTY_DATE_START' => $now,
            ],
        ];

        // Сортировка: сначала по дате начала, затем по названию
        $order = [
            'PROPERTY_DATE_START' => 'ASC',
            'NAME' => 'ASC',
        ];

        // Получаем элементы
        $elements = [];
        $rsElement = CIBlockElement::GetList(
            $order,
            $filter,
            false,
            ['nTopCount' => $this->arParams['ELEMENTS_COUNT']],
            [
                'ID',
                'NAME',
                'CODE',
                'DATE_ACTIVE_FROM',
                'PREVIEW_TEXT',
                'PREVIEW_PICTURE',
                'DETAIL_PAGE_URL',
                'IBLOCK_SECTION_ID',
                'PROPERTY_DATE_START',
                'PROPERTY_DATE_END',
                'PROPERTY_LOCATION',
                'PROPERTY_PRICE',
                'PROPERTY_NEED_REGISTRATION',
                'PROPERTY_REGISTRATION_URL',
            ]
        );

        while ($arElement = $rsElement->GetNext()) {
            // Форматируем даты
            $arElement['DATE_START'] = $arElement['PROPERTY_DATE_START_VALUE'];
            $arElement['DATE_END'] = $arElement['PROPERTY_DATE_END_VALUE'];

            // Форматируем цену
            $arElement['PRICE'] = $this->formatPrice($arElement['PROPERTY_PRICE_VALUE']);

            // Получаем значение списка "Требуется регистрация"
            $arElement['NEED_REGISTRATION'] = $arElement['PROPERTY_NEED_REGISTRATION_ENUM_ID'] === 'Y';
            $arElement['NEED_REGISTRATION_TEXT'] = $arElement['PROPERTY_NEED_REGISTRATION_VALUE'];

            // Ссылка на регистрацию
            $arElement['REGISTRATION_URL'] = $arElement['PROPERTY_REGISTRATION_URL_VALUE'];

            // Генерируем ссылку на детальную страницу
            $arElement['DETAIL_URL'] = $this->getDetailUrl($arElement);

            $elements[] = $arElement;
        }

        $result['ITEMS'] = $elements;
        $result['COUNT'] = count($elements);

        return $result;
    }

    /**
     * Форматирование цены
     */
    private function formatPrice($price)
    {
        if (empty($price) || $price <= 0) {
            return 'Бесплатно';
        }
        return number_format($price, 0, '.', ' ') . ' ₽';
    }

    /**
     * Получение URL детальной страницы
     */
    private function getDetailUrl($arElement)
    {
        // Проверяем, есть ли в элементе детальный URL
        if (!empty($arElement['DETAIL_PAGE_URL'])) {
            return str_replace(
                ['#ELEMENT_ID#', '#SECTION_ID#'],
                [$arElement['ID'], $arElement['IBLOCK_SECTION_ID']],
                $arElement['DETAIL_PAGE_URL']
            );
        }

        // Стандартный URL
        return '/events/detail.php?ID=' . $arElement['ID'];
    }

    /**
     * Получение ID для кеша
     */
    public function getCacheId($additionalCacheID = false)
    {
        $cacheId = 'technogr_events_list_' . $this->arParams['IBLOCK_ID'] . '_' . $this->arParams['SECTION_ID'];

        // Учитываем группы пользователей, если нужно
        if ($this->arParams['CACHE_GROUPS'] === 'Y') {
            global $USER;
            $cacheId .= '_' . implode('_', $USER->GetUserGroupArray());
        }

        if ($additionalCacheID) {
            $cacheId .= '_' . $additionalCacheID;
        }

        return $cacheId;
    }

    /**
     * Получение пути для кеша
     */
    private function getComponentCachePath()
    {
        return '/technogr/events.list/' . $this->arParams['IBLOCK_ID'];
    }

    /**
     * Добавление обработчика для сброса кеша
     */
    private function addCacheClearHandler()
    {
        // Регистрируем обработчик событий для сброса кеша
        $eventManager = \Bitrix\Main\EventManager::getInstance();

        // Сброс при добавлении элемента
        $eventManager->addEventHandler(
            'iblock',
            'OnAfterIBlockElementAdd',
            [$this, 'clearCache']
        );

        // Сброс при обновлении элемента
        $eventManager->addEventHandler(
            'iblock',
            'OnAfterIBlockElementUpdate',
            [$this, 'clearCache']
        );

        // Сброс при удалении элемента
        $eventManager->addEventHandler(
            'iblock',
            'OnAfterIBlockElementDelete',
            [$this, 'clearCache']
        );
    }

    /**
     * Сброс кеша компонента
     */
    public function clearCache()
    {
        // Получаем путь к кешу
        $cachePath = '/technogr/events.list/' . $this->arParams['IBLOCK_ID'];

        // Очищаем кеш для этого инфоблока
        $cache = \Bitrix\Main\Data\Cache::createInstance();
        $cache->cleanDir($cachePath);
    }
}