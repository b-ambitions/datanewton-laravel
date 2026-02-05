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

class SroService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить информацию о членстве в СРО
     */
    public function getMembership(
        ?string $inn = null,
        ?string $ogrn = null,
        ?string $type = null,
        ?bool $status = null,
        ?bool $accordance = null,
        bool $order = true
    ): array {
        $params = ['order' => $order];

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        if ($type) {
            $params['type'] = $type;
        }

        if ($status !== null) {
            $params['status'] = $status;
        }

        if ($accordance !== null) {
            $params['accordance'] = $accordance;
        }

        return $this->client->get('/v1/sroMembership', $params);
    }

    /**
     * Получить членство в НОСТРОЙ
     */
    public function getNostroy(
        ?string $inn = null,
        ?string $ogrn = null,
        ?bool $status = null
    ): array {
        return $this->getMembership($inn, $ogrn, 'НОСТРОЙ', $status);
    }

    /**
     * Получить членство в НОПРИЗ
     */
    public function getNopriz(
        ?string $inn = null,
        ?string $ogrn = null,
        ?bool $status = null
    ): array {
        return $this->getMembership($inn, $ogrn, 'НОПРИЗ', $status);
    }

    /**
     * Проверить активное членство
     */
    public function hasActiveMembership(
        ?string $inn = null,
        ?string $ogrn = null,
        ?string $type = null
    ): bool {
        $data = $this->getMembership($inn, $ogrn, $type, true);
        return !empty($data['sro_infos']);
    }
}