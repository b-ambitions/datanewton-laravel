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

class CorporateActionService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить корпоративные действия из ФедРесурса
     */
    public function get(
        ?string $inn = null,
        ?string $ogrn = null,
        array $filters = [],
        int $limit = 100,
        int $offset = 0
    ): array {
        $params = array_merge($filters, [
            'limit' => $limit,
            'offset' => $offset,
        ]);

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        return $this->client->get('/v1/corporateActions', $params);
    }

    /**
     * Поиск по типу сообщения
     */
    public function searchByType(
        string $type,
        ?string $inn = null,
        ?string $ogrn = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->get($inn, $ogrn, ['type' => $type], $limit, $offset);
    }

    /**
     * Поиск по группе
     */
    public function searchByGroup(
        string $group,
        ?string $inn = null,
        ?string $ogrn = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->get($inn, $ogrn, ['group' => $group], $limit, $offset);
    }

    /**
     * Получить изменения капитала
     */
    public function getCapitalChanges(
        ?string $inn = null,
        ?string $ogrn = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->searchByGroup('CapitalChange', $inn, $ogrn, $limit, $offset);
    }

    /**
     * Получить действия с реестром
     */
    public function getRegisterActions(
        ?string $inn = null,
        ?string $ogrn = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->searchByGroup('RegisterAction', $inn, $ogrn, $limit, $offset);
    }

    /**
     * Поиск по периоду
     */
    public function searchByPeriod(
        string $dateFrom,
        string $dateTo,
        ?string $inn = null,
        ?string $ogrn = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->get($inn, $ogrn, [
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ], $limit, $offset);
    }
}