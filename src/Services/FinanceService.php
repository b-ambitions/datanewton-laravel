<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

namespace BAmbitions\Datanewton\Services;

use BAmbitions\Datanewton\Client\DatanewtonClient;

class FinanceService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить финансовые показатели
     *
     * @param string|null $inn ИНН
     * @param string|null $ogrn ОГРН
     * @return array
     */
    public function get(?string $inn = null, ?string $ogrn = null): array
    {
        $params = [];

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        return $this->client->get('/v1/finance', $params);
    }

    /**
     * Получить баланс
     */
    public function getBalance(?string $inn = null, ?string $ogrn = null): ?array
    {
        $data = $this->get($inn, $ogrn);
        return $data['balances'] ?? null;
    }

    /**
     * Получить отчет о финансовых результатах
     */
    public function getFinancialResults(?string $inn = null, ?string $ogrn = null): ?array
    {
        $data = $this->get($inn, $ogrn);
        return $data['fin_results'] ?? null;
    }

    /**
     * Получить отчет о движении денежных средств
     */
    public function getCashFlow(?string $inn = null, ?string $ogrn = null): ?array
    {
        $data = $this->get($inn, $ogrn);
        return $data['money_flow'] ?? null;
    }

    /**
     * Получить выручку за год
     */
    public function getRevenue(?string $inn = null, ?string $ogrn = null, ?int $year = null): ?float
    {
        $finResults = $this->getFinancialResults($inn, $ogrn);

        if (!$finResults || !isset($finResults['indicators'])) {
            return null;
        }

        // Поиск показателя выручки (код 2110)
        foreach ($finResults['indicators'] as $indicator) {
            if (isset($indicator['code']) && $indicator['code'] === '2110') {
                if ($year && isset($indicator['sum'][$year])) {
                    return (float) $indicator['sum'][$year];
                }

                // Возвращаем последний год
                if (isset($indicator['sum']) && is_array($indicator['sum'])) {
                    $years = array_keys($indicator['sum']);
                    $lastYear = max($years);
                    return (float) $indicator['sum'][$lastYear];
                }
            }
        }

        return null;
    }

    /**
     * Получить чистую прибыль за год
     */
    public function getNetIncome(?string $inn = null, ?string $ogrn = null, ?int $year = null): ?float
    {
        $finResults = $this->getFinancialResults($inn, $ogrn);

        if (!$finResults || !isset($finResults['indicators'])) {
            return null;
        }

        // Поиск показателя чистой прибыли (код 2400)
        foreach ($finResults['indicators'] as $indicator) {
            if (isset($indicator['code']) && $indicator['code'] === '2400') {
                if ($year && isset($indicator['sum'][$year])) {
                    return (float) $indicator['sum'][$year];
                }

                if (isset($indicator['sum']) && is_array($indicator['sum'])) {
                    $years = array_keys($indicator['sum']);
                    $lastYear = max($years);
                    return (float) $indicator['sum'][$lastYear];
                }
            }
        }

        return null;
    }
}