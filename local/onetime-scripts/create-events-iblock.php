<?php
///**
// * Одноразовый скрипт для создания инфоблока «Мероприятия»
// *
// * При повторном запуске проверяет существование инфоблока и свойств,
// * чтобы не создавать дубликаты.
// *
// * Использование:
// * 1. Поместить файл в /local/onetime-scripts/create_events_iblock.php
// * 2. Запустить из браузера или через командную строку
// * 3. После успешного выполнения можно удалить или закомментировать скрипт
// */
//
//// Подключаем ядро Битрикс
//$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../..');
//const NO_KEEP_STATISTIC = true;
//const NOT_CHECK_PERMISSIONS = true;
//require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');
//
//use Bitrix\Main\ArgumentException;
//use Bitrix\Main\Loader;
//use Bitrix\Main\LoaderException;
//use Bitrix\Main\ObjectPropertyException;
//use Bitrix\Main\SystemException;
//use Bitrix\Main\Type\DateTime;
//use Bitrix\Iblock\IblockTable;
//use Bitrix\Iblock\PropertyTable;
//use Bitrix\Iblock\TypeTable;
//use CIBlock;
//use CIBlockElement;
//use CIBlockProperty;
//
//// Подключаем необходимые модули
//try {
//    if (!Loader::includeModule('iblock')) {
//        die("Ошибка: Модуль 'iblock' не установлен\n");
//    }
//} catch (LoaderException $e) {
//    die("Ошибка: Модуль 'iblock' не установлен\n");
//}
//
//// ==================== 1. Создание типа инфоблоков ====================
//
///**
// * @throws ObjectPropertyException
// * @throws SystemException
// * @throws ArgumentException
// * @throws Exception
// */
//function createIblockType($typeId = 'CONTENT', $name = 'Контент'): bool
//{
//    $typeExists = TypeTable::getList([
//        'filter' => ['=ID' => $typeId],
//        'limit' => 1,
//    ])->fetch();
//
//    if ($typeExists) {
//        echo "Тип инфоблоков '$typeId' уже существует\n";
//        return true;
//    }
//
//    $result = TypeTable::add([
//        'ID' => $typeId,
//        'SECTIONS' => 'Y',
//        'IN_RSS' => 'N',
//        'SORT' => 500,
//        'LANG' => [
//            'ru' => [
//                'NAME' => $name,
//                'SECTION_NAME' => 'Разделы',
//                'ELEMENT_NAME' => 'Элементы',
//            ],
//            'en' => [
//                'NAME' => $name,
//                'SECTION_NAME' => 'Sections',
//                'ELEMENT_NAME' => 'Elements',
//            ],
//        ],
//    ]);
//
//    if ($result->isSuccess()) {
//        echo "Тип инфоблоков '$typeId' успешно создан\n";
//        return true;
//    } else {
//        echo "Ошибка создания типа инфоблоков: " . implode(', ', $result->getErrorMessages()) . "\n";
//        return false;
//    }
//}
//
//// ==================== 2. Создание инфоблока ====================
//
///**
// * @throws ArgumentException
// * @throws ObjectPropertyException
// * @throws SystemException
// */
//function createEventsIblock()
//{
//    $iblockCode = 'events';
//    $iblockName = 'Мероприятия';
//
//    // Проверяем, существует ли инфоблок с таким кодом
//    $existingIblock = IblockTable::getList([
//        'filter' => ['=CODE' => $iblockCode],
//        'select' => ['ID'],
//        'limit' => 1,
//    ])->fetch();
//
//    if ($existingIblock) {
//        echo "Инфоблок '$iblockName' уже существует (ID: {$existingIblock['ID']})\n";
//        return $existingIblock['ID'];
//    }
//
//    // Создаем инфоблок
//    $iblock = new CIBlock();
//    $fields = [
//        'NAME' => $iblockName,
//        'CODE' => $iblockCode,
//        'IBLOCK_TYPE_ID' => 'CONTENT',
//        'SITE_ID' => ['s1'], // ID сайта, замените на свой при необходимости
//        'ACTIVE' => 'Y',
//        'SORT' => 500,
//        'GROUP_ID' => [
//            1 => 'R', // Администраторы - чтение
//            2 => 'W', // Все пользователи - запись (для теста)
//        ],
//        'VERSION' => 2, // Используем версию 2 (с отдельными таблицами для свойств)
//        'ELEMENTS_NAME' => 'Мероприятия',
//        'ELEMENT_NAME' => 'Мероприятие',
//        'SECTIONS_NAME' => 'Категории',
//        'SECTION_NAME' => 'Категория',
//        'INDEX_ELEMENT' => 'Y',
//        'INDEX_SECTION' => 'Y',
//        'WORKFLOW' => 'N',
//        'BIZPROC' => 'N',
//        'SECTION_PROPERTY' => 'N',
//        'LIST_PAGE_URL' => '#SITE_DIR#/events/index.php?ID=#IBLOCK_ID#',
//        'DETAIL_PAGE_URL' => '#SITE_DIR#/events/detail.php?ID=#ELEMENT_ID#',
//        'SECTION_PAGE_URL' => '#SITE_DIR#/events/section.php?SECTION_ID=#SECTION_ID#',
//        'CANONICAL_PAGE_URL' => '',
//        'PICTURE' => [],
//        'DESCRIPTION' => 'Инфоблок для управления мероприятиями',
//        'DESCRIPTION_TYPE' => 'text',
//        'RSS_TTL' => 24,
//        'RSS_ACTIVE' => 'N',
//        'RSS_FILE_ACTIVE' => 'N',
//        'RSS_FILE_LIMIT' => null,
//        'RSS_FILE_DAYS' => null,
//        'RSS_YANDEX_ACTIVE' => 'N',
//        'XML_ID' => $iblockCode,
//        'TMP_ID' => null,
//        'FIELDS' => [
//            'SECTION_CODE' => [
//                'IS_REQUIRED' => 'N',
//                'DEFAULT_VALUE' => [
//                    'UNIQUE' => 'Y',
//                    'TRANSLITERATION' => 'Y',
//                    'TRANS_LEN' => 100,
//                    'TRANS_CASE' => 'L',
//                    'TRANS_SPACE' => '-',
//                    'TRANS_OTHER' => '-',
//                    'TRANS_EAT' => 'Y',
//                    'USE_GOOGLE' => 'N',
//                ],
//            ],
//            'ELEMENT_CODE' => [
//                'IS_REQUIRED' => 'N',
//                'DEFAULT_VALUE' => [
//                    'UNIQUE' => 'Y',
//                    'TRANSLITERATION' => 'Y',
//                    'TRANS_LEN' => 100,
//                    'TRANS_CASE' => 'L',
//                    'TRANS_SPACE' => '-',
//                    'TRANS_OTHER' => '-',
//                    'TRANS_EAT' => 'Y',
//                    'USE_GOOGLE' => 'N',
//                ],
//            ],
//        ],
//    ];
//
//    $iblockId = $iblock->Add($fields);
//
//    if ($iblockId) {
//        echo "Инфоблок '$iblockName' успешно создан (ID: $iblockId)\n";
//    } else {
//        echo "Ошибка создания инфоблока: " . $iblock->LAST_ERROR . "\n";
//        return false;
//    }
//
//    // ==================== 3. Создание свойств элементов ====================
//
//    $properties = [
//        [
//            'CODE' => 'DATE_START',
//            'NAME' => 'Дата начала',
//            'PROPERTY_TYPE' => 'S', // Строка (для даты используем S с настройками)
//            'USER_TYPE' => 'DateTime', // Пользовательский тип "Дата/время"
//            'IS_REQUIRED' => 'Y',
//            'DEFAULT_VALUE' => '',
//            'SORT' => 100,
//        ],
//        [
//            'CODE' => 'DATE_END',
//            'NAME' => 'Дата окончания',
//            'PROPERTY_TYPE' => 'S',
//            'USER_TYPE' => 'DateTime',
//            'IS_REQUIRED' => 'N',
//            'DEFAULT_VALUE' => '',
//            'SORT' => 200,
//        ],
//        [
//            'CODE' => 'LOCATION',
//            'NAME' => 'Место проведения',
//            'PROPERTY_TYPE' => 'S', // Строка
//            'IS_REQUIRED' => 'Y',
//            'DEFAULT_VALUE' => '',
//            'SORT' => 300,
//        ],
//        [
//            'CODE' => 'PRICE',
//            'NAME' => 'Стоимость',
//            'PROPERTY_TYPE' => 'N', // Число
//            'IS_REQUIRED' => 'N',
//            'DEFAULT_VALUE' => '',
//            'SORT' => 400,
//        ],
//        [
//            'CODE' => 'NEED_REGISTRATION',
//            'NAME' => 'Требуется регистрация',
//            'PROPERTY_TYPE' => 'L', // Список
//            'IS_REQUIRED' => 'Y',
//            'SORT' => 500,
//            'VALUES' => [
//                ['VALUE' => 'Да', 'DEF' => 'N', 'SORT' => 100, 'XML_ID' => 'Y'],
//                ['VALUE' => 'Нет', 'DEF' => 'Y', 'SORT' => 200, 'XML_ID' => 'N'],
//            ],
//        ],
//        [
//            'CODE' => 'REGISTRATION_URL',
//            'NAME' => 'Ссылка на регистрацию',
//            'PROPERTY_TYPE' => 'S', // Строка
//            'IS_REQUIRED' => 'N',
//            'DEFAULT_VALUE' => '',
//            'SORT' => 600,
//        ],
//    ];
//
//    foreach ($properties as $propData) {
//        // Проверяем, существует ли уже такое свойство
//        $existingProp = PropertyTable::getList([
//            'filter' => [
//                '=IBLOCK_ID' => $iblockId,
//                '=CODE' => $propData['CODE'],
//            ],
//            'limit' => 1,
//        ])->fetch();
//
//        if ($existingProp) {
//            echo "Свойство '{$propData['NAME']}' (CODE: {$propData['CODE']}) уже существует\n";
//            continue;
//        }
//
//        // Подготовка данных для свойства
//        $property = new CIBlockProperty();
//        $propFields = [
//            'IBLOCK_ID' => $iblockId,
//            'NAME' => $propData['NAME'],
//            'CODE' => $propData['CODE'],
//            'PROPERTY_TYPE' => $propData['PROPERTY_TYPE'],
//            'SORT' => $propData['SORT'],
//            'ACTIVE' => 'Y',
//            'MULTIPLE' => 'N',
//            'WITH_DESCRIPTION' => 'N',
//            'SEARCHABLE' => 'N',
//            'FILTRABLE' => 'Y',
//            'IS_REQUIRED' => $propData['IS_REQUIRED'] === 'Y' ? 'Y' : 'N',
//        ];
//
//        // Добавляем пользовательский тип для дат
//        if (isset($propData['USER_TYPE'])) {
//            $propFields['USER_TYPE'] = $propData['USER_TYPE'];
//        }
//
//        // Добавляем значения для списка
//        if ($propData['PROPERTY_TYPE'] === 'L' && isset($propData['VALUES'])) {
//            $propFields['VALUES'] = $propData['VALUES'];
//        }
//
//        $propId = $property->Add($propFields);
//
//        if ($propId) {
//            echo "Свойство '{$propData['NAME']}' успешно создано (ID: $propId)\n";
//        } else {
//            echo "Ошибка создания свойства '{$propData['NAME']}': " . $property->LAST_ERROR . "\n";
//        }
//    }
//
//    return $iblockId;
//}
//
//// ==================== 4. Добавление тестовых мероприятий ====================
//
//function createTestEvents($iblockId): bool
//{
//    // Проверяем, есть ли уже элементы в инфоблоке
//    $existingElements = CIBlockElement::GetList(
//        ['ID' => 'ASC'],
//        ['IBLOCK_ID' => $iblockId],
//        false,
//        ['nTopCount' => 1],
//        ['ID']
//    );
//
//    if ($existingElements->SelectedRowsCount() > 0) {
//        echo "Тестовые элементы уже существуют в инфоблоке. Пропускаем создание.\n";
//        return true;
//    }
//
//    // Создаем категории (разделы)
//    $sections = [
//        ['NAME' => 'Конференции', 'CODE' => 'conferences', 'SORT' => 100],
//        ['NAME' => 'Семинары', 'CODE' => 'seminars', 'SORT' => 200],
//        ['NAME' => 'Выставки', 'CODE' => 'exhibitions', 'SORT' => 300],
//        ['NAME' => 'Мастер-классы', 'CODE' => 'master-classes', 'SORT' => 400],
//        ['NAME' => 'Деловые завтраки', 'CODE' => 'business-breakfasts', 'SORT' => 500],
//    ];
//
//    $sectionIds = [];
//    $section = new CIBlockSection();
//
//    foreach ($sections as $sectionData) {
//        // Проверяем, существует ли раздел
//        $existingSection = CIBlockSection::GetList(
//            [],
//            ['IBLOCK_ID' => $iblockId, 'CODE' => $sectionData['CODE']],
//            false,
//            ['ID']
//        )->Fetch();
//
//        if ($existingSection) {
//            $sectionIds[$sectionData['CODE']] = $existingSection['ID'];
//            echo "Раздел '{$sectionData['NAME']}' уже существует (ID: {$existingSection['ID']})\n";
//            continue;
//        }
//
//        $fields = [
//            'IBLOCK_ID' => $iblockId,
//            'NAME' => $sectionData['NAME'],
//            'CODE' => $sectionData['CODE'],
//            'SORT' => $sectionData['SORT'],
//            'ACTIVE' => 'Y',
//        ];
//
//        $sectionId = $section->Add($fields);
//        if ($sectionId) {
//            $sectionIds[$sectionData['CODE']] = $sectionId;
//            echo "Раздел '{$sectionData['NAME']}' создан (ID: $sectionId)\n";
//        } else {
//            echo "Ошибка создания раздела '{$sectionData['NAME']}': " . $section->LAST_ERROR . "\n";
//        }
//    }
//
//    // Создаем тестовые мероприятия
//    $events = [
//        [
//            'NAME' => 'IT-конференция 2026: Новые горизонты',
//            'CODE' => 'it-conference-2026',
//            'SECTION' => 'conferences',
//            'DATE_START' => '2026-05-15 10:00:00',
//            'DATE_END' => '2026-05-17 18:00:00',
//            'LOCATION' => 'Москва, Крокус Экспо, павильон 1',
//            'PRICE' => 15000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://it-conf-2026.ru/register',
//        ],
//        [
//            'NAME' => 'Семинар по цифровому маркетингу',
//            'CODE' => 'digital-marketing-seminar',
//            'SECTION' => 'seminars',
//            'DATE_START' => '2026-06-10 14:00:00',
//            'DATE_END' => '2026-06-10 18:00:00',
//            'LOCATION' => 'Москва, ул. Тверская, 18, офис 507',
//            'PRICE' => 5000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://digital-seminar.ru',
//        ],
//        [
//            'NAME' => 'Выставка инновационных технологий',
//            'CODE' => 'innovation-exhibition-2026',
//            'SECTION' => 'exhibitions',
//            'DATE_START' => '2026-07-01 09:00:00',
//            'DATE_END' => '2026-07-03 20:00:00',
//            'LOCATION' => 'Санкт-Петербург, Экспофорум',
//            'PRICE' => 0,
//            'NEED_REGISTRATION' => 'N',
//            'REGISTRATION_URL' => '',
//        ],
//        [
//            'NAME' => 'Мастер-класс по управлению проектами',
//            'CODE' => 'project-management-masterclass',
//            'SECTION' => 'master-classes',
//            'DATE_START' => '2026-08-20 11:00:00',
//            'DATE_END' => '2026-08-20 16:00:00',
//            'LOCATION' => 'Москва, Digital October, зал 3',
//            'PRICE' => 8000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://pm-masterclass.ru',
//        ],
//        [
//            'NAME' => 'Деловой завтрак с инвесторами',
//            'CODE' => 'investor-breakfast',
//            'SECTION' => 'business-breakfasts',
//            'DATE_START' => '2026-09-05 08:30:00',
//            'DATE_END' => '2026-09-05 11:00:00',
//            'LOCATION' => 'Москва, The Ritz-Carlton, ресторан O2',
//            'PRICE' => 12000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://investor-breakfast.ru',
//        ],
//        [
//            'NAME' => 'Конференция по искусственному интеллекту AI Day',
//            'CODE' => 'ai-day-2026',
//            'SECTION' => 'conferences',
//            'DATE_START' => '2026-10-12 10:00:00',
//            'DATE_END' => '2026-10-13 18:00:00',
//            'LOCATION' => 'Казань, IT-парк, зал ',
//            'PRICE' => 20000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://aiday2026.ru',
//        ],
//        [
//            'NAME' => 'Семинар по командообразованию',
//            'CODE' => 'team-building-seminar',
//            'SECTION' => 'seminars',
//            'DATE_START' => '2026-11-01 10:00:00',
//            'DATE_END' => '2026-11-01 17:00:00',
//            'LOCATION' => 'Москва, БЦ "White Stone", конференц-зал',
//            'PRICE' => 6000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://team-building-seminar.ru',
//        ],
//        [
//            'NAME' => 'Выставка стартапов',
//            'CODE' => 'startup-exhibition-2026',
//            'SECTION' => 'exhibitions',
//            'DATE_START' => '2026-12-01 10:00:00',
//            'DATE_END' => '2026-12-02 19:00:00',
//            'LOCATION' => 'Екатеринбург, Экспо-центр, павильон 2',
//            'PRICE' => 0,
//            'NEED_REGISTRATION' => 'N',
//            'REGISTRATION_URL' => '',
//        ],
//        [
//            'NAME' => 'Мастер-класс по Figma для дизайнеров',
//            'CODE' => 'figma-masterclass',
//            'SECTION' => 'master-classes',
//            'DATE_START' => '2027-01-15 10:00:00',
//            'DATE_END' => '2027-01-15 14:00:00',
//            'LOCATION' => 'Москва, Design Factory, ул. Мясницкая, 13',
//            'PRICE' => 4000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://figma-masterclass.ru',
//        ],
//        [
//            'NAME' => 'Новогодний корпоратив',
//            'CODE' => 'new-year-party-2026',
//            'SECTION' => 'business-breakfasts',
//            'DATE_START' => '2026-12-20 19:00:00',
//            'DATE_END' => '2026-12-20 23:59:00',
//            'LOCATION' => 'Москва, БЦ "Федерация", зал 71 этажа',
//            'PRICE' => 25000,
//            'NEED_REGISTRATION' => 'Y',
//            'REGISTRATION_URL' => 'https://ny-party.ru',
//        ],
//    ];
//
//    $element = new CIBlockElement();
//    $count = 0;
//
//    foreach ($events as $eventData) {
//        // Проверяем, существует ли элемент с таким CODE
//        $existingElement = CIBlockElement::GetList(
//            [],
//            ['IBLOCK_ID' => $iblockId, 'CODE' => $eventData['CODE']],
//            false,
//            ['nTopCount' => 1],
//            ['ID']
//        )->Fetch();
//
//        if ($existingElement) {
//            echo "Элемент '{$eventData['NAME']}' уже существует (ID: {$existingElement['ID']})\n";
//            continue;
//        }
//
//        // Подготавливаем значения свойств
//        $propertyValues = [];
//
//        // Дата начала
//        $propertyValues['DATE_START'] = ConvertTimeStamp(MakeTimeStamp($eventData['DATE_START']), 'FULL');
//
//        // Дата окончания
//        if (!empty($eventData['DATE_END'])) {
//            $propertyValues['DATE_END'] = ConvertTimeStamp(MakeTimeStamp($eventData['DATE_END']), 'FULL');
//        }
//
//        // Место проведения
//        $propertyValues['LOCATION'] = $eventData['LOCATION'];
//
//        // Стоимость
//        if ($eventData['PRICE'] > 0) {
//            $propertyValues['PRICE'] = $eventData['PRICE'];
//        }
//
//        // Требуется регистрация (значение "Да" или "Нет")
//        $propertyValues['NEED_REGISTRATION'] = $eventData['NEED_REGISTRATION'] === 'Y' ? 'Y' : 'N';
//
//        // Ссылка на регистрацию
//        if (!empty($eventData['REGISTRATION_URL'])) {
//            $propertyValues['REGISTRATION_URL'] = $eventData['REGISTRATION_URL'];
//        }
//
//        $fields = [
//            'IBLOCK_ID' => $iblockId,
//            'NAME' => $eventData['NAME'],
//            'CODE' => $eventData['CODE'],
//            'ACTIVE' => 'Y',
//            'SORT' => 500 + $count * 10,
//            'DATE_ACTIVE_FROM' => ConvertTimeStamp(MakeTimeStamp($eventData['DATE_START']), 'FULL'),
//            'PREVIEW_TEXT' => 'Описание мероприятия: ' . $eventData['NAME'],
//            'PREVIEW_TEXT_TYPE' => 'text',
//            'DETAIL_TEXT' => 'Полное описание мероприятия: ' . $eventData['NAME'] . '. Детали и программа будут опубликованы позже.',
//            'DETAIL_TEXT_TYPE' => 'text',
//            'IBLOCK_SECTION_ID' => $sectionIds[$eventData['SECTION']] ?? null,
//            'PROPERTY_VALUES' => $propertyValues,
//        ];
//
//        $elementId = $element->Add($fields);
//
//        if ($elementId) {
//            $count++;
//            echo "Мероприятие '{$eventData['NAME']}' создано (ID: $elementId)\n";
//        } else {
//            echo "Ошибка создания мероприятия '{$eventData['NAME']}': " . $element->LAST_ERROR . "\n";
//        }
//    }
//
//    echo "\nСоздано $count новых мероприятий\n";
//    return true;
//}
//
//// ==================== Выполнение скрипта ====================
//
//echo "=== Начинаем создание инфоблока «Мероприятия» ===\n\n";
//
//// Шаг 1: Создание типа инфоблоков
//echo "--- Шаг 1: Создание типа инфоблоков ---\n";
//try {
//    if (createIblockType()) {
//        echo "Тип инфоблоков создан/проверен\n\n";
//    } else {
//        echo "Ошибка при создании типа инфоблоков. Скрипт остановлен.\n";
//        die();
//    }
//} catch (ObjectPropertyException|ArgumentException|SystemException|Exception $e) {
//    echo "Ошибка при создании типа инфоблоков. Скрипт остановлен.\n";
//    die();
//}
//
//// Шаг 2: Создание инфоблока и свойств
//echo "--- Шаг 2: Создание инфоблока и свойств ---\n";
//try {
//    $iblockId = createEventsIblock();
//} catch (ObjectPropertyException|ArgumentException|SystemException $e) {
//    echo "Ошибка при создании инфоблока и свойств. Скрипт остановлен.\n";
//    die();
//}
//
//if (!$iblockId) {
//    echo "Ошибка при создании инфоблока. Скрипт остановлен.\n";
//    die();
//}
//
//echo "\n--- Шаг 3: Добавление тестовых мероприятий ---\n";
//createTestEvents($iblockId);
//
//echo "\n=== Скрипт успешно завершен ===\n";
//echo "ID созданного инфоблока: $iblockId\n";