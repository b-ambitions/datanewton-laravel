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

class BlockedAccountService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить информацию о блокировках счетов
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

        return $this->client->get('/v1/blockedBankAccounts', $params);
    }

    /**
     * Проверить наличие блокировок
     */
    public function hasBlockages(?string $inn = null, ?string $ogrn = null): bool
    {
        $data = $this->get($inn, $ogrn);
        return ($data['total_blockages_count'] ?? 0) > 0;
    }

    /**
     * Получить количество блокировок
     */
    public function getBlockagesCount(?string $inn = null, ?string $ogrn = null): int
    {
        $data = $this->get($inn, $ogrn);
        return $data['total_blockages_count'] ?? 0;
    }
}