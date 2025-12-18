<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kubur;

class KuburSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        $rows = range('A', 'T'); // 20 baris (A–T)
        $cols = range(1, 25);    // 25 kolum → 500 plot total

        foreach ($rows as $row) {
            foreach ($cols as $col) {
                Kubur::create([
                    'plot_no' => "{$row}{$col}",
                    'is_reserved' => false,
                    'is_disabled' => false,
                ]);
            }
        }

        echo "✅ 500 plot kubur berjaya dimasukkan!\n";
    }
}
