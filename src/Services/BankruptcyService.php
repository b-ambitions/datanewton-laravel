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

class BankruptcyService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить признаки банкротства
     */
    public function get(
        ?string $inn = null,
        ?string $ogrn = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        $params = [
            'limit' => $limit,
            'offset' => $offset,
        ];

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        return $this->client->get('/v1/bankruptcy', $params);
    }

    /**
     * Проверить наличие признаков банкротства
     */
    public function hasBankruptcySigns(?string $inn = null, ?string $ogrn = null): bool
    {
        $data = $this->get($inn, $ogrn, 1, 0);
        return ($data['total'] ?? 0) > 0;
    }

    /**
     * Получить последнее сообщение о банкротстве
     */
    public function getLatest(?string $inn = null, ?string $ogrn = null): ?array
    {
        $data = $this->get($inn, $ogrn, 1, 0);
        return $data['data'][0] ?? null;
    }
}