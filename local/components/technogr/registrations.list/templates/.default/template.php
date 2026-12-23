<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 * @var array $arParams
 */

// Текущие значения фильтров
$currentEventId = (int)($_GET['EVENT_ID'] ?? 0);
$currentSearch = htmlspecialcharsbx($_GET['q'] ?? '');
?>

<div class="registrations-container">
    <h2>Зарегистрированные участники</h2>

    <!-- ===== ФОРМА ФИЛЬТРАЦИИ ===== -->
    <form class="registrations-filter" method="GET" action="">
        <div class="filter-row">
            <!-- Фильтр по мероприятию -->
            <div class="filter-group">
                <label for="event-filter">Мероприятие:</label>
                <select name="EVENT_ID" id="event-filter" class="filter-select">
                    <option value="0">Все мероприятия</option>
                    <?php foreach ($arResult['EVENTS'] as $eventId => $eventName): ?>
                        <option value="<?= $eventId ?>" <?= $currentEventId == $eventId ? 'selected' : '' ?>>
                            <?= htmlspecialcharsbx($eventName) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Поиск -->
            <div class="filter-group">
                <label for="search-input">Поиск:</label>
                <input type="text"
                       name="q"
                       id="search-input"
                       class="filter-input"
                       placeholder="ФИО или Email..."
                       value="<?= $currentSearch ?>">
            </div>

            <!-- Кнопки -->
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Найти</button>
                <a href="<?= strtok($_SERVER['REQUEST_URI'], '?') ?>" class="btn btn-secondary">Сбросить</a>
            </div>
        </div>
    </form>

    <!-- ===== СПИСОК ЗАПИСЕЙ ===== -->
    <?php if (!empty($arResult['ITEMS'])): ?>
        <div class="registrations-count">
            Найдено записей: <?= $arResult['COUNT'] ?>
        </div>

        <table class="registrations-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Мероприятие</th>
                <th>ФИО</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Город</th>
                <th>Дата регистрации</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($arResult['ITEMS'] as $item): ?>
                <tr>
                    <td><?= $item['ID'] ?></td>
                    <td><?= htmlspecialcharsbx($item['UF_EVENT_NAME'] ?? '') ?></td>
                    <td><?= htmlspecialcharsbx($item['UF_NAME'] ?? '') ?></td>
                    <td><?= htmlspecialcharsbx($item['UF_EMAIL'] ?? '') ?></td>
                    <td><?= htmlspecialcharsbx($item['UF_PHONE'] ?? '') ?></td>
                    <td><?= htmlspecialcharsbx($item['UF_CITY'] ?? '') ?></td>
                    <td><?= htmlspecialcharsbx($item['UF_REGISTRATION_DATE_FORMATTED'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <!-- ===== ПАГИНАЦИЯ ===== -->
        <?php if ($arResult['NAV'] && $arResult['NAV']->getPageCount() > 1): ?>
            <div class="registrations-pagination">
                <?php
                $APPLICATION->IncludeComponent(
                    "bitrix:main.pagenavigation",
                    "",
                    [
                        "NAV_OBJECT" => $arResult['NAV'],
                        "SEF_MODE" => "N",
                        "SHOW_ALWAYS" => "N",
                    ],
                    false
                );
                ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="registrations-empty">
            <p>По вашему запросу ничего не найдено</p>
        </div>
    <?php endif; ?>
</div>