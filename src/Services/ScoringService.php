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

class ScoringService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить скоринг надёжности компании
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

        return $this->client->get('/v1/scoring', $params);
    }

    /**
     * Получить только индекс надёжности
     */
    public function getScore(?string $inn = null, ?string $ogrn = null): ?int
    {
        $data = $this->get($inn, $ogrn);
        return $data['scoring']['score'] ?? null;
    }

    /**
     * Получить статус надёжности
     */
    public function getStatus(?string $inn = null, ?string $ogrn = null): ?string
    {
        $data = $this->get($inn, $ogrn);
        return $data['scoring']['status']['name'] ?? null;
    }

    /**
     * Проверить высокую надёжность
     */
    public function isHighReliability(?string $inn = null, ?string $ogrn = null): bool
    {
        $status = $this->getStatus($inn, $ogrn);
        return $status === 'HIGH';
    }

    /**
     * Проверить низкую надёжность
     */
    public function isLowReliability(?string $inn = null, ?string $ogrn = null): bool
    {
        $status = $this->getStatus($inn, $ogrn);
        return $status === 'LOW';
    }
}