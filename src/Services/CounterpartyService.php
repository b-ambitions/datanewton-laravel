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

class CounterpartyService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить общую информацию о контрагенте
     *
     * @param string|null $inn ИНН организации или ИП
     * @param string|null $ogrn ОГРН или ОГРНИП
     * @param array $filters Дополнительные секции данных
     * @return array
     */
    public function get(
        ?string $inn = null,
        ?string $ogrn = null,
        array $filters = []
    ): array {
        $params = [];

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        if (!empty($filters)) {
            $params['filters'] = $filters;
        }

        return $this->client->get('/v1/counterparty', $params);
    }

    /**
     * Получить информацию с фильтрами
     *
     * @param array $filters Доступные фильтры:
     *  - ROSSTAT_BLOCK: коды Росстата
     *  - ADDRESS_BLOCK: адрес и отметки
     *  - MANAGER_BLOCK: руководители
     *  - OWNER_BLOCK: учредители
     *  - OKVED_BLOCK: виды деятельности
     *  - NEGATIVE_LISTS_BLOCK: негативные списки
     *  - WORKERS_COUNT_BLOCK: численность
     *  - CONTACT_BLOCK: контакты
     */
    public function getWithFilters(
        ?string $inn = null,
        ?string $ogrn = null,
        array $filters = [
            'ROSSTAT_BLOCK',
            'ADDRESS_BLOCK',
            'MANAGER_BLOCK',
            'OWNER_BLOCK',
            'OKVED_BLOCK',
            'NEGATIVE_LISTS_BLOCK',
            'WORKERS_COUNT_BLOCK',
            'CONTACT_BLOCK'
        ]
    ): array {
        return $this->get($inn, $ogrn, $filters);
    }
}