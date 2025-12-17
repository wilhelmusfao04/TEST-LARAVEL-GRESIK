<?php

namespace Database\Factories;

use App\Models\Sppd;
use Illuminate\Database\Eloquent\Factories\Factory;

class SppdFactory extends Factory
{
    protected $model = sppd::class;

    public function definition(): array
    {
        return [
            'pegawai_id'    => 1, // atau bisa diganti factory relasi jika sudah ada
            'kegiatan_id'   => 1,
            'kota_id'       => 1,
            'tgl_berangkat' => $this->faker->date(),
            'tgl_pulang'    => $this->faker->date(),
            'total_biaya'   => $this->faker->randomFloat(2, 100000, 5000000),
            'lampiran'      => null,
            'status'        => 'draft',
        ];
    }
}
