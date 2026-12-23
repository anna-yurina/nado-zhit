<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;

class TechnogrCalculatorAjaxController extends Controller
{
    public function configureActions()
    {
        return [
            'calculate' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\Csrf(),
                ],
            ],
        ];
    }

    public function calculateAction($first = null, $second = null, $operation = null)
    {
        try {
            $first = $this->parseNumber($first);
            $second = $this->parseNumber($second);
            switch ($operation) {
                case 'add':
                    $result = $first + $second;
                    break;
                case 'subtract':
                    $result = $first - $second;
                    break;
                case 'multiply':
                    $result = $first * $second;
                    break;
                case 'divide':
                    if ($second == 0.0) {
                        throw new InvalidArgumentException('На ноль делить нельзя.');
                    }
                    $result = $first / $second;
                    break;
                default:
                    throw new InvalidArgumentException('Выберите операцию.');
            }
            if (!is_finite($result)) {
                throw new InvalidArgumentException('Результат слишком большой.');
            }
            // Fifteen significant digits hide floating-point noise (0.1 + 0.2).
            return [
                'result' => str_replace('.', ',', sprintf('%.15g', $result == 0.0 ? 0.0 : $result)),
            ];
        } catch (InvalidArgumentException $exception) {
            $this->addError(new Error($exception->getMessage(), 'CALCULATION_ERROR'));
            return null;
        }
    }

    private function parseNumber($value)
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException('Введите корректные числа.');
        }
        $normalized = str_replace(',', '.', trim($value));
        if (!preg_match('/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)$/D', $normalized)) {
            throw new InvalidArgumentException('Введите корректные числа. Дробную часть можно отделить точкой или запятой.');
        }
        $number = (float) $normalized;
        if (!is_finite($number)) {
            throw new InvalidArgumentException('Число слишком большое.');
        }
        return $number;
    }
}
