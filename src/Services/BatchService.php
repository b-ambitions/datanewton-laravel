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

class BatchService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить информацию о нескольких организациях (до 5000)
     *
     * @param array<string> $innsOrOgrns Список ИНН или ОГРН
     * @return array
     */
    public function getCards(array $innsOrOgrns): array
    {
        if (count($innsOrOgrns) > 5000) {
            throw new \InvalidArgumentException('Maximum 5000 INNs/OGRNs allowed');
        }

        return $this->client->post('/v1/batchCards', [
            'source_inns_or_ogrns' => $innsOrOgrns,
        ]);
    }

    /**
     * Получить информацию по частям (chunks)
     *
     * @param array<string> $innsOrOgrns
     * @param int $chunkSize Размер части (по умолчанию 1000)
     * @return \Generator
     */
    public function getCardsInChunks(array $innsOrOgrns, int $chunkSize = 1000): \Generator
    {
        $chunks = array_chunk($innsOrOgrns, min($chunkSize, 5000));

        foreach ($chunks as $chunk) {
            yield $this->getCards($chunk);
        }
    }
}