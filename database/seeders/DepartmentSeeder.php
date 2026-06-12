<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = \App\Models\Company::all();
        $adminRole = \App\Models\Role::where('name', 'Admin')->first();

        foreach ($companies as $company) {
            // Try to find an admin user for this company to acts as a manager
            $manager = \App\Models\User::whereHas('companies', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
                ->where('role_id', $adminRole?->id)
                ->first();

            // 0. General Department
            $general = \App\Models\Department::create([
                'company_id' => $company->id,
                'name' => 'General',
                'code' => 'GEN',
                'description' => 'Departamento General de la Empresa',
                'manager_id' => $manager?->id,
            ]);

            if ($manager) {
                $general->users()->sync([$manager->id]);
            }

            // 1. Root Departments
            $operations = \App\Models\Department::create([
                'company_id' => $company->id,
                'name' => 'Operaciones',
                'code' => 'OPR',
                'description' => 'Departamento General de Operaciones',
                'manager_id' => $manager?->id,
            ]);

            if ($manager) {
                $operations->users()->sync([$manager->id]);
            }

            $finance = \App\Models\Department::create([
                'company_id' => $company->id,
                'name' => 'Finanzas',
                'code' => 'FIN',
                'description' => 'Departamento General de Finanzas y Contabilidad',
                'manager_id' => clone $manager ? $manager->id : null,
            ]);

            // 2. Subdepartments of Operations
            \App\Models\Department::create([
                'company_id' => $company->id,
                'name' => 'Produccion',
                'code' => 'PROD',
                'description' => 'Linea de ensamble y produccion',
                'parent_id' => $operations->id,
                'manager_id' => null, // Intentionally left null
            ]);

            \App\Models\Department::create([
                'company_id' => $company->id,
                'name' => 'Control de Calidad',
                'code' => 'QC',
                'description' => 'Inspeccion y aseguramiento de calidad',
                'parent_id' => $operations->id,
                'manager_id' => clone $manager ? $manager->id : null,
            ]);

            // 3. Subdepartments of Finance
            \App\Models\Department::create([
                'company_id' => $company->id,
                'name' => 'Contabilidad',
                'code' => 'CONT',
                'description' => 'Contabilidad General e Impuestos',
                'parent_id' => $finance->id,
            ]);

            \App\Models\Department::create([
                'company_id' => $company->id,
                'name' => 'Nomina',
                'code' => 'NOM',
                'description' => 'Recursos Humanos y Nomina',
                'parent_id' => $finance->id,
            ]);
        }
    }
}
