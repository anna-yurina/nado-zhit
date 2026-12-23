(function() {
    'use strict';

    // Ждем загрузки DOM
    document.addEventListener('DOMContentLoaded', function() {

        // Получаем элементы
        const eventsList = document.getElementById('events-list');
        if (!eventsList) return;

        const items = eventsList.querySelectorAll('.event-item');
        const checkboxes = document.querySelectorAll('.filter-section-checkbox');
        const allCheckbox = document.querySelector('.filter-all-checkbox');

        if (items.length === 0) return;

        // === ФУНКЦИЯ ФИЛЬТРАЦИИ ===
        function filterEvents() {
            const activeCheckboxes = document.querySelectorAll('.filter-section-checkbox:checked');
            const activeSectionIds = Array.from(activeCheckboxes).map(cb => {
                return parseInt(cb.closest('.filter-checkbox').dataset.sectionId);
            });

            let visibleCount = 0;

            items.forEach(function(item) {
                const sectionId = parseInt(item.dataset.sectionId);

                // Если нет активных чекбоксов - показываем все
                if (activeSectionIds.length === 0) {
                    item.classList.remove('hidden');
                    item.classList.add('visible');
                    visibleCount++;
                    return;
                }

                // Проверяем, принадлежит ли элемент активным разделам
                if (activeSectionIds.includes(sectionId)) {
                    item.classList.remove('hidden');
                    item.classList.add('visible');
                    visibleCount++;
                } else {
                    item.classList.add('hidden');
                    item.classList.remove('visible');
                }
            });

            // Обновляем состояние чекбокса "Все"
            updateAllCheckboxState(activeSectionIds);

            // Обновляем счетчик (опционально)
            updateCounter(visibleCount);
        }

        // === ОБНОВЛЕНИЕ СОСТОЯНИЯ "ВСЕ" ===
        function updateAllCheckboxState(activeSectionIds) {
            if (!allCheckbox) return;

            const totalCheckboxes = document.querySelectorAll('.filter-section-checkbox').length;

            // Если все разделы активны
            if (activeSectionIds.length === totalCheckboxes && totalCheckboxes > 0) {
                allCheckbox.checked = true;
                allCheckbox.indeterminate = false;
            }
            // Если активны некоторые разделы
            else if (activeSectionIds.length > 0) {
                allCheckbox.checked = false;
                allCheckbox.indeterminate = true;
            }
            // Если активных разделов нет
            else {
                allCheckbox.checked = false;
                allCheckbox.indeterminate = false;
            }
        }

        // === ОБНОВЛЕНИЕ СЧЕТЧИКА ===
        function updateCounter(visibleCount) {
            const counterElement = document.querySelector('.events-count');
            if (counterElement) {
                const total = items.length;
                if (visibleCount < total) {
                    counterElement.textContent = 'Показано: ' + visibleCount + ' из ' + total;
                    counterElement.style.display = 'block';
                } else {
                    counterElement.style.display = 'none';
                }
            }
        }

        // === ОБРАБОТЧИКИ СОБЫТИЙ ===

        // 1. Обработка чекбоксов разделов
        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                filterEvents();
            });
        });

        // 2. Обработка чекбокса "Все"
        if (allCheckbox) {
            allCheckbox.addEventListener('change', function() {
                const isChecked = this.checked;

                // Устанавливаем состояние всех чекбоксов
                checkboxes.forEach(function(cb) {
                    cb.checked = isChecked;
                });

                // Снимаем indeterminate
                this.indeterminate = false;

                filterEvents();
            });
        }

        // 3. Обновление при клике на label (для удобства)
        document.querySelectorAll('.filter-checkbox').forEach(function(label) {
            label.addEventListener('click', function(e) {
                // Не обрабатываем клик на сам чекбокс (чтобы избежать двойного срабатывания)
                if (e.target.tagName === 'INPUT') return;

                const checkbox = this.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                    checkbox.dispatchEvent(new Event('change'));
                }
            });
        });

        // === ПЕРВОНАЧАЛЬНАЯ ФИЛЬТРАЦИЯ ===
        // По умолчанию все чекбоксы активны — показываем все элементы
        // Если нужно, чтобы по умолчанию показывались не все, раскомментируйте:
        // filterEvents();

        // Показываем все элементы с анимацией
        items.forEach(function(item) {
            item.classList.add('visible');
        });

        console.log('✅ Фильтр мероприятий инициализирован');
        console.log('📊 Найдено элементов:', items.length);
        console.log('📂 Разделов:', document.querySelectorAll('.filter-section-checkbox').length);

    });
})();