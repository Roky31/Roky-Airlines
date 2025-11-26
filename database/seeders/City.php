<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class City extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
        {
        $cities = [
            "Afganistan",
            "Kabil",
            "Kandahar",
            "Herat",
            "Mezar-i Şerif",
            "Kunduz",

            "Almanya",
            "Berlin",
            "Hamburg",
            "Münih",
            "Frankfurt",
            "Köln",

            "Amerika Birleşik Devletleri",
            "New York",
            "Los Angeles",
            "Chicago",
            "Houston",
            "Miami",

            "Andorra",
            "Andorra la Vella",
            "Escaldes-Engordany",
            "Encamp",
            "La Massana",
            "Sant Julià de Lòria",

            'Angola",
            "Luanda",
            "Huambo",
            "Lobito",
            "Benguela",
            "Namibe",

            "Antigua ve Barbuda",
            "Saint John’s",
            "All Saints",
            "Liberta",
            "Potter’s Village",
            "Bolans",

            "Arjantin",
            "Buenos Aires",
            "Córdoba",
            "Rosario",
            "Mendoza",
            "La Plata",

            "Arnavutluk",
            "Tiran",
            "Durrës",
            "Vlorë"
            "Shkodër",
            "Fier",

            "Avustralya",
            "Sydney",
            "Melbourne",
            "Brisbane",
            "Perth",
            "Adelaide",

            "Avusturya",
            "Viyana",
            "Graz",
            "Linz",
            "Salzburg",
            "Innsbruck",

            "Azerbaycan",
            "Bakü",
            "Gence",
            "Sumgayit",
            "Lenkeran",
            "Şeki"


        ];

        foreach ($cities as $city) {
            $city = City::create([
                'name' => $city
            ]);
        }
    }
}
