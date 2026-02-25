<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\FileType;
use App\Models\File;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class DepartmentFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        // Ensure the dummy storage directory exists
        Storage::disk('public')->makeDirectory('tenant_files');

        foreach ($companies as $company) {
            $user = User::whereHas('companies', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })->first() ?? User::first();

            $departments = Department::where('company_id', $company->id)->get();
            $fileTypes = FileType::where('company_id', $company->id)->get();

            if (!$user || $departments->isEmpty() || $fileTypes->isEmpty()) {
                continue;
            }

            // Create a physical dummy pdf for testing
            $dummyContent = "Este es un archivo de prueba. Reporte generado automáticamente.";
            $fileName = 'dummy_report_company_' . $company->id . '.pdf';
            $filePath = 'tenant_files/' . $fileName;
            Storage::disk('public')->put($filePath, $dummyContent);

            // Attach 2 dummy files to the first department
            $dep = $departments->first();

            File::firstOrCreate([
                'company_id' => $company->id,
                'fileable_type' => Department::class,
                'fileable_id' => $dep->id,
                'file_name' => 'reporte_anual_2026.pdf',
            ], [
                'file_type_id' => $fileTypes->first()->id,
                'file_path' => $filePath,
                'mime_type' => 'application/pdf',
                'size' => strlen($dummyContent),
                'uploaded_by' => $user->id,
            ]);

            File::firstOrCreate([
                'company_id' => $company->id,
                'fileable_type' => Department::class,
                'fileable_id' => $dep->id,
                'file_name' => 'incidencia_servidores.pdf',
            ], [
                'file_type_id' => $fileTypes->last()->id,
                'file_path' => $filePath,
                'mime_type' => 'application/pdf',
                'size' => strlen($dummyContent),
                'uploaded_by' => $user->id,
            ]);
        }
    }
}
