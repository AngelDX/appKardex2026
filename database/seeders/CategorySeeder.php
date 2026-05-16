<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'code' => 'SENS',
                'name' => 'Sensores',
                'description' => 'Sensores para medición y detección (temperatura, humedad, proximidad, gas, etc.)',
                'active' => true,
            ],
            [
                'code' => 'ACT',
                'name' => 'Actuadores',
                'description' => 'Actuadores y dispositivos de control (servomotores, relés, solenoides)',
                'active' => true,
            ],
            [
                'code' => 'MOT',
                'name' => 'Motores',
                'description' => 'Motores DC, paso a paso, servomotores para robótica',
                'active' => true,
            ],
            [
                'code' => 'MCU',
                'name' => 'Microcontroladores',
                'description' => 'Arduino, ESP32, Raspberry Pi y placas compatibles',
                'active' => true,
            ],
            [
                'code' => 'SHLD',
                'name' => 'Shields y Módulos',
                'description' => 'Shields para Arduino, módulos de expansión, drivers',
                'active' => true,
            ],
            [
                'code' => 'DISP',
                'name' => 'Displays',
                'description' => 'Pantallas OLED, LCD, TFT, matrices LED',
                'active' => true,
            ],
            [
                'code' => 'COM',
                'name' => 'Comunicación',
                'description' => 'Módulos WiFi, Bluetooth, RF, NFC, LoRa',
                'active' => true,
            ],
            [
                'code' => 'PWR',
                'name' => 'Alimentación',
                'description' => 'Baterías, cargadores, reguladores de voltaje, power banks',
                'active' => true,
            ],
            [
                'code' => 'ROB',
                'name' => 'Robots Completos',
                'description' => 'Robots sumo, soccer, lagarto, Otto y kits completos',
                'active' => true,
            ],
            [
                'code' => 'KIT',
                'name' => 'Kits Educativos',
                'description' => 'Kits de aprendizaje, starter kits, paquetes de componentes',
                'active' => true,
            ],
            [
                'code' => 'MECH',
                'name' => 'Mecánica y Estructura',
                'description' => 'Chasis, ruedas, soportes, tornillería, perfiles de aluminio',
                'active' => true,
            ],
            [
                'code' => 'TOOL',
                'name' => 'Herramientas',
                'description' => 'Multímetros, soldadores, pinzas, destornilladores',
                'active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ Categorías de IoT y Robótica creadas: ' . count($categories));
    }
}
