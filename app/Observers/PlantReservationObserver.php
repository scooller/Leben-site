<?php

namespace App\Observers;

use App\Enums\ReservationStatus;
use App\Models\PlantReservation;
use App\Services\FinMail\FinMailNotificationService;
use App\Support\ApiCache;

class PlantReservationObserver
{
    public function created(PlantReservation $reservation): void
    {
        ApiCache::bump();

        if ($reservation->status !== ReservationStatus::ACTIVE) {
            return;
        }

        app(FinMailNotificationService::class)->sendUnitReservationCreated($reservation);
    }

    public function updated(PlantReservation $reservation): void
    {
        if ($reservation->wasChanged('status') || $reservation->wasChanged('expires_at')) {
            ApiCache::bump();
        }
    }

    public function deleted(PlantReservation $reservation): void
    {
        ApiCache::bump();
    }
}
