<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class IndoregionController extends Controller
{
    /**
     * Menerima province CODE langsung dari dropdown (bukan id).
     * Relasi: indonesia_cities.province_code = indonesia_provinces.code
     */
    public function cities($provinceCode)
    {
        $cities = DB::table('indonesia_cities')
            ->where('province_code', $provinceCode)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json($cities);
    }

    /**
     * Menerima city CODE langsung dari dropdown.
     * Relasi: indonesia_districts.city_code = indonesia_cities.code
     */
    public function districts($cityCode)
    {
        $districts = DB::table('indonesia_districts')
            ->where('city_code', $cityCode)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json($districts);
    }

    /**
     * Menerima district CODE langsung dari dropdown.
     * Relasi: indonesia_villages.district_code = indonesia_districts.code
     */
    public function villages($districtCode)
    {
        $villages = DB::table('indonesia_villages')
            ->where('district_code', $districtCode)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json($villages);
    }

    public function reverseGeocode(\Illuminate\Http\Request $request)
    {
        $lat = $request->lat;
        $lng = $request->lng;

        if (!$lat || !$lng) {
            return response()->json(['error' => 'Missing coordinates'], 400);
        }

        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->get("https://nominatim.openstreetmap.org/reverse", [
                'query' => [
                    'format' => 'json',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 18,
                    'addressdetails' => 1
                ],
                'headers' => [
                    'User-Agent' => 'TamanJajanPLN/1.0'
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $address = $data['address'] ?? [];

            // Ekstrak nama-nama wilayah dari Nominatim
            $provName = $address['state'] ?? $address['province'] ?? null; // Hindari 'region' karena sering berisi nama pulau (Jawa)
            $cityName = $address['city'] ?? $address['town'] ?? $address['city_district'] ?? $address['county'] ?? null;
            $distName = $address['district'] ?? $address['suburb'] ?? $address['village'] ?? null;
            $villName = $address['village'] ?? $address['suburb'] ?? $address['neighbourhood'] ?? null;

            $result = [
                'province' => null,
                'regency' => null,
                'district' => null,
                'village' => null,
                'display_name' => $data['display_name'] ?? ''
            ];

            // 1. Coba cari dari KOTA dulu karena lebih spesifik dan jarang ambigu
            if ($cityName) {
                $searchCity = str_ireplace(['Kota Administrasi ', 'Kota ', 'Kabupaten '], '', $cityName);
                $city = DB::table('indonesia_cities')
                    ->where('name', 'LIKE', "%$searchCity%")
                    ->first();
                
                if ($city) {
                    $result['regency'] = $city->code;
                    $result['province'] = $city->province_code;
                }
            }

            // 2. Jika kota tidak ketemu, baru cari PROVINSI dari state/province
            if (!$result['province'] && $provName) {
                $searchProv = str_ireplace(['Daerah Khusus Ibukota ', 'Provinsi '], '', $provName);
                $prov = DB::table('indonesia_provinces')->where('name', 'LIKE', "%$searchProv%")->first();
                if ($prov) {
                    $result['province'] = $prov->code;
                }
            }

            // 3. Cari Kecamatan (berdasarkan regency yang sudah ketemu)
            if ($result['regency'] && $distName) {
                $district = DB::table('indonesia_districts')
                    ->where('city_code', $result['regency'])
                    ->where('name', 'LIKE', "%$distName%")
                    ->first();
                
                if ($district) {
                    $result['district'] = $district->code;

                    // 4. Cari Kelurahan
                    if ($villName) {
                        $village = DB::table('indonesia_villages')
                            ->where('district_code', $district->code)
                            ->where('name', 'LIKE', "%$villName%")
                            ->first();
                        if ($village) {
                            $result['village'] = $village->code;
                        }
                    }
                }
            }

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}