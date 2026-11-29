<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Sekolah;

class SekolahObserver
{
    public function created(Sekolah $sekolah): void
    {
        $this->catat('dibuat', $sekolah);
    }

    public function updated(Sekolah $sekolah): void
    {
        $perubahan = collect($sekolah->getChanges())
            ->except('updated_at')
            ->map(fn ($baru, $kolom) => [
                'lama' => $sekolah->getOriginal($kolom),
                'baru' => $baru,
            ])
            ->all();

        if ($perubahan !== []) {
            $this->catat('diubah', $sekolah, $perubahan);
        }
    }

    public function deleted(Sekolah $sekolah): void
    {
        $this->catat('dihapus', $sekolah);
    }

    private function catat(string $aksi, Sekolah $sekolah, ?array $perubahan = null): void
    {
        ActivityLog::create([
            'user_id'      => auth()->id(),
            'aksi'         => $aksi,
            'sekolah_id'   => $sekolah->id,
            'sekolah_nama' => $sekolah->nama,
            'perubahan'    => $perubahan,
        ]);
    }
}