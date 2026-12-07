<?php

namespace Tests\Feature;

use App\Models\Dusun;
use App\Models\Official;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DusunOfficialSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_dusun_with_head_name_syncs_official(): void
    {
        $kades = Official::create([
            'name' => 'Andi Kepala Desa',
            'position' => 'Kepala Desa',
            'level' => 1,
            'order' => 1,
        ]);

        Dusun::create([
            'name' => 'Selatan',
            'head_name' => 'Andi Amran',
            'total_rt' => 4,
            'total_rw' => 2,
        ]);

        $this->assertDatabaseHas('officials', [
            'name' => 'Andi Amran',
            'position' => 'Kepala Dusun Selatan',
            'level' => 4,
            'source' => 'dusun',
            'parent_id' => $kades->id,
            'deleted_at' => null,
        ]);
    }

    public function test_updating_dusun_updates_synced_official(): void
    {
        $dusun = Dusun::create([
            'name' => 'Utara',
            'head_name' => 'Budi Santoso',
            'total_rt' => 2,
            'total_rw' => 1,
        ]);

        $dusun->update([
            'name' => 'Utara Baru',
            'head_name' => 'Budi Hartono',
        ]);

        $this->assertDatabaseMissing('officials', [
            'position' => 'Kepala Dusun Utara',
            'deleted_at' => null,
        ]);

        $this->assertDatabaseHas('officials', [
            'name' => 'Budi Hartono',
            'position' => 'Kepala Dusun Utara Baru',
            'level' => 4,
            'source' => 'dusun',
            'deleted_at' => null,
        ]);
    }

    public function test_clearing_head_name_and_deleting_dusun_removes_only_synced_official(): void
    {
        $manualOfficial = Official::create([
            'name' => 'Siti Manual',
            'position' => 'Kepala Dusun Timur',
            'level' => 4,
            'order' => 1,
            'source' => 'manual',
        ]);

        $dusun = Dusun::create([
            'name' => 'Barat',
            'head_name' => 'Rahman',
            'total_rt' => 3,
            'total_rw' => 1,
        ]);

        $dusun->update(['head_name' => '']);

        $this->assertSoftDeleted('officials', [
            'position' => 'Kepala Dusun Barat',
            'source' => 'dusun',
        ]);

        // Mengisi kembali head_name memulihkan entri yang terhapus lunak
        $dusun->update(['head_name' => 'Rahman Kembali']);

        $this->assertDatabaseHas('officials', [
            'name' => 'Rahman Kembali',
            'position' => 'Kepala Dusun Barat',
            'source' => 'dusun',
            'deleted_at' => null,
        ]);

        $dusun->delete();

        $this->assertSoftDeleted('officials', [
            'position' => 'Kepala Dusun Barat',
            'source' => 'dusun',
        ]);

        $this->assertDatabaseHas('officials', [
            'id' => $manualOfficial->id,
            'deleted_at' => null,
        ]);
    }
}
