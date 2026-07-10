<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use Illuminate\Support\Facades\File;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['name' => 'India', 'code' => 'IN', 'url' => 'https://flagcdn.com/w160/in.png'],
            ['name' => 'United States', 'code' => 'US', 'url' => 'https://flagcdn.com/w160/us.png'],
            ['name' => 'Canada', 'code' => 'CA', 'url' => 'https://flagcdn.com/w160/ca.png'],
            ['name' => 'United Kingdom', 'code' => 'GB', 'url' => 'https://flagcdn.com/w160/gb.png'],
            ['name' => 'Australia', 'code' => 'AU', 'url' => 'https://flagcdn.com/w160/au.png'],
            ['name' => 'Japan', 'code' => 'JP', 'url' => 'https://flagcdn.com/w160/jp.png'],
            ['name' => 'Germany', 'code' => 'DE', 'url' => 'https://flagcdn.com/w160/de.png'],
            ['name' => 'France', 'code' => 'FR', 'url' => 'https://flagcdn.com/w160/fr.png'],
            ['name' => 'Brazil', 'code' => 'BR', 'url' => 'https://flagcdn.com/w160/br.png'],
            ['name' => 'South Africa', 'code' => 'ZA', 'url' => 'https://flagcdn.com/w160/za.png']
        ];

        $flagDir = public_path('flags');
        if (!File::exists($flagDir)) {
            File::makeDirectory($flagDir, 0755, true);
        }

      
        Country::truncate(); 

        foreach ($countries as $c) {
      
            $imgData = @file_get_contents($c['url']);
            
            if ($imgData) {
                $fileName = strtolower($c['code']) . '_' . uniqid() . '.png';
                file_put_contents($flagDir . '/' . $fileName, $imgData);
                
                Country::create([
                    'country_name' => $c['name'],
                    'country_code' => $c['code'],
                    'flag' => $fileName,
                    'status' => 1
                ]);
                $this->command->info("Added Flag & Data for: " . $c['name']);
            } else {
                $this->command->error("Failed to download flag for: " . $c['name']);
            }
        }
    }
}