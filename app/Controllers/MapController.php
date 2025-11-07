<?php

namespace App\Controllers;

use App\Models\Vet;
use App\Models\LostPost;

class MapController extends Controller
{
    public function vets()
    {
        $lat = $_GET['lat'] ?? null;
        $lng = $_GET['lng'] ?? null;
        $radius = (float)($_GET['radius'] ?? 10); // km
        $emergency = $_GET['emergency'] ?? null;

        $query = Vet::where('is_active', '=', 1);

        if ($emergency === '1') {
            $query = Vet::where('is_emergency', '=', 1);
        }

        $vets = $query;

        // Filter by location if coordinates provided
        if ($lat && $lng) {
            $filteredVets = [];
            foreach ($vets as $vet) {
                if ($vet->hasCoordinates()) {
                    $distance = $vet->getDistanceFrom($lat, $lng);
                    if ($distance <= $radius) {
                        $vet->distance = $distance;
                        $filteredVets[] = $vet;
                    }
                }
            }
            
            // Sort by distance
            usort($filteredVets, function($a, $b) {
                return $a->distance <=> $b->distance;
            });
            
            $vets = $filteredVets;
        }

        $this->json([
            'success' => true,
            'data' => $vets,
            'center' => $lat && $lng ? ['lat' => $lat, 'lng' => $lng] : null,
            'radius' => $radius
        ]);
    }

    public function emergencyVets()
    {
        $lat = $_GET['lat'] ?? null;
        $lng = $_GET['lng'] ?? null;
        $radius = (float)($_GET['radius'] ?? 25); // Larger radius for emergency

        $emergencyVets = Vet::where('is_emergency', '=', 1)
                           ->where('is_active', '=', 1);

        // Filter by location if coordinates provided
        if ($lat && $lng) {
            $filteredVets = [];
            foreach ($emergencyVets as $vet) {
                if ($vet->hasCoordinates()) {
                    $distance = $vet->getDistanceFrom($lat, $lng);
                    if ($distance <= $radius) {
                        $vet->distance = $distance;
                        $filteredVets[] = $vet;
                    }
                }
            }
            
            // Sort by distance
            usort($filteredVets, function($a, $b) {
                return $a->distance <=> $b->distance;
            });
            
            $emergencyVets = $filteredVets;
        }

        $this->json([
            'success' => true,
            'data' => $emergencyVets,
            'center' => $lat && $lng ? ['lat' => $lat, 'lng' => $lng] : null,
            'radius' => $radius
        ]);
    }

    public function lostPets()
    {
        $lat = $_GET['lat'] ?? null;
        $lng = $_GET['lng'] ?? null;
        $radius = (float)($_GET['radius'] ?? 5); // km
        $pet_type = $_GET['pet_type'] ?? null;
        $status = $_GET['status'] ?? 'open';

        $query = LostPost::where('status', '=', $status);

        if ($pet_type) {
            $query = LostPost::where('pet_type', '=', $pet_type);
        }

        $lostPets = $query;

        // Filter by location if coordinates provided
        if ($lat && $lng) {
            $filteredPets = [];
            foreach ($lostPets as $pet) {
                if ($pet->hasCoordinates()) {
                    $distance = $pet->getDistanceFrom($lat, $lng);
                    if ($distance <= $radius) {
                        $pet->distance = $distance;
                        $filteredPets[] = $pet;
                    }
                }
            }
            
            // Sort by distance
            usort($filteredPets, function($a, $b) {
                return $a->distance <=> $b->distance;
            });
            
            $lostPets = $filteredPets;
        }

        $this->json([
            'success' => true,
            'data' => $lostPets,
            'center' => $lat && $lng ? ['lat' => $lat, 'lng' => $lng] : null,
            'radius' => $radius
        ]);
    }

    public function searchNearby()
    {
        $lat = $_GET['lat'] ?? null;
        $lng = $_GET['lng'] ?? null;
        $type = $_GET['type'] ?? 'all'; // all, vets, emergency_vets, lost_pets
        $radius = (float)($_GET['radius'] ?? 10);

        if (!$lat || !$lng) {
            $this->json(['success' => false, 'message' => 'Koordinat gerekli.'], 400);
            return;
        }

        $results = [];

        if ($type === 'all' || $type === 'vets') {
            $vets = Vet::where('is_active', '=', 1);
            $nearbyVets = [];
            foreach ($vets as $vet) {
                if ($vet->hasCoordinates()) {
                    $distance = $vet->getDistanceFrom($lat, $lng);
                    if ($distance <= $radius) {
                        $vet->distance = $distance;
                        $vet->type = 'vet';
                        $nearbyVets[] = $vet;
                    }
                }
            }
            $results['vets'] = $nearbyVets;
        }

        if ($type === 'all' || $type === 'emergency_vets') {
            $emergencyVets = Vet::where('is_emergency', '=', 1)
                               ->where('is_active', '=', 1);
            $nearbyEmergencyVets = [];
            foreach ($emergencyVets as $vet) {
                if ($vet->hasCoordinates()) {
                    $distance = $vet->getDistanceFrom($lat, $lng);
                    if ($distance <= $radius) {
                        $vet->distance = $distance;
                        $vet->type = 'emergency_vet';
                        $nearbyEmergencyVets[] = $vet;
                    }
                }
            }
            $results['emergency_vets'] = $nearbyEmergencyVets;
        }

        if ($type === 'all' || $type === 'lost_pets') {
            $lostPets = LostPost::where('status', '=', 'open');
            $nearbyLostPets = [];
            foreach ($lostPets as $pet) {
                if ($pet->hasCoordinates()) {
                    $distance = $pet->getDistanceFrom($lat, $lng);
                    if ($distance <= $radius) {
                        $pet->distance = $distance;
                        $pet->type = 'lost_pet';
                        $nearbyLostPets[] = $pet;
                    }
                }
            }
            $results['lost_pets'] = $nearbyLostPets;
        }

        $this->json([
            'success' => true,
            'data' => $results,
            'center' => ['lat' => $lat, 'lng' => $lng],
            'radius' => $radius
        ]);
    }

