<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
$this->setFrameMode(true);
\CJSCore::Init(['ajax']);
?>
<section class="technogr-calculator" aria-label="Арифметический калькулятор">
    <form class="technogr-calculator__form" method="post">
        <label>
            Первое число
            <input name="first" type="text" inputmode="decimal" placeholder="Например, 12,5" required autocomplete="off">
        </label>
        <label>
            Операция
            <select name="operation">
                <option value="add">+ Сложение</option>
                <option value="subtract">− Вычитание</option>
                <option value="multiply">× Умножение</option>
                <option value="divide">÷ Деление</option>
            </select>
        </label>
        <label>
            Второе число
            <input name="second" type="text" inputmode="decimal" placeholder="Например, 2" required autocomplete="off">
        </label>
        <div class="technogr-calculator__actions">
            <button type="submit">Вычислить</button>
            <button type="reset">Очистить</button>
        </div>
        <output class="technogr-calculator__result" aria-live="polite" aria-atomic="true">Результат появится здесь</output>
    </form>
    <noscript>Для работы калькулятора включите JavaScript в браузере.</noscript>
</section>
