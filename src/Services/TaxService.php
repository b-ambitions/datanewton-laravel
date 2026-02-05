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

class TaxService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить информацию о налогах, задолженностях и штрафах
     */
    public function getInfo(?string $inn = null, ?string $ogrn = null): array
    {
        $params = [];

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        return $this->client->get('/v1/taxInfo', $params);
    }

    /**
     * Получить только уплаченные налоги
     */
    public function getPaidTaxes(?string $inn = null, ?string $ogrn = null): array
    {
        $params = [];

        if ($inn) {
            $params['inn'] = $inn;
        }

        if ($ogrn) {
            $params['ogrn'] = $ogrn;
        }

        return $this->client->get('/v1/paidTaxes', $params);
    }

    /**
     * Проверить наличие задолженности
     */
    public function hasDebt(?string $inn = null, ?string $ogrn = null): bool
    {
        $data = $this->getInfo($inn, $ogrn);
        return !empty($data['fines_debts']);
    }

    /**
     * Получить общую сумму задолженности
     */
    public function getTotalDebt(?string $inn = null, ?string $ogrn = null): float
    {
        $data = $this->getInfo($inn, $ogrn);
        $total = 0;

        if (isset($data['fines_debts'])) {
            foreach ($data['fines_debts'] as $debt) {
                if (isset($debt['arrears_sum_infos'])) {
                    foreach ($debt['arrears_sum_infos'] as $info) {
                        $total += $info['total_sum'] ?? 0;
                    }
                }
            }
        }

        return $total;
    }
}