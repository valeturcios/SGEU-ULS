<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use App\Models\Evento;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios de prueba
        $organizador = Usuario::create([
            'nombre' => 'Carlos',
            'apellido' => 'Martínez',
            'correo' => 'organizador@uls.edu.sv',
            'password' => 'password123',
            'tipo_usuario' => 'organizador',
            'carnet' => 'ORG001',
            'telefono' => '7890-1234',
            'activo' => true
        ]);

        $estudiante = Usuario::create([
            'nombre' => 'María',
            'apellido' => 'García',
            'correo' => 'estudiante@uls.edu.sv',
            'password' => 'password123',
            'tipo_usuario' => 'estudiante',
            'carnet' => 'EST001',
            'telefono' => '7890-5678',
            'activo' => true
        ]);

        $admin = Usuario::create([
            'nombre' => 'Admin',
            'apellido' => 'Sistema',
            'correo' => 'admin@uls.edu.sv',
            'password' => 'admin123',
            'tipo_usuario' => 'administrador',
            'activo' => true
        ]);

        // Crear eventos de prueba
        $eventos = [
            [
                'titulo' => 'Conferencia de Tecnología 2024',
                'descripcion' => 'Conferencia sobre las últimas tendencias en desarrollo de software y tecnologías emergentes.',
                'fecha_inicio' => now()->addDays(15)->setTime(9, 0),
                'fecha_fin' => now()->addDays(15)->setTime(17, 0),
                'ubicacion' => 'Auditorio Principal',
                'categoria' => 'academico',
                'facultad' => 'Ciencias de la Computación',
                'carrera' => 'Ingeniería en Sistemas',
                'capacidad_maxima' => 150,
                'cupos_disponibles' => 150,
                'estado' => 'activo',
                'id_organizador' => $organizador->id
            ],
            [
                'titulo' => 'Festival Cultural ULS',
                'descripcion' => 'Celebración de la diversidad cultural con presentaciones musicales, danza y gastronomía.',
                'fecha_inicio' => now()->addDays(20)->setTime(14, 0),
                'fecha_fin' => now()->addDays(20)->setTime(20, 0),
                'ubicacion' => 'Plaza Central',
                'categoria' => 'cultural',
                'facultad' => 'Todas',
                'carrera' => 'Todas las carreras',
                'capacidad_maxima' => 500,
                'cupos_disponibles' => 500,
                'estado' => 'activo',
                'id_organizador' => $organizador->id
            ],
            [
                'titulo' => 'Torneo de Fútbol Interuniversitario',
                'descripcion' => 'Competencia deportiva entre diferentes universidades del país.',
                'fecha_inicio' => now()->addDays(30)->setTime(8, 0),
                'fecha_fin' => now()->addDays(30)->setTime(16, 0),
                'ubicacion' => 'Campo Deportivo',
                'categoria' => 'deportivo',
                'facultad' => 'Todas',
                'carrera' => 'Todas las carreras',
                'capacidad_maxima' => 200,
                'cupos_disponibles' => 200,
                'estado' => 'activo',
                'id_organizador' => $organizador->id
            ],
            [
                'titulo' => 'Charla sobre Emprendimiento',
                'descripcion' => 'Expertos comparten experiencias y consejos sobre cómo iniciar tu propio negocio.',
                'fecha_inicio' => now()->addDays(10)->setTime(15, 0),
                'fecha_fin' => now()->addDays(10)->setTime(18, 0),
                'ubicacion' => 'Sala de Conferencias',
                'categoria' => 'social',
                'facultad' => 'Administración',
                'carrera' => 'Administración de Empresas',
                'capacidad_maxima' => 80,
                'cupos_disponibles' => 80,
                'estado' => 'activo',
                'id_organizador' => $organizador->id
            ],
            [
                'titulo' => 'Hackathon ULS 2024',
                'descripcion' => 'Maratón de programación de 24 horas con premios para los mejores proyectos.',
                'fecha_inicio' => now()->addDays(25)->setTime(8, 0),
                'fecha_fin' => now()->addDays(26)->setTime(8, 0),
                'ubicacion' => 'Laboratorio de Computación',
                'categoria' => 'academico',
                'facultad' => 'Ciencias de la Computación',
                'carrera' => 'Ingeniería en Sistemas',
                'capacidad_maxima' => 50,
                'cupos_disponibles' => 50,
                'estado' => 'activo',
                'id_organizador' => $organizador->id
            ]
        ];

        foreach ($eventos as $eventoData) {
            Evento::create($eventoData);
        }

        $this->command->info('✅ Datos de prueba creados exitosamente!');
        $this->command->info('');
        $this->command->info('👤 Credenciales de acceso:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('🔧 Organizador:');
        $this->command->info('   Email: organizador@uls.edu.sv');
        $this->command->info('   Pass:  password123');
        $this->command->info('');
        $this->command->info('👨‍🎓 Estudiante:');
        $this->command->info('   Email: estudiante@uls.edu.sv');
        $this->command->info('   Pass:  password123');
        $this->command->info('');
        $this->command->info('👑 Administrador:');
        $this->command->info('   Email: admin@uls.edu.sv');
        $this->command->info('   Pass:  admin123');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}
