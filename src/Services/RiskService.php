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

class RiskService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить список рисков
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

        return $this->client->get('/v1/risks', $params);
    }

    /**
     * Получить риски по типу
     *
     * @param string $type NEGATIVE_LISTS | ONE_DAY_COMPANY | OTHER_FACTS | BANKRUPTCY
     */
    public function getByType(?string $inn = null, ?string $ogrn = null, string $type = 'NEGATIVE_LISTS'): array
    {
        $data = $this->get($inn, $ogrn);
        $flags = $data['flags'] ?? [];

        return array_filter($flags, function ($flag) use ($type) {
            return ($flag['type'] ?? null) === $type;
        });
    }

    /**
     * Получить негативные списки
     */
    public function getNegativeLists(?string $inn = null, ?string $ogrn = null): array
    {
        return $this->getByType($inn, $ogrn, 'NEGATIVE_LISTS');
    }

    /**
     * Получить признаки однодневки
     */
    public function getOneDayCompanyFlags(?string $inn = null, ?string $ogrn = null): array
    {
        return $this->getByType($inn, $ogrn, 'ONE_DAY_COMPANY');
    }

    /**
     * Проверить наличие активных рисков
     */
    public function hasActiveRisks(?string $inn = null, ?string $ogrn = null): bool
    {
        $data = $this->get($inn, $ogrn);
        $flags = $data['flags'] ?? [];

        foreach ($flags as $flag) {
            if (($flag['value'] ?? false) && ($flag['color'] ?? null) === 'NEGATIVE') {
                return true;
            }
        }

        return false;
    }

    /**
     * Получить количество рисков
     */
    public function countRisks(?string $inn = null, ?string $ogrn = null, ?string $color = null): int
    {
        $data = $this->get($inn, $ogrn);
        $flags = $data['flags'] ?? [];

        $count = 0;
        foreach ($flags as $flag) {
            if ($flag['value'] ?? false) {
                if ($color === null || ($flag['color'] ?? null) === $color) {
                    $count++;
                }
            }
        }

        return $count;
    }
}