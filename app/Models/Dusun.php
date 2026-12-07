<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dusun extends Model
{
    protected $fillable = [
        'name',
        'head_name',
        'head_phone',
        'geojson',
        'total_rt',
        'total_rw',
        'rt_rw_directory',
        'show_public_contacts',
    ];

    protected $casts = [
        'rt_rw_directory' => 'array',
        'show_public_contacts' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function (Dusun $dusun): void {
            $dusun->syncHeadToOfficial();
        });

        static::deleted(function (Dusun $dusun): void {
            $dusun->removeSyncedHeadOfficial();
        });
    }

    /**
     * Menyinkronkan data Kepala Dusun ke tabel officials agar tidak perlu input ganda.
     */
    public function syncHeadToOfficial(): void
    {
        $headName = trim((string) ($this->head_name ?? ''));
        $currentPosition = $this->formatHeadPosition($this->name);
        $originalName = $this->getOriginal('name');
        $oldPosition = is_string($originalName) && $originalName !== '' && $originalName !== $this->name
            ? $this->formatHeadPosition($originalName)
            : null;

        if ($headName === '') {
            $this->removeSyncedHeadOfficial($oldPosition);

            return;
        }

        $kadesId = Official::where('level', 1)
            ->orderBy('order')
            ->value('id');

        $official = Official::withTrashed()
            ->where('level', 4)
            ->where(function ($query) use ($currentPosition, $oldPosition): void {
                $query->where('position', $currentPosition);

                if ($oldPosition !== null) {
                    $query->orWhere('position', $oldPosition);
                }
            })
            ->first();

        if ($official) {
            if ($official->trashed()) {
                $official->deleted_at = null;
            }
            $official->fill([
                'name' => $headName,
                'position' => $currentPosition,
                'level' => 4,
                'source' => 'dusun',
                'parent_id' => $official->parent_id ?? $kadesId,
            ]);
            $official->save();

            return;
        }

        Official::create([
            'parent_id' => $kadesId,
            'name' => $headName,
            'position' => $currentPosition,
            'level' => 4,
            'order' => 0,
            'source' => 'dusun',
        ]);
    }

    /**
     * Menghapus entri Kepala Dusun yang disinkronkan otomatis saat nama dikosongkan atau dusun dihapus.
     */
    public function removeSyncedHeadOfficial(?string $oldPosition = null): void
    {
        $positions = array_filter([
            $this->formatHeadPosition($this->name),
            $oldPosition,
        ]);

        Official::where('level', 4)
            ->where('source', 'dusun')
            ->whereIn('position', $positions)
            ->delete();
    }

    private function formatHeadPosition(string $dusunName): string
    {
        $trimmed = trim($dusunName);

        return str_starts_with(strtolower($trimmed), 'dusun ')
            ? "Kepala {$trimmed}"
            : "Kepala Dusun {$trimmed}";
    }

    public function citizens()
    {
        return $this->hasMany(Citizen::class);
    }

    public function families()
    {
        return $this->hasMany(Family::class);
    }
}
