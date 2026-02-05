<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

namespace BAmbitions\Datanewton\DTO\Counterparty;

class CompanyInfo
{
    public function __construct(
        public readonly string $inn,
        public readonly string $ogrn,
        public readonly ?string $kpp,
        public readonly ?string $shortName,
        public readonly ?string $fullName,
        public readonly ?string $opf,
        public readonly ?string $registrationDate,
        public readonly ?string $status,
        public readonly ?bool $isActive,
        public readonly ?string $charterCapital,
        public readonly ?array $address,
        public readonly ?array $managers,
        public readonly ?array $owners,
        public readonly ?array $okveds,
        public readonly ?array $contacts,
        public readonly ?array $negativeLists,
        public readonly ?int $workersCount,
    ) {}

    public static function fromArray(array $data): self
    {
        $company = $data['company'] ?? [];

        return new self(
            inn: $data['inn'] ?? '',
            ogrn: $data['ogrn'] ?? '',
            kpp: $company['kpp'] ?? null,
            shortName: $company['company_names']['short_name'] ?? null,
            fullName: $company['company_names']['full_name'] ?? null,
            opf: $company['opf'] ?? null,
            registrationDate: $company['registration_date'] ?? null,
            status: $company['status']['status_rus_short'] ?? null,
            isActive: $company['status']['active_status'] ?? null,
            charterCapital: $company['charter_capital'] ?? null,
            address: $company['address'] ?? null,
            managers: $company['managers'] ?? null,
            owners: $company['owners'] ?? null,
            okveds: $company['okveds'] ?? null,
            contacts: $company['contacts'] ?? null,
            negativeLists: $company['negative_lists'] ?? null,
            workersCount: !empty($company['workers_count']) ? array_values($company['workers_count'])[0] ?? null : null,
        );
    }

    public function isActiveCompany(): bool
    {
        return $this->isActive === true;
    }

    public function hasNegativeFlags(): bool
    {
        if (!$this->negativeLists) {
            return false;
        }

        foreach ($this->negativeLists as $value) {
            if ($value === true || $value === '1') {
                return true;
            }
        }

        return false;
    }

    public function getMainOkved(): ?array
    {
        if (!$this->okveds) {
            return null;
        }

        foreach ($this->okveds as $okved) {
            if ($okved['main'] ?? false) {
                return $okved;
            }
        }

        return null;
    }

    public function getEmails(): array
    {
        return $this->contacts['emails'] ?? [];
    }

    public function getPhones(): array
    {
        return $this->contacts['phones'] ?? [];
    }

    public function getWebsites(): array
    {
        return $this->contacts['websites'] ?? [];
    }
}