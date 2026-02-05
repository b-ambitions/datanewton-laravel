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

class LinkService
{
    public function __construct(
        protected DatanewtonClient $client
    ) {}

    /**
     * Получить связи контрагента
     *
     * @param string $ogrn ОГРН
     * @param int $level Уровень связей (до 2)
     * @return array
     */
    public function get(string $ogrn, int $level = 2): array
    {
        return $this->client->get('/v1/links', [
            'ogrn' => $ogrn,
            'level' => min(max($level, 0), 2),
        ]);
    }

    /**
     * Получить связи первого уровня
     */
    public function getFirstLevel(string $ogrn): array
    {
        return $this->get($ogrn, 1);
    }

    /**
     * Получить связи второго уровня
     */
    public function getSecondLevel(string $ogrn): array
    {
        return $this->get($ogrn, 2);
    }

    /**
     * Получить только узлы графа
     */
    public function getNodes(string $ogrn, int $level = 2): array
    {
        $data = $this->get($ogrn, $level);
        return $data['nodes'] ?? [];
    }

    /**
     * Получить только связи графа
     */
    public function getEdges(string $ogrn, int $level = 2): array
    {
        $data = $this->get($ogrn, $level);
        return $data['edges'] ?? [];
    }

    /**
     * Получить связанные компании
     */
    public function getRelatedCompanies(string $ogrn, int $level = 2): array
    {
        $nodes = $this->getNodes($ogrn, $level);

        return array_filter($nodes, function ($node) use ($ogrn) {
            return ($node['type'] ?? null) === 'UL' && ($node['ogrn'] ?? null) !== $ogrn;
        });
    }

    /**
     * Получить связанных физических лиц
     */
    public function getRelatedPersons(string $ogrn, int $level = 2): array
    {
        $nodes = $this->getNodes($ogrn, $level);

        return array_filter($nodes, function ($node) {
            return ($node['type'] ?? null) === 'FL';
        });
    }
}