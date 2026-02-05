<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

namespace BAmbitions\Datanewton\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \BAmbitions\Datanewton\Services\TaxpayerService taxpayer()
 * @method static \BAmbitions\Datanewton\Services\SuggestionService suggestions()
 * @method static \BAmbitions\Datanewton\Services\LeaseService leases()
 * @method static \BAmbitions\Datanewton\Services\FilterService filters()
 * @method static \BAmbitions\Datanewton\Services\MonitoringService monitoring()
 * @method static \BAmbitions\Datanewton\Services\BatchService batch()
 * @method static \BAmbitions\Datanewton\Services\ArbitrationService arbitration()
 * @method static \BAmbitions\Datanewton\Services\TaxService tax()
 * @method static \BAmbitions\Datanewton\Services\SroService sro()
 * @method static \BAmbitions\Datanewton\Services\ScoringService scoring()
 * @method static \BAmbitions\Datanewton\Services\RiskService risks()
 * @method static \BAmbitions\Datanewton\Services\FinanceService finance()
 * @method static \BAmbitions\Datanewton\Services\CounterpartyService counterparty()
 * @method static \BAmbitions\Datanewton\Services\InspectionService inspections()
 * @method static \BAmbitions\Datanewton\Services\ContractService contracts()
 * @method static \BAmbitions\Datanewton\Services\CorporateActionService corporateActions()
 * @method static \BAmbitions\Datanewton\Services\BankruptcyService bankruptcy()
 * @method static \BAmbitions\Datanewton\Services\DictionaryService dictionary()
 * @method static \BAmbitions\Datanewton\Services\LinkService links()
 *
 * @see \BAmbitions\Datanewton\Client\DatanewtonClient
 */
class Datanewton extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'datanewton';
    }
}