    public function getDirections()
    {
        $from_lat = $_GET['from_lat'] ?? null;
        $from_lng = $_GET['from_lng'] ?? null;
        $to_lat = $_GET['to_lat'] ?? null;
        $to_lng = $_GET['to_lng'] ?? null;
        $transport = $_GET['transport'] ?? 'driving'; // driving, walking, bicycling

        if (!$from_lat || !$from_lng || !$to_lat || !$to_lng) {
            $this->json(['success' => false, 'message' => 'Başlangıç ve bitiş koordinatları gerekli.'], 400);
            return;
        }

        // Google Maps Directions API call
        $directions = $this->getGoogleDirections($from_lat, $from_lng, $to_lat, $to_lng, $transport);

        $this->json([
            'success' => true,
            'data' => $directions
        ]);
    }

    private function getGoogleDirections($from_lat, $from_lng, $to_lat, $to_lng, $transport)
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY', '');
        
        if (!$apiKey) {
            return [
                'error' => 'Google Maps API key not configured'
            ];
        }

        $url = "https://maps.googleapis.com/maps/api/directions/json?" . http_build_query([
            'origin' => $from_lat . ',' . $from_lng,
            'destination' => $to_lat . ',' . $to_lng,
            'mode' => $transport,
            'language' => 'tr',
            'key' => $apiKey
        ]);

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] === 'OK' && !empty($data['routes'])) {
            $route = $data['routes'][0];
            $leg = $route['legs'][0];

            return [
                'distance' => $leg['distance']['text'],
                'duration' => $leg['duration']['text'],
                'start_address' => $leg['start_address'],
                'end_address' => $leg['end_address'],
                'steps' => $leg['steps'],
                'polyline' => $route['overview_polyline']['points']
            ];
        }

        return [
            'error' => 'Directions not found'
        ];
    }

    public function geocode()
    {
        $address = $_GET['address'] ?? null;
        
        if (!$address) {
            $this->json(['success' => false, 'message' => 'Adres gerekli.'], 400);
            return;
        }

        $result = $this->geocodeAddress($address);

        $this->json([
            'success' => true,
            'data' => $result
        ]);
    }

    private function geocodeAddress($address)
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY', '');
        
        if (!$apiKey) {
            return [
                'error' => 'Google Maps API key not configured'
            ];
        }

        $url = "https://maps.googleapis.com/maps/api/geocode/json?" . http_build_query([
            'address' => $address,
            'language' => 'tr',
            'region' => 'tr',
            'key' => $apiKey
        ]);

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] === 'OK' && !empty($data['results'])) {
            $result = $data['results'][0];
            
            return [
                'formatted_address' => $result['formatted_address'],
                'lat' => $result['geometry']['location']['lat'],
                'lng' => $result['geometry']['location']['lng'],
                'place_id' => $result['place_id'],
                'components' => $result['address_components']
            ];
        }

        return [
            'error' => 'Address not found'
        ];
    }

    public function reverseGeocode()
    {
        $lat = $_GET['lat'] ?? null;
        $lng = $_GET['lng'] ?? null;
        
        if (!$lat || !$lng) {
            $this->json(['success' => false, 'message' => 'Koordinat gerekli.'], 400);
            return;
        }

        $result = $this->reverseGeocodeCoordinates($lat, $lng);

        $this->json([
            'success' => true,
            'data' => $result
        ]);
    }

    private function reverseGeocodeCoordinates($lat, $lng)
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY', '');
        
        if (!$apiKey) {
            return [
                'error' => 'Google Maps API key not configured'
            ];
        }

        $url = "https://maps.googleapis.com/maps/api/geocode/json?" . http_build_query([
            'latlng' => $lat . ',' . $lng,
            'language' => 'tr',
            'key' => $apiKey
        ]);

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] === 'OK' && !empty($data['results'])) {
            $result = $data['results'][0];
            
            return [
                'formatted_address' => $result['formatted_address'],
                'place_id' => $result['place_id'],
                'components' => $result['address_components']
            ];
        }

        return [
            'error' => 'Address not found'
        ];
    }
}
