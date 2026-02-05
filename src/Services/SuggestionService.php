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

class SuggestionService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить список подсказок контрагентов
     *
     * @param string $searchQuery Поисковое значение (ОГРН/ИНН/наименование)
     * @param string $type Тип: ul - ЮЛ, ip - ИП, all - все
     * @param bool|null $isActive Только действующие контрагенты
     * @return array
     */
    public function search(
        string $searchQuery,
        string $type = 'all',
        ?bool $isActive = null
    ): array {
        $data = [
            'search_query' => $searchQuery,
            'type' => $type,
        ];

        if ($isActive !== null) {
            $data['is_active'] = $isActive;
        }

        return $this->client->post('/v1/suggestions', $data);
    }

    /**
     * Поиск по домену
     *
     * @param string $searchQuery Домен/сайт/email для поиска
     * @param string $type Тип: ul - ЮЛ, ip - ИП, all - все
     * @param bool|null $isActive Только действующие контрагенты
     * @return array
     */
    public function searchByDomain(
        string $searchQuery,
        string $type = 'all',
        ?bool $isActive = null
    ): array {
        $data = [
            'search_query' => $searchQuery,
            'type' => $type,
        ];

        if ($isActive !== null) {
            $data['is_active'] = $isActive;
        }

        return $this->client->post('/v1/ogrnsByDomain', $data);
    }

    /**
     * Поиск по адресу (массовость адреса)
     *
     * @param string $address Адрес
     * @param int $limit Количество записей (максимум 100)
     * @param int $offset Смещение выборки
     * @return array
     */
    public function searchByAddress(
        string $address,
        int $limit = 100,
        int $offset = 0
    ): array {
        return $this->client->post('/v1/ogrnsByAddress', [
            'address' => $address,
            'limit' => min($limit, 100),
            'offset' => max($offset, 0),
        ]);
    }
}