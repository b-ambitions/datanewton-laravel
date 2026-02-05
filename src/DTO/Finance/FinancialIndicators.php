<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

namespace BAmbitions\Datanewton\DTO\Finance;

class FinancialIndicators
{
    public function __construct(
        public readonly ?array $balances,
        public readonly ?array $finResults,
        public readonly ?array $moneyFlow,
        public readonly array $years,
    ) {}

    public static function fromArray(array $data): self
    {
        $years = [];

        if (isset($data['balances']['years'])) {
            $years = array_merge($years, $data['balances']['years']);
        }

        if (isset($data['fin_results']['years'])) {
            $years = array_merge($years, $data['fin_results']['years']);
        }

        $years = array_unique($years);
        sort($years);

        return new self(
            balances: $data['balances'] ?? null,
            finResults: $data['fin_results'] ?? null,
            moneyFlow: $data['money_flow'] ?? null,
            years: $years,
        );
    }

    public function getLatestYear(): ?int
    {
        return !empty($this->years) ? max($this->years) : null;
    }

    public function hasDataForYear(int $year): bool
    {
        return in_array($year, $this->years);
    }

    /**
     * Получить показатель по коду
     */
    public function getIndicatorValue(string $code, ?int $year = null): ?float
    {
        $year = $year ?? $this->getLatestYear();

        if (!$year) {
            return null;
        }

        // Поиск в финансовых результатах
        if ($this->finResults && isset($this->finResults['indicators'])) {
            foreach ($this->finResults['indicators'] as $indicator) {
                if (($indicator['code'] ?? null) === $code) {
                    return $indicator['sum'][$year] ?? null;
                }
            }
        }

        // Поиск в балансе
        if ($this->balances && isset($this->balances['indicators'])) {
            foreach ($this->balances['indicators'] as $indicator) {
                if (($indicator['code'] ?? null) === $code) {
                    return $indicator['sum'][$year] ?? null;
                }
            }
        }

        return null;
    }

    /**
     * Получить выручку
     */
    public function getRevenue(?int $year = null): ?float
    {
        return $this->getIndicatorValue('2110', $year);
    }

    /**
     * Получить чистую прибыль
     */
    public function getNetIncome(?int $year = null): ?float
    {
        return $this->getIndicatorValue('2400', $year);
    }

    /**
     * Получить активы
     */
    public function getAssets(?int $year = null): ?float
    {
        return $this->getIndicatorValue('1600', $year);
    }
}