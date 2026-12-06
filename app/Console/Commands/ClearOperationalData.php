<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClearOperationalData extends Command
{
    protected $signature = 'hotel:clear-operational-data {--execute : Ejecuta la limpieza despues de confirmacion}';

    protected $description = 'Limpia datos operativos conservando usuarios, catalogos y configuracion del hotel';

    /** @var array<int, string> */
    private array $tablesToClear = [
        'cash_movements',
        'payments',
        'reservation_guests',
        'reservations',
        'cash_registers',
        'customers',
        'notifications',
        'activity_log',
    ];

    public function handle(): int
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if ($driver !== 'pgsql') {
            $this->error("Se cancelo: esta limpieza solo se permite con PostgreSQL (conexion actual: {$driver}).");

            return self::FAILURE;
        }

        $counts = [];
        foreach ($this->tablesToClear as $table) {
            if (Schema::connection($connection->getName())->hasTable($table)) {
                $counts[$table] = $connection->table($table)->count();
            }
        }

        $this->info('Se conservaran usuarios, roles/permisos, turnos, hotel_settings, announcements, room_types, rooms y promociones.');
        $this->warn('Se borraran los siguientes datos operativos:');
        foreach ($counts as $table => $count) {
            $this->line("- {$table}: {$count} registro(s)");
        }

        if (! $this->option('execute')) {
            $this->comment('Vista previa solamente. Para proceder, vuelve a ejecutar agregando --execute.');

            return self::SUCCESS;
        }

        if (! $this->confirm('Confirma que ya tienes una copia de seguridad PostgreSQL y deseas continuar')) {
            $this->comment('No se borro ningun dato.');

            return self::SUCCESS;
        }

        $confirmation = $this->ask('Escribe LIMPIAR para confirmar definitivamente');
        if ($confirmation !== 'LIMPIAR') {
            $this->comment('Confirmacion incorrecta. No se borro ningun dato.');

            return self::SUCCESS;
        }

        $connection->transaction(function () use ($connection, $counts): void {
            foreach (array_keys($counts) as $table) {
                $connection->table($table)->delete();
            }

            if (Schema::connection($connection->getName())->hasTable('promotions')
                && Schema::connection($connection->getName())->hasColumn('promotions', 'used_count')) {
                $connection->table('promotions')->update(['used_count' => 0]);
            }
        });

        $this->info('Limpieza finalizada. Se conservaron la configuracion y los catalogos indicados.');
        $this->warn('Verifica manualmente el estado real de las habitaciones antes de aceptar nuevas estadias.');

        return self::SUCCESS;
    }
}
