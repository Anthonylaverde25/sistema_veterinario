<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\JobPosition;
use Illuminate\Database\Seeder;

class JobPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = \App\Models\Company::all();

        foreach ($companies as $company) {
            $generalDept = Department::where('company_id', $company->id)
                ->where('code', 'GEN')
                ->first();

            if ($generalDept) {
                // Seed generic job positions
                JobPosition::create([
                    'company_id' => $company->id,
                    'department_id' => $generalDept->id,
                    'name' => 'Peón',
                    'code' => 'peon',
                    'description' => 'Personal de apoyo en tareas generales y operativas.',
                    'is_active' => true,
                ]);

                JobPosition::create([
                    'company_id' => $company->id,
                    'department_id' => $generalDept->id,
                    'name' => 'Técnico',
                    'code' => 'tecnico',
                    'description' => 'Personal calificado para tareas técnicas y de mantenimiento.',
                    'is_active' => true,
                ]);

                JobPosition::create([
                    'company_id' => $company->id,
                    'department_id' => $generalDept->id,
                    'name' => 'Administrativo',
                    'code' => 'administrative',
                    'description' => 'Personal dedicado a la gestión administrativa e interna.',
                    'is_active' => true,
                ]);
            }
        }
    }
}
