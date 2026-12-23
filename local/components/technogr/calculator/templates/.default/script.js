(function () {
    'use strict';
    function initialize() {
        document.querySelectorAll('.technogr-calculator__form').forEach(function (form) {
            if (form.dataset.calculatorReady) { return; }
            form.dataset.calculatorReady = 'true';
            var output = form.querySelector('output');
            var submit = form.querySelector('[type="submit"]');
            var activeRequest = null;
            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                
                var request = {};
                activeRequest = request;
                submit.disabled = true;
                form.setAttribute('aria-busy', 'true');
                output.classList.remove('technogr-calculator__result--error');
                output.textContent = 'Вычисляем…';
                try {
                    var response = await BX.ajax.runComponentAction('technogr:calculator', 'calculate', {
                        mode: 'ajax',
                        data: {
                            first: form.elements.first.value,
                            second: form.elements.second.value,
                            operation: form.elements.operation.value
                        }
                    });
                    if (activeRequest !== request) { return; }
                    output.textContent = 'Результат: ' + response.data.result;
                } catch (error) {
                    if (activeRequest !== request) { return; }
                    var errors = error && error.errors;
                    output.textContent = errors && errors.length && errors[0].message
                        ? errors[0].message : 'Не удалось выполнить расчёт. Попробуйте ещё раз.';
                    output.classList.add('technogr-calculator__result--error');
                } finally {
                    if (activeRequest === request) {
                        activeRequest = null;
                        submit.disabled = false;
                        form.removeAttribute('aria-busy');
                    }
                }
            });
            form.addEventListener('reset', function () {
                activeRequest = null;
                submit.disabled = false;
                form.removeAttribute('aria-busy');
                output.textContent = 'Результат появится здесь';
                output.classList.remove('technogr-calculator__result--error');
            });
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else { initialize(); }
    if (window.BX && typeof window.BX.addCustomEvent === 'function') {
        window.BX.addCustomEvent('onAjaxSuccess', initialize);
        window.BX.addCustomEvent('onFrameDataReceived', initialize);
    }
}());
