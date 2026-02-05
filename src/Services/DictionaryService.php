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

class DictionaryService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить справочник регионов
     */
    public function getRegions(): array
    {
        return $this->client->get('/v1/dictionary/regions');
    }

    /**
     * Получить справочник ОКВЭД
     */
    public function getOkveds(): array
    {
        return $this->client->get('/v1/dictionary/okveds');
    }

    /**
     * Получить справочник ОКПД2
     */
    public function getOkpd2(): array
    {
        return $this->client->get('/v1/dictionary/procurement/okpd2');
    }

    /**
     * Получить справочник лицензий
     */
    public function getLicenses(): array
    {
        return $this->client->get('/v1/dictionary/licenses');
    }

    /**
     * Получить классификатор лизингов
     */
    public function getLeaseClassifier(): array
    {
        return $this->client->get('/v1/dictionary/lease-classifier');
    }

    /**
     * Получить справочник арбитражных судов
     */
    public function getArbitrationCourts(): array
    {
        return $this->client->get('/v1/dictionary/arbitration/courts');
    }

    /**
     * Получить справочник типов документов арбитражных дел
     */
    public function getArbitrationDocumentTypes(): array
    {
        return $this->client->get('/v1/dictionary/arbitration/document-types');
    }

    /**
     * Получить справочник арбитражных споров
     */
    public function getArbitrationDisputes(): array
    {
        return $this->client->get('/v1/dictionary/arbitration/dispute-categories');
    }

    /**
     * Получить регион по коду
     */
    public function getRegionByCode(string $code): ?array
    {
        $regions = $this->getRegions();

        foreach ($regions as $district) {
            foreach ($district['regions'] ?? [] as $region) {
                if ($region['code'] === $code) {
                    return $region;
                }
            }
        }

        return null;
    }
}