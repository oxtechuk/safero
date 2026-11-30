<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use App\Services\SystemBackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class SystemBackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_backup_endpoints(): void
    {
        $inspector = User::factory()->create(['role' => 'inspector', 'is_active' => true]);
        $this->actingAs($inspector);

        $this->post(route('settings.backups.create'))->assertForbidden();
        $this->post(route('settings.backups.restore'))->assertForbidden();
        $this->get(route('settings.backups.download', 'test.zip'))->assertForbidden();
        $this->delete(route('settings.backups.destroy', 'test.zip'))->assertForbidden();
    }

    public function test_admin_can_create_full_backup_and_restore_database(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Backup Preserved Customer']);

        $this->actingAs($admin);

        // 1. Create Backup via HTTP endpoint
        $response = $this->post(route('settings.backups.create'), ['scope' => 'full']);
        $response->assertRedirect(route('settings.index', ['tab' => 'backup']));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $service = new SystemBackupService;
        $backups = $service->listBackups();
        $this->assertNotEmpty($backups);

        $latest = $backups->first();
        $zipPath = $service->getBackupPath($latest['filename']);
        $this->assertNotNull($zipPath);

        // Verify ZIP contents
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($zipPath) === true);
        $this->assertNotFalse($zip->getFromName('manifest.json'));
        $this->assertNotFalse($zip->getFromName('database/database.sql'));
        $zip->close();

        // 2. Delete customer after backup
        $customer->delete();
        $this->assertDatabaseMissing('customers', ['name' => 'Backup Preserved Customer']);

        // 3. Restore from the created backup
        $restoreResp = $this->post(route('settings.backups.restore'), [
            'existing_filename' => $latest['filename'],
        ]);
        $restoreResp->assertRedirect(route('settings.index', ['tab' => 'backup']));

        // Customer should be restored!
        $this->assertDatabaseHas('customers', ['name' => 'Backup Preserved Customer']);

        // Clean up test backups created during this test
        foreach ($service->listBackups() as $bk) {
            if (str_contains($bk['filename'], $latest['filename']) || str_starts_with($bk['filename'], 'pre_restore_') || str_starts_with($bk['filename'], 'safero_backup_')) {
                $service->deleteBackup($bk['filename']);
            }
        }
    }
}
