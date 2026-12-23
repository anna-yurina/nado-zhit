<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 * @var array $arParams
 */

// Подключаем стили
$this->addExternalCss($this->GetFolder() . '/style.css');

// Подключаем скрипты
$this->addExternalJs($this->GetFolder() . '/script.js');
?>

<?php if (!empty($arResult['ITEMS'])): ?>

    <?php if (!empty($arResult['SECTION'])): ?>
        <div class="events-section-header">
            <h2><?= htmlspecialcharsbx($arResult['SECTION']['NAME']) ?></h2>
            <?php if (!empty($arResult['SECTION']['DESCRIPTION'])): ?>
                <p class="section-description"><?= htmlspecialcharsbx($arResult['SECTION']['DESCRIPTION']) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="events-list">
        <?php foreach ($arResult['ITEMS'] as $item): ?>
            <div class="event-item" data-id="<?= $item['ID'] ?>">
            <script>
                console.log(<?php $item['ID'] ?>);
            </script>
                <!-- Картинка -->
                <?php if (!empty($item['PREVIEW_PICTURE'])):
                    $img = CFile::ResizeImageGet(
                        $item['PREVIEW_PICTURE'],
                        ['width' => 300, 'height' => 200],
                        BX_RESIZE_IMAGE_PROPORTIONAL,
                        true
                    );
                    ?>
                    <div class="event-image">
                        <img src="<?= $img['src'] ?>" alt="<?= htmlspecialcharsbx($item['NAME']) ?>">
                    </div>
                <?php endif; ?>

                <div class="event-content">
                    <!-- Название -->
                    <h3 class="event-title">
                        <a href="<?= $item['DETAIL_URL'] ?>">
                            <?= htmlspecialcharsbx($item['NAME']) ?>
                        </a>
                    </h3>

                    <!-- Дата и время -->
                    <div class="event-datetime">
                        <span class="event-date-start">
                            <svg class="icon" width="16" height="16" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/>
                            </svg>
                            <?= FormatDate('j F Y, H:i', MakeTimeStamp($item['DATE_START'])) ?>
                        </span>

                        <?php if (!empty($item['DATE_END'])): ?>
                            <span class="event-date-end">
                                — <?= FormatDate('j F Y, H:i', MakeTimeStamp($item['DATE_END'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Место проведения -->
                    <?php if (!empty($item['PROPERTY_LOCATION_VALUE'])): ?>
                        <div class="event-location">
                            <svg class="icon" width="16" height="16" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                            <?= htmlspecialcharsbx($item['PROPERTY_LOCATION_VALUE']) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Описание -->
                    <?php if (!empty($item['PREVIEW_TEXT'])): ?>
                        <div class="event-description">
                            <?= htmlspecialcharsbx($item['PREVIEW_TEXT']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="event-footer">
                        <!-- Стоимость -->
                        <div class="event-price">
                            <?= htmlspecialcharsbx($item['PRICE']) ?>
                        </div>

                        <!-- Регистрация -->
                        <?php if ($item['NEED_REGISTRATION']): ?>
                            <div class="event-registration">
                                <?php if (!empty($item['REGISTRATION_URL'])): ?>
                                    <a href="<?= htmlspecialcharsbx($item['REGISTRATION_URL']) ?>"
                                       target="_blank"
                                       class="btn btn-register">
                                        Зарегистрироваться
                                    </a>
                                <?php else: ?>
                                    <span class="badge badge-registration">Требуется регистрация</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($arResult['COUNT']) && $arResult['COUNT'] < $arResult['ELEMENTS_COUNT']): ?>
        <div class="events-count">
            Показано: <?= $arResult['COUNT'] ?> из <?= $arResult['ELEMENTS_COUNT'] ?>
        </div>
    <?php endif; ?>

<?php else: ?>
    <div class="events-empty">
        <p>В данной категории нет активных мероприятий</p>
    </div>
<?php endif; ?>