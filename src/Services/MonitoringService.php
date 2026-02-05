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

class MonitoringService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить изменения по списку контрагентов
     *
     * @param array<string> $ogrns Список ОГРН (до 500)
     * @param string $startDate Дата начала мониторинга (YYYY-MM-DD)
     * @param bool $includeHistory Включить историю изменений
     * @param array $paramTypes Параметры мониторинга
     * @return array
     */
    public function getChanges(
        array $ogrns,
        string $startDate,
        bool $includeHistory = false,
        array $paramTypes = ['ALL']
    ): array {
        if (count($ogrns) > 500) {
            throw new \InvalidArgumentException('Maximum 500 OGRNs allowed');
        }

        return $this->client->post('/v1/batchChanges', [
            'ogrns' => $ogrns,
            'start_date' => $startDate,
            'include_history' => $includeHistory,
            'param_types' => $paramTypes,
        ]);
    }

    /**
     * Мониторинг статуса компаний
     */
    public function monitorStatus(array $ogrns, string $startDate): array
    {
        return $this->getChanges($ogrns, $startDate, false, ['EGR_STATUS']);
    }

    /**
     * Мониторинг руководителей
     */
    public function monitorManagers(array $ogrns, string $startDate, bool $includeHistory = false): array
    {
        return $this->getChanges($ogrns, $startDate, $includeHistory, ['MANAGERS']);
    }

    /**
     * Мониторинг участников
     */
    public function monitorOwners(array $ogrns, string $startDate, bool $includeHistory = false): array
    {
        return $this->getChanges($ogrns, $startDate, $includeHistory, ['OWNERS']);
    }

    /**
     * Мониторинг адреса
     */
    public function monitorAddress(array $ogrns, string $startDate, bool $includeHistory = false): array
    {
        return $this->getChanges($ogrns, $startDate, $includeHistory, ['REG_ADDRESS']);
    }

    /**
     * Мониторинг МСП
     */
    public function monitorMsp(array $ogrns, string $startDate): array
    {
        return $this->getChanges($ogrns, $startDate, false, ['MSP_STATUS', 'MSP_CATEGORY']);
    }

    /**
     * Мониторинг отчетности
     */
    public function monitorReports(array $ogrns, string $startDate): array
    {
        return $this->getChanges($ogrns, $startDate, false, ['REPORT']);
    }

    /**
     * Мониторинг банкротства
     */
    public function monitorBankruptcy(array $ogrns, string $startDate): array
    {
        return $this->getChanges($ogrns, $startDate, false, ['BANKRUPTCY']);
    }
}