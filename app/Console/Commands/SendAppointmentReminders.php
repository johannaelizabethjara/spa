<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Service;
use App\Models\Employee;
use Carbon\Carbon;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';
    protected $description = 'Send WhatsApp reminders for upcoming appointments';

    public function handle()
    {
        $this->info('=== Iniciando envío de recordatorios de citas ===');
        
        // Buscar citas confirmadas que necesitan recordatorio
        $appointments = Appointment::with(['user', 'service', 'employee'])
            ->where('status', 'confirmed')
            ->where('reminder_sent', false)
            ->whereBetween('appointment_date', [
                now()->addHours(23),
                now()->addHours(25)
            ])
            ->get();

        $this->info('Encontradas ' . $appointments->count() . ' citas para recordar');

        if ($appointments->count() === 0) {
            $this->info('No hay citas pendientes de recordatorio para las próximas 24 horas.');
            return;
        }

        $count = 0;

        foreach ($appointments as $appointment) {
            $this->info("Procesando cita ID: {$appointment->id}");
            $this->info("Cliente: {$appointment->user->name}");
            $this->info("Servicio: {$appointment->service->name}");
            $this->info("Empleado: {$appointment->employee->name}");
            $this->info("Fecha: {$appointment->appointment_date->format('d/m/Y H:i')}");
            
            try {
                // Simular envío de WhatsApp (por ahora)
                $this->simulateWhatsAppSend($appointment);
                
                // Marcar como recordatorio enviado
                $appointment->update(['reminder_sent' => true]);
                $count++;
                
                $this->info("✓ Recordatorio enviado para cita ID: {$appointment->id}");
                
            } catch (\Exception $e) {
                $this->error("✗ Error enviando recordatorio para cita ID: {$appointment->id}");
                $this->error("Error: " . $e->getMessage());
            }
            
            $this->line('----------------------------------------');
        }

        $this->info("=== Proceso completado ===");
        $this->info("Total de recordatorios enviados: {$count}");
    }

    /**
     * Simular envío de WhatsApp (para desarrollo)
     * En producción, reemplazar con el servicio real de Twilio
     */
    private function simulateWhatsAppSend($appointment)
    {
        $message = "Recordatorio: Tienes una cita para {$appointment->service->name} " .
                   "el {$appointment->appointment_date->format('d/m/Y')} a las " .
                   "{$appointment->appointment_date->format('H:i')} con {$appointment->employee->name}. " .
                   "¡Te esperamos!";
        
        $this->info("📱 Mensaje de WhatsApp simulado:");
        $this->info("Para: {$appointment->user->phone}");
        $this->info("Mensaje: {$message}");
        
        // Aquí se conectaría con Twilio en producción
        // $twilioService = new WhatsAppService();
        // $twilioService->sendReminder($appointment->user->phone, $appointment);
        
        // Simular delay de envío
        sleep(1);
    }
}