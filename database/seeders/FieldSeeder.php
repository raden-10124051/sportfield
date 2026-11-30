<?php

namespace Database\Seeders;

use App\Models\Field;
use App\Models\OperationalSchedule;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    /**
     * Seed initial sports fields and their operational schedules.
     */
    public function run(): void
    {
        $fields = [
            [
                'sport_type' => Field::SPORT_FUTSAL,
                'name' => 'Lapangan Futsal A (Sintetis)',
                'description' => 'Lapangan futsal indoor dengan rumput sintetis standar, pencahayaan LED terang, dan ruang ganti pemain.',
                'price_per_hour' => 150000,
                'status' => Field::STATUS_ACTIVE,
                'open_time' => '07:00',
                'close_time' => '24:00',
            ],
            [
                'sport_type' => Field::SPORT_FUTSAL,
                'name' => 'Lapangan Futsal B (Vinyl)',
                'description' => 'Lapangan futsal lantai interlock vinyl berkualitas tinggi, cocok untuk pertandingan dan latihan tim.',
                'price_per_hour' => 175000,
                'status' => Field::STATUS_ACTIVE,
                'open_time' => '07:00',
                'close_time' => '24:00',
            ],
            [
                'sport_type' => Field::SPORT_BASKETBALL,
                'name' => 'Lapangan Basket Indoor 1',
                'description' => 'Lapangan basket full-court lantai kayu parket dengan ring standar kompetisi dan papan skor.',
                'price_per_hour' => 200000,
                'status' => Field::STATUS_ACTIVE,
                'open_time' => '07:00',
                'close_time' => '23:00',
            ],
            [
                'sport_type' => Field::SPORT_BASKETBALL,
                'name' => 'Lapangan Basket Semi-Outdoor 2',
                'description' => 'Lapangan basket lantai beton akrilik anti-slip dengan kanopi pelindung hujan.',
                'price_per_hour' => 140000,
                'status' => Field::STATUS_ACTIVE,
                'open_time' => '08:00',
                'close_time' => '22:00',
            ],
            [
                'sport_type' => Field::SPORT_BADMINTON,
                'name' => 'Lapangan Badminton Court 1',
                'description' => 'Lapangan bulutangkis indoor karpet vinyl BWF grade dengan net standar dan sirkulasi udara baik.',
                'price_per_hour' => 70000,
                'status' => Field::STATUS_ACTIVE,
                'open_time' => '07:00',
                'close_time' => '24:00',
            ],
            [
                'sport_type' => Field::SPORT_BADMINTON,
                'name' => 'Lapangan Badminton Court 2',
                'description' => 'Lapangan bulutangkis indoor nyaman untuk bermain bersama keluarga maupun komunitas.',
                'price_per_hour' => 65000,
                'status' => Field::STATUS_ACTIVE,
                'open_time' => '07:00',
                'close_time' => '24:00',
            ],
        ];

        foreach ($fields as $data) {
            $field = Field::updateOrCreate(
                ['name' => $data['name']],
                [
                    'sport_type' => $data['sport_type'],
                    'description' => $data['description'],
                    'price_per_hour' => $data['price_per_hour'],
                    'status' => $data['status'],
                ]
            );

            OperationalSchedule::updateOrCreate(
                ['field_id' => $field->id],
                [
                    'open_time' => $data['open_time'],
                    'close_time' => $data['close_time'],
                    'is_active' => true,
                ]
            );
        }
    }
}
