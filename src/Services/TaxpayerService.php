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

class TaxpayerService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить данные о статусе самозанятого налогоплательщика по ИНН
     *
     * @param array<string> $inns Список ИНН
     * @return array
     */
    public function getStatuses(array $inns): array
    {
        return $this->client->post('/v1/taxpayerStatuses', [
            'inns' => $inns,
        ]);
    }
}