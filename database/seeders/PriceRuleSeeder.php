<?php

namespace Database\Seeders;

use App\Models\PriceRule;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PriceRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            [
                'name' => 'Regla productos económicos',
                'profit_margin' => 40,
                'min_cost' => 0,
                'max_cost' => 50,
                'status' => true,
            ],
            [
                'name' => 'Regla productos estándar',
                'profit_margin' => 30,
                'min_cost' => 50.01,
                'max_cost' => 200,
                'status' => true,
            ],
            [
                'name' => 'Regla productos premium',
                'profit_margin' => 20,
                'min_cost' => 200.01,
                'max_cost' => null,
                'status' => true,
            ],
            [
                'name' => 'Regla por defecto',
                'profit_margin' => 25,
                'is_default' => true,
                'status' => true,
            ]

        ];

        foreach ($rules as $rule) {
            PriceRule::create($rule);
        }

        $this->command->info('✅ Reglas de precio creadas: ' . count($rules));
    }
}
