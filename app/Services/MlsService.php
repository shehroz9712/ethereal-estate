<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MlsService
{
    protected string $provider;
    protected ?string $apiUrl;
    protected ?string $apiKey;
    protected int $timeout;

    public function __construct()
    {
        $this->provider = (string) config('services.mls.provider', 'reso');
        $this->apiUrl = config('services.mls.api_url');
        $this->apiKey = config('services.mls.api_key');
        $this->timeout = (int) config('services.mls.timeout', 10);
    }

    /**
     * Determine whether live external MLS API credentials are configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiUrl) && !empty($this->apiKey);
    }

    /**
     * Fetch MLS listings from configured RESO/IDX Web API with graceful fallback to local database.
     *
     * @param  array<string, mixed>  $filters
     * @return array{source: string, provider: string, listings: Collection}
     */
    public function fetchListings(array $filters = []): array
    {
        if ($this->isConfigured()) {
            $cacheKey = 'mls_listings_' . md5(json_encode($filters));

            $apiListings = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($filters) {
                return $this->queryExternalApi($filters);
            });

            if ($apiListings !== null) {
                return [
                    'source' => 'api',
                    'provider' => $this->provider,
                    'listings' => $apiListings,
                ];
            }
        }

        return [
            'source' => 'local',
            'provider' => 'ethereal_db',
            'listings' => $this->queryLocalFallback($filters),
        ];
    }

    /**
     * Query RESO OData / PropTx / CREA DDF Web API.
     */
    protected function queryExternalApi(array $filters): ?Collection
    {
        try {
            $odataFilter = ["StandardStatus eq 'Active'"];

            if (!empty($filters['search'])) {
                $term = str_replace("'", "''", trim((string) $filters['search']));
                $odataFilter[] = "(contains(City,'{$term}') or contains(UnparsedAddress,'{$term}'))";
            }
            if (!empty($filters['city'])) {
                $city = str_replace("'", "''", trim((string) $filters['city']));
                $odataFilter[] = "City eq '{$city}'";
            }
            if (!empty($filters['bedrooms'])) {
                $beds = (int) $filters['bedrooms'];
                $odataFilter[] = "BedroomsTotal ge {$beds}";
            }

            $endpoint = rtrim((string) $this->apiUrl, '/') . '/Property';

            $response = Http::withToken((string) $this->apiKey)
                ->acceptJson()
                ->timeout($this->timeout)
                ->get($endpoint, [
                    '$filter' => implode(' and ', $odataFilter),
                    '$top' => 24,
                    '$orderby' => 'ModificationTimestamp desc',
                ]);

            if (!$response->successful()) {
                Log::warning('[MLS API] Non-200 response from MLS provider', [
                    'provider' => $this->provider,
                    'status' => $response->status(),
                ]);
                return null;
            }

            $records = $response->json('value') ?? $response->json('data') ?? [];

            return collect($records)->map(function (array $item) {
                return [
                    'id' => $item['ListingKey'] ?? $item['Id'] ?? null,
                    'mls_number' => $item['ListingId'] ?? $item['ListingKey'] ?? null,
                    'title' => $item['UnparsedAddress'] ?? $item['StreetName'] ?? 'MLS Residence',
                    'city' => $item['City'] ?? 'Ontario',
                    'province' => $item['StateOrProvince'] ?? 'ON',
                    'price' => $item['ListPrice'] ?? null,
                    'formatted_price' => isset($item['ListPrice']) ? '$' . number_format((float) $item['ListPrice']) : 'Price Upon Request',
                    'bedrooms' => $item['BedroomsTotal'] ?? 0,
                    'bathrooms' => $item['BathroomsTotalInteger'] ?? 0,
                    'sqft' => $item['LivingArea'] ?? 0,
                    'property_type' => $item['PropertySubType'] ?? $item['PropertyType'] ?? 'Residential',
                    'short_description' => $item['PublicRemarks'] ?? '',
                    'image_url' => $item['Media'][0]['MediaURL'] ?? asset('assets/images/prop-orchard-south.jpg'),
                    'source' => 'mls_api',
                ];
            });
        } catch (\Throwable $e) {
            Log::error('[MLS API] Exception fetching MLS listings: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Fallback to local active properties when MLS API keys are not yet configured.
     */
    protected function queryLocalFallback(array $filters): Collection
    {
        $query = Property::with(['images', 'location'])->active();

        if (array_filter($filters)) {
            $query->filter($filters);
        }

        return $query->get()->map(function (Property $prop) {
            return [
                'id' => $prop->id,
                'mls_number' => 'MLS-' . str_pad((string) $prop->id, 6, '0', STR_PAD_LEFT),
                'title' => $prop->title,
                'slug' => $prop->slug,
                'city' => $prop->city,
                'province' => $prop->province ?? 'ON',
                'price' => $prop->price_min,
                'formatted_price' => $prop->formatted_price,
                'bedrooms' => $prop->bedrooms,
                'bathrooms' => (int) $prop->bathrooms,
                'sqft' => $prop->sqft,
                'property_type' => $prop->property_type,
                'short_description' => $prop->short_description,
                'image_url' => $prop->primary_image_url,
                'url' => route('properties.show', $prop->slug),
                'source' => 'local_db',
            ];
        });
    }
}
