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

class FilterService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Предпросмотр по фильтрам (до 20 компаний)
     */
    public function preview(array $filters): array
    {
        return $this->client->post('/v1/filtersPreview', $filters);
    }

    /**
     * Получить данные контрагентов по фильтрам
     */
    public function search(array $filters, int $limit = 100, int $offset = 0): array
    {
        return $this->client->post('/v1/batchCardsByFilters', $filters, [
            'limit' => $limit,
            'offset' => $offset,
        ]);
    }

    /**
     * Поиск по ОКВЭД
     */
    public function searchByOkveds(
        array $okveds,
        bool $onlyActive = true,
        bool $onlyMainOkveds = true,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'okveds' => $okveds,
            'only_active' => $onlyActive,
            'only_main_okveds' => $onlyMainOkveds,
        ], $limit, $offset);
    }

    /**
     * Поиск по регионам
     */
    public function searchByRegions(
        array $regionCodes,
        bool $onlyActive = true,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'region_codes' => $regionCodes,
            'only_active' => $onlyActive,
        ], $limit, $offset);
    }

    /**
     * Поиск по выручке
     */
    public function searchByIncome(
        ?float $incomeFrom = null,
        ?float $incomeTo = null,
        bool $onlyActive = true,
        int $financeReportYear = 0,
        int $limit = 100,
        int $offset = 0
    ): array {
        $filters = [
            'only_active' => $onlyActive,
            'finance_report_year' => $financeReportYear,
        ];

        if ($incomeFrom !== null) {
            $filters['income_from'] = $incomeFrom;
        }

        if ($incomeTo !== null) {
            $filters['income_to'] = $incomeTo;
        }

        return $this->search($filters, $limit, $offset);
    }

    /**
     * Поиск по вакансиям
     */
    public function searchByVacancies(
        array $vacancyParams,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'vacancies' => $vacancyParams,
        ], $limit, $offset);
    }

    /**
     * Поиск по лизингам
     */
    public function searchByLeases(
        array $leaseParams,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'leases' => $leaseParams,
        ], $limit, $offset);
    }

    /**
     * Поиск по контрактам
     */
    public function searchByContracts(
        array $contractParams,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'contracts' => $contractParams,
        ], $limit, $offset);
    }

    /**
     * Поиск МСП
     */
    public function searchMsp(
        array $mspCategories = ['1', '2', '3'],
        bool $onlyActive = true,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'msp_categories' => $mspCategories,
            'only_active' => $onlyActive,
        ], $limit, $offset);
    }

    /**
     * Поиск с контактами
     */
    public function searchWithContacts(
        bool $withPhones = false,
        bool $withEmails = false,
        bool $withWebsites = false,
        string $operator = 'OR',
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'only_with_phones' => $withPhones,
            'only_with_emails' => $withEmails,
            'only_with_websites' => $withWebsites,
            'contact_conditions_operator' => $operator,
        ], $limit, $offset);
    }
}