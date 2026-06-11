<?php

namespace App\Services\GeoService;

use App\Models\Address as EloquentAddress;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GetCoordinateService
{
    /**
     * Fetch and save coordinates for each address using Nominatim
     *
     * @param  iterable  $addresses  Collection of Address domain entities
     */
    public static function getCoordinates($addresses)
    {
        if (empty($addresses)) {
            return;
        }

        foreach ($addresses as $address) {
            if ($address instanceof \App\Models\Address) {
                $address = $address->toEntity();
            }

            // Skip if basic address information is missing
            if (! $address || ! $address->getStreet() || ! $address->getCity()) {
                continue;
            }

            // If both coordinates are already set, do not overwrite
            if ($address->getLatitude() !== null && $address->getLongitude() !== null) {
                continue;
            }

            // Clean common street prefixes in Spanish (calle, av, avenida, etc.)
            $streetCleaned = preg_replace('/^(calle|av\.?|avenida|pasaje|ruta|diagonal)\s+/i', '', $address->getStreet());

            // Build sequence of queries from most to least specific
            $queries = [
                array_filter([$streetCleaned, $address->getCity(), $address->getCounty(), $address->getState(), $address->getCountry()]),
            ];

            // Fallback 1: If the street ends with a number (e.g. "don bosco 57"), try removing the number
            if (preg_match('/\s+\d+$/', $streetCleaned)) {
                $streetWithoutNumber = preg_replace('/\s+\d+$/', '', $streetCleaned);
                $queries[] = array_filter([$streetWithoutNumber, $address->getCity(), $address->getCounty(), $address->getState(), $address->getCountry()]);
            }

            // Fallback 2: Only cleaned street, city, and country
            $queries[] = array_filter([$streetCleaned, $address->getCity(), $address->getCountry()]);

            // Fallback 3: Only city, state, and country (generic)
            $queries[] = array_filter([$address->getCity(), $address->getState(), $address->getCountry()]);

            foreach ($queries as $parts) {
                $fullAddress = implode(', ', $parts);

                Log::info("Attempting to get coordinates for: {$fullAddress}");

                try {
                    $response = Http::withHeaders([
                        'User-Agent' => 'anthonylaverde1994@gmail.com',
                    ])->get('https://nominatim.openstreetmap.org/search', [
                        'q' => $fullAddress,
                        'format' => 'json',
                        'limit' => 1,
                    ]);

                    $data = $response->json();

                    if (! empty($data) && isset($data[0])) {
                        $latitude = (float) $data[0]['lat'];
                        $longitude = (float) $data[0]['lon'];

                        // Persist directly on the Eloquent model using the address ID
                        $eloquentAddress = EloquentAddress::find($address->getId());
                        if ($eloquentAddress) {
                            $eloquentAddress->update([
                                'latitude' => $latitude,
                                'longitude' => $longitude,
                            ]);
                            Log::info("COORDINATES OBTAINED AND SAVED: Lat: {$latitude}, Lon: {$longitude} for: {$address->getStreet()}");
                        }
                        break; // Exit fallbacks loop for this address
                    }
                } catch (\Exception $e) {
                    Log::error("Error querying Nominatim for {$fullAddress}: ".$e->getMessage());
                }
            }
        }
    }
}
