<?php

namespace App\Console\Commands;

use App\Services\ReservationService;
use Illuminate\Console\Command;

class ExpireOverdueReservations extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'reservations:expire';

    /**
     * The console command description.
     */
    protected $description = 'Menandai reservasi yang melewati batas waktu pembayaran 5 menit sebagai kedaluwarsa dan melepaskan slotnya.';

    /**
     * Execute the console command.
     */
    public function handle(ReservationService $reservationService): int
    {
        $expiredCount = $reservationService->expireOverdueReservations();

        $this->info("Berhasil menandai {$expiredCount} reservasi sebagai kedaluwarsa.");

        return self::SUCCESS;
    }
}
