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

class NkoService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить информацию о принадлежности к НКО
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

        return $this->client->get('/v1/nkoReestr', $params);
    }

    /**
     * Проверить является ли НКО
     */
    public function isNko(?string $inn = null, ?string $ogrn = null): bool
    {
        $data = $this->get($inn, $ogrn);
        return !empty($data['nko_info']);
    }

    /**
     * Получить статус в реестре НКО
     */
    public function getStatus(?string $inn = null, ?string $ogrn = null): ?string
    {
        $data = $this->get($inn, $ogrn);

        if (!empty($data['nko_info'])) {
            return $data['nko_info'][0]['status_nko'] ?? null;
        }

        return null;
    }
}