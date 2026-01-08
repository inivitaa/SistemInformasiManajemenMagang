<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peserta>
 */
class PesertaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_lengkap'     => $this->faker->name(),
            'nim'              => $this->faker->numerify('##########'),
            'bidang_magang'            => $this->faker->randomElement([
                'Teknologi',
                'Administrasi',
                'Keuangan',
                'Komunikasi',
                'Humas',
                'Kearsipan',
                'Pelayanan Publik',
            ]),
            'semester'         => $this->faker->randomElement(['1', '2', '3', '4', '5', '6', '7', '8']),
            'instansi'         => $this->faker->company(),
            'no_hp'            => $this->faker->phoneNumber(),
            'alamat'           => $this->faker->address(),
            'email'            => $this->faker->unique()->safeEmail(),
            'surat_pengantar'  => $this->faker->optional()->filePath(), // dummy nama file
            'prodi'            => $this->faker->randomElement([
                'Teknik Informatika',
                'Sistem Informasi',
                'Manajemen',
                'Akuntansi',
                'Ilmu Komunikasi',
                'Hukum',
            ]),
            'mulai_magang'     => $this->faker->date(),
            'selesai_magang'   => $this->faker->date(),
            'status'           => $this->faker->randomElement(['diterima', 'ditolak', 'pending', 'selesai']),
        ];
    }
}
