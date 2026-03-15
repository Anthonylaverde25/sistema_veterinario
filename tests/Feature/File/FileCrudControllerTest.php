<?php

namespace Tests\Feature\File;

use App\Models\Company;
use App\Models\Department;
use App\Models\File;
use App\Models\FileType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileCrudControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $this->company = Company::create([
            'name' => 'Test Company',
        ]);

        $this->user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $this->company->id,
        ]);

        $this->user->companies()->attach($this->company->id);

        $this->department = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Operaciones',
            'code' => 'OPS',
        ]);

        $this->actingAs($this->user);
    }

    public function test_can_upload_file_for_department(): void
    {
        Storage::fake('public');

        $fileType = FileType::create([
            'company_id' => $this->company->id,
            'name' => 'Documento',
            'is_active' => true,
        ]);

        $response = $this->postJson("/api/files/department/{$this->department->id}", [
            'file' => UploadedFile::fake()->create('manual.pdf', 120, 'application/pdf'),
            'file_type_id' => $fileType->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('company_id', $this->company->id)
            ->assertJsonPath('fileable_id', $this->department->id)
            ->assertJsonPath('fileable_type', Department::class)
            ->assertJsonPath('file_type_id', $fileType->id);

        $storedPath = $response->json('file_path');
        Storage::disk('public')->assertExists($storedPath);

        $this->assertDatabaseHas('files', [
            'company_id' => $this->company->id,
            'file_type_id' => $fileType->id,
            'fileable_id' => $this->department->id,
            'fileable_type' => Department::class,
            'uploaded_by' => $this->user->id,
        ]);
    }

    public function test_can_list_files_for_department(): void
    {
        File::create([
            'company_id' => $this->company->id,
            'file_name' => 'a.pdf',
            'file_path' => 'tenant_files/a.pdf',
            'mime_type' => 'application/pdf',
            'size' => 100,
            'uploaded_by' => $this->user->id,
            'fileable_id' => $this->department->id,
            'fileable_type' => Department::class,
        ]);

        File::create([
            'company_id' => $this->company->id,
            'file_name' => 'b.pdf',
            'file_path' => 'tenant_files/b.pdf',
            'mime_type' => 'application/pdf',
            'size' => 200,
            'uploaded_by' => $this->user->id,
            'fileable_id' => $this->department->id,
            'fileable_type' => Department::class,
        ]);

        $response = $this->getJson("/api/files/department/{$this->department->id}");

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonPath('0.fileable_id', $this->department->id)
            ->assertJsonPath('0.fileable_type', Department::class);
    }

    public function test_can_soft_delete_file(): void
    {
        $file = File::create([
            'company_id' => $this->company->id,
            'file_name' => 'delete_me.pdf',
            'file_path' => 'tenant_files/delete_me.pdf',
            'mime_type' => 'application/pdf',
            'size' => 80,
            'uploaded_by' => $this->user->id,
            'fileable_id' => $this->department->id,
            'fileable_type' => Department::class,
        ]);

        $response = $this->deleteJson("/api/files/{$file->id}");

        $response->assertStatus(204);

        $this->assertSoftDeleted('files', [
            'id' => $file->id,
        ]);
    }
}
