<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'code' => 'PROV-001',
                'business_name' => 'ELECTRONICA LIMA S.A.C.',
                'trade_name' => 'ElectroLima',
                'document_type' => 'RUC',
                'document_number' => '20123456789',
                'address' => 'Av. Wilson 234, Lima',
                'phone' => '01-4567890',
                'email' => 'ventas@electrolima.com',
                'contact_person' => 'Carlos Mendoza',
                'notes' => 'Proveedor principal de componentes Arduino',
                'active' => true,
            ],
            [
                'code' => 'PROV-002',
                'business_name' => 'ROBOTICA PERU E.I.R.L.',
                'trade_name' => 'RoboPeru',
                'document_type' => 'RUC',
                'document_number' => '20987654321',
                'address' => 'Jr. Lampa 456, Lima',
                'phone' => '01-7654321',
                'email' => 'info@roboperu.pe',
                'contact_person' => 'María Torres',
                'notes' => 'Especialista en robots educativos y kits',
                'active' => true,
            ],
            [
                'code' => 'PROV-003',
                'business_name' => 'IMPORTADORA TECH S.A.',
                'trade_name' => 'TechImport',
                'document_type' => 'RUC',
                'document_number' => '20555666777',
                'address' => 'Av. Arequipa 789, Lima',
                'phone' => '01-2223334',
                'email' => 'compras@techimport.com',
                'contact_person' => 'Jorge Ramos',
                'notes' => 'Importador de ESP32 y módulos WiFi',
                'active' => true,
            ],
            [
                'code' => 'PROV-004',
                'business_name' => 'SENSORES Y MAS S.R.L.',
                'trade_name' => 'SensorMás',
                'document_type' => 'RUC',
                'document_number' => '20111222333',
                'address' => 'Calle Los Olivos 123, San Isidro',
                'phone' => '01-9998887',
                'email' => 'ventas@sensormas.pe',
                'contact_person' => 'Ana Gutiérrez',
                'notes' => 'Especialista en sensores industriales y Arduino',
                'active' => true,
            ],
            [
                'code' => 'PROV-005',
                'business_name' => 'MOTORES INDUSTRIALES DEL PERU S.A.C.',
                'trade_name' => 'MotorPeru',
                'document_type' => 'RUC',
                'document_number' => '20444555666',
                'address' => 'Av. Industrial 567, Callao',
                'phone' => '01-5556667',
                'email' => 'info@motorperu.com',
                'contact_person' => 'Luis Fernández',
                'notes' => 'Proveedor de motores DC y paso a paso',
                'active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        $this->command->info('✅ Proveedores creados: ' . count($suppliers));
    }
}
