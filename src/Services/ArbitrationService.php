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

class ArbitrationService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить арбитражные дела контрагента
     *
     * @param string|null $inn ИНН
     * @param string|null $ogrn ОГРН
     * @param array $filters Фильтры
     * @param int $limit Лимит
     * @param int $offset Смещение
     * @param bool $needDocument Включить документы
     * @return array
     */
    public function getCases(
        ?string $inn = null,
        ?string $ogrn = null,
        array $filters = [],
        int $limit = 100,
        int $offset = 0,
        bool $needDocument = false
    ): array {
        $params = [];

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        $params = array_merge($params, $filters);

        return $this->client->get('/v1/arbitration-cases', array_merge($params, [
            'limit' => $limit,
            'offset' => $offset,
            'need_document' => $needDocument,
        ]));
    }

    /**
     * Получить дела по фильтрам (batch endpoint)
     */
    public function batchSearch(
        array $filters,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->client->post('/v1/arbitration/batchCases', $filters, [
            'limit' => $limit,
            'offset' => $offset,
        ]);
    }

    /**
     * Поиск дел по роли
     */
    public function getCasesByRole(
        string $inn,
        string $role,
        ?string $status = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        $filters = ['company_role' => $role];

        if ($status) {
            $filters['status'] = $status;
        }

        return $this->getCases($inn, null, $filters, $limit, $offset);
    }

    /**
     * Получить дела как ответчик
     */
    public function getCasesAsRespondent(
        string $inn,
        ?string $status = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->getCasesByRole($inn, 'RESPONDENT', $status, $limit, $offset);
    }

    /**
     * Получить дела как истец
     */
    public function getCasesAsPlaintiff(
        string $inn,
        ?string $status = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->getCasesByRole($inn, 'PLAINTIFF', $status, $limit, $offset);
    }

    /**
     * Поиск по сумме иска
     */
    public function searchBySum(
        ?int $sumFrom = null,
        ?int $sumTo = null,
        array $additionalFilters = [],
        int $limit = 100,
        int $offset = 0
    ): array {
        $filters = $additionalFilters;

        if ($sumFrom !== null) {
            $filters['sum_from'] = $sumFrom;
        }

        if ($sumTo !== null) {
            $filters['sum_to'] = $sumTo;
        }

        return $this->batchSearch($filters, $limit, $offset);
    }

    /**
     * Поиск по периоду
     */
    public function searchByPeriod(
        string $startDateFrom,
        string $startDateTo,
        array $additionalFilters = [],
        int $limit = 100,
        int $offset = 0
    ): array {
        $filters = array_merge($additionalFilters, [
            'start_date_from' => $startDateFrom,
            'start_date_to' => $startDateTo,
        ]);

        return $this->batchSearch($filters, $limit, $offset);
    }
}