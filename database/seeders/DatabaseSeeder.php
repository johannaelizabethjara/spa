<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Employee;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario de prueba
        $user = User::firstOrCreate(
            ['email' => 'cliente@spa.com'],
            [
                'name' => 'María García',
                'password' => Hash::make('password'),
                'phone' => '+1234567890'
            ]
        );

        // Crear servicios
        $services = [
            [
                'name' => 'Masaje Relajante',
                'description' => 'Masaje terapéutico para aliviar tensiones',
                'price' => 50.00,
                'duration' => 60,
                'category' => 'masajes'
            ],
            [
                'name' => 'Manicura Express',
                'description' => 'Servicio completo de manicura',
                'price' => 25.00,
                'duration' => 30,
                'category' => 'manicura'
            ]
        ];

        foreach ($services as $serviceData) {
            Service::firstOrCreate(
                ['name' => $serviceData['name']],
                $serviceData
            );
        }

        // Crear empleados
        $employees = [
            [
                'name' => 'Ana López',
                'specialty' => 'Masajes terapéuticos',
                'bio' => 'Especialista en masajes descontracturantes'
            ],
            [
                'name' => 'Carmen Rodríguez',
                'specialty' => 'Manicura y pedicura',
                'bio' => 'Experta en diseños de uñas'
            ]
        ];

        foreach ($employees as $employeeData) {
            Employee::firstOrCreate(
                ['name' => $employeeData['name']],
                $employeeData
            );
        }

        // Crear cita de prueba para mañana
        $service = Service::first();
        $employee = Employee::first();

        if ($service && $employee) {
            Appointment::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'appointment_date' => Carbon::now()->addHours(24)
                ],
                [
                    'service_id' => $service->id,
                    'employee_id' => $employee->id,
                    'status' => 'confirmed',
                    'reminder_sent' => false,
                    'notes' => 'Cliente preferente'
                ]
            );
        }

        $this->command->info('Datos de prueba creados exitosamente!');
    }
}