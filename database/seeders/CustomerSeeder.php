<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'code' => 'CLI-001',
                'business_name' => 'UNIVERSIDAD NACIONAL DE INGENIERIA',
                'trade_name' => 'UNI',
                'document_type' => 'RUC',
                'document_number' => '20131312955',
                'address' => 'Av. Tupac Amaru 210, Rímac',
                'phone' => '01-4815230',
                'email' => 'compras@uni.edu.pe',
                'contact_person' => 'Ing. Roberto Silva',
                'notes' => 'Cliente institucional - Facultad de Ingeniería Electrónica',
                'active' => true,
            ],
            [
                'code' => 'CLI-002',
                'business_name' => 'INSTITUTO TECNOLOGICO SAN MARTIN',
                'trade_name' => 'ITSM',
                'document_type' => 'RUC',
                'document_number' => '20147258369',
                'address' => 'Jr. Zorritos 456, Lima',
                'phone' => '01-3334445',
                'email' => 'adquisiciones@itsm.edu.pe',
                'contact_person' => 'Prof. Carmen López',
                'notes' => 'Compras mensuales de kits educativos',
                'active' => true,
            ],
            [
                'code' => 'CLI-003',
                'business_name' => 'Juan Carlos Pérez Rojas',
                'trade_name' => null,
                'document_type' => 'DNI',
                'document_number' => '45678912',
                'address' => 'Calle Las Flores 789, Miraflores',
                'phone' => '987654321',
                'email' => 'jcperez@gmail.com',
                'contact_person' => null,
                'notes' => 'Maker - Compras frecuentes de Arduino y sensores',
                'active' => true,
            ],
            [
                'code' => 'CLI-004',
                'business_name' => 'AUTOMATIZACION INDUSTRIAL S.A.C.',
                'trade_name' => 'AutoInd',
                'document_type' => 'RUC',
                'document_number' => '20258369147',
                'address' => 'Av. Argentina 1234, Callao',
                'phone' => '01-5554443',
                'email' => 'proyectos@autoind.pe',
                'contact_person' => 'Ing. Patricia Gómez',
                'notes' => 'Cliente corporativo - Proyectos de automatización',
                'active' => true,
            ],
            [
                'code' => 'CLI-005',
                'business_name' => 'COLEGIO INNOVACION EDUCATIVA',
                'trade_name' => 'Colegio Innovación',
                'document_type' => 'RUC',
                'document_number' => '20369147258',
                'address' => 'Calle Los Rosales 321, Surco',
                'phone' => '01-2221110',
                'email' => 'robotica@colegioinnovacion.edu.pe',
                'contact_person' => 'Prof. Miguel Ángel Soto',
                'notes' => 'Compras para club de robótica escolar',
                'active' => true,
            ],
            [
                'code' => 'CLI-006',
                'business_name' => 'María Elena Vega Torres',
                'trade_name' => null,
                'document_type' => 'DNI',
                'document_number' => '78912345',
                'address' => 'Jr. Ucayali 567, Cercado de Lima',
                'phone' => '965432178',
                'email' => 'mvega@outlook.com',
                'contact_person' => null,
                'notes' => 'Estudiante de ingeniería - Proyecto de tesis',
                'active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        $this->command->info('✅ Clientes creados: ' . count($customers));
    }
}
