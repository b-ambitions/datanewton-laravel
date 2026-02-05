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

class LeaseService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить данные о договорах лизинга
     *
     * @param array $params Параметры фильтрации
     * @param int $limit Лимит записей
     * @param int $offset Смещение
     * @return array
     */
    public function search(array $params = [], int $limit = 100, int $offset = 0): array
    {
        return $this->client->post('/v1/leases', $params, [
            'limit' => $limit,
            'offset' => $offset,
        ]);
    }

    /**
     * Получить активные договоры лизинга
     */
    public function getActive(
        ?string $leaseStartFrom = null,
        ?string $leaseStartTo = null,
        array $classifierCodes = [],
        int $limit = 100,
        int $offset = 0
    ): array {
        $params = ['only_active' => true];

        if ($leaseStartFrom) {
            $params['lease_start_from'] = $leaseStartFrom;
        }

        if ($leaseStartTo) {
            $params['lease_start_to'] = $leaseStartTo;
        }

        if (!empty($classifierCodes)) {
            $params['classifier_codes'] = $classifierCodes;
        }

        return $this->search($params, $limit, $offset);
    }

    /**
     * Поиск по ключевым словам
     */
    public function searchByText(
        string $searchText,
        bool $onlyActive = true,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->search([
            'search_text' => $searchText,
            'only_active' => $onlyActive,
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
}