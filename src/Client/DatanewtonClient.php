<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */
namespace BAmbitions\Datanewton\Client;

use BAmbitions\Datanewton\Exceptions\DatanewtonException;
use BAmbitions\Datanewton\Services\ArbitrationService;
use BAmbitions\Datanewton\Services\BankruptcyService;
use BAmbitions\Datanewton\Services\BatchService;
use BAmbitions\Datanewton\Services\ContractService;
use BAmbitions\Datanewton\Services\CorporateActionService;
use BAmbitions\Datanewton\Services\CounterpartyService;
use BAmbitions\Datanewton\Services\DictionaryService;
use BAmbitions\Datanewton\Services\FilterService;
use BAmbitions\Datanewton\Services\FinanceService;
use BAmbitions\Datanewton\Services\InspectionService;
use BAmbitions\Datanewton\Services\LeaseService;
use BAmbitions\Datanewton\Services\LinkService;
use BAmbitions\Datanewton\Services\MonitoringService;
use BAmbitions\Datanewton\Services\RiskService;
use BAmbitions\Datanewton\Services\ScoringService;
use BAmbitions\Datanewton\Services\SroService;
use BAmbitions\Datanewton\Services\SuggestionService;
use BAmbitions\Datanewton\Services\TaxpayerService;
use BAmbitions\Datanewton\Services\TaxService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DatanewtonClient
{
    protected Client $httpClient;
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct(string $apiKey, string $baseUrl, int $timeout = 30)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');

        $this->httpClient = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => $timeout,
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Make GET request
     */
    public function get(string $endpoint, array $params = []): array
    {
        $params['key'] = $this->apiKey;

        return $this->request('GET', $endpoint, [
            'query' => $params,
        ]);
    }

    /**
     * Make POST request
     */
    public function post(string $endpoint, array $data = [], array $queryParams = []): array
    {
        $queryParams['key'] = $this->apiKey;

        return $this->request('POST', $endpoint, [
            'query' => $queryParams,
            'json' => $data,
        ]);
    }

    /**
     * Make HTTP request
     */
    protected function request(string $method, string $endpoint, array $options = []): array
    {
        $cacheKey = $this->getCacheKey($method, $endpoint, $options);

        if (config('datanewton.cache.enabled') && $method === 'GET') {
            $cached = Cache::get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
        }

        try {
            if (config('datanewton.logging.enabled')) {
                Log::channel(config('datanewton.logging.channel'))
                    ->info('Datanewton API Request', [
                        'method' => $method,
                        'endpoint' => $endpoint,
                        'options' => $options,
                    ]);
            }

            $response = $this->httpClient->request($method, $endpoint, $options);
            $body = (string) $response->getBody();
            $data = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new DatanewtonException('Invalid JSON response: ' . json_last_error_msg());
            }

            // Check for API errors
            if (isset($data['error'])) {
                throw new DatanewtonException(
                    $data['error']['message'] ?? 'Unknown error',
                    $data['error']['code'] ?? 0
                );
            }

            if (config('datanewton.cache.enabled') && $method === 'GET') {
                Cache::put(
                    $cacheKey,
                    $data,
                    config('datanewton.cache.ttl')
                );
            }

            if (config('datanewton.logging.enabled')) {
                Log::channel(config('datanewton.logging.channel'))
                    ->info('Datanewton API Response', [
                        'endpoint' => $endpoint,
                        'available_count' => $data['available_count'] ?? null,
                    ]);
            }

            return $data;

        } catch (GuzzleException $e) {
            if (config('datanewton.logging.enabled')) {
                Log::channel(config('datanewton.logging.channel'))
                    ->error('Datanewton API Error', [
                        'endpoint' => $endpoint,
                        'error' => $e->getMessage(),
                    ]);
            }

            throw new DatanewtonException(
                'API request failed: ' . $e->getMessage(),
                $e->getCode(),
                $e
            );
        }
    }

    /**
     * Generate cache key
     */
    protected function getCacheKey(string $method, string $endpoint, array $options): string
    {
        $prefix = config('datanewton.cache.prefix');
        $hash = md5($method . $endpoint . serialize($options));

        return "{$prefix}:{$hash}";
    }

    // Service accessors
    public function taxpayer(): TaxpayerService
    {
        return new TaxpayerService($this);
    }

    public function suggestions(): SuggestionService
    {
        return new SuggestionService($this);
    }

    public function leases(): LeaseService
    {
        return new LeaseService($this);
    }

    public function filters(): FilterService
    {
        return new FilterService($this);
    }

    public function monitoring(): MonitoringService
    {
        return new MonitoringService($this);
    }

    public function batch(): BatchService
    {
        return new BatchService($this);
    }

    public function arbitration(): ArbitrationService
    {
        return new ArbitrationService($this);
    }

    public function tax(): TaxService
    {
        return new TaxService($this);
    }

    public function sro(): SroService
    {
        return new SroService($this);
    }

    public function scoring(): ScoringService
    {
        return new ScoringService($this);
    }

    public function risks(): RiskService
    {
        return new RiskService($this);
    }

    public function finance(): FinanceService
    {
        return new FinanceService($this);
    }

    public function counterparty(): CounterpartyService
    {
        return new CounterpartyService($this);
    }

    public function inspections(): InspectionService
    {
        return new InspectionService($this);
    }

    public function contracts(): ContractService
    {
        return new ContractService($this);
    }

    public function corporateActions(): CorporateActionService
    {
        return new CorporateActionService($this);
    }

    public function bankruptcy(): BankruptcyService
    {
        return new BankruptcyService($this);
    }

    public function dictionary(): DictionaryService
    {
        return new DictionaryService($this);
    }

    public function links(): LinkService
    {
        return new LinkService($this);
    }
}