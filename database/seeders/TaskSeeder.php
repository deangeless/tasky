<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'Aprender Laravel',
            'description' => 'Repasar los fundamentos del framework.',
            'due_date' => '2027-01-05',
            'completed' => false,
        ]);

        Task::create([
            'title' => 'Terminar Tasky',
            'description' => 'Completar las funcionalidades del CRUD.',
            'due_date' => '2027-01-10',
            'completed' => false,
        ]);

        Task::create([
            'title' => 'Estudiar Bootstrap',
            'description' => 'Practicar el sistema de cuadrículas y componentes.',
            'due_date' => null,
            'completed' => true,
        ]);

        Task::create([
            'title' => 'Subir proyecto a GitHub',
            'description' => 'Guardar los avances del proyecto.',
            'due_date' => '2026-12-30',
            'completed' => false,
        ]);

        Task::create([
            'title' => 'Preparar siguiente proyecto',
            'description' => 'Pensar qué conceptos practicar después.',
            'due_date' => null,
            'completed' => false,
        ]);
    }
}