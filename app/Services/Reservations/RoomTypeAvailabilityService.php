<?php

namespace App\Services\Reservations;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RoomTypeAvailabilityService
{
    public function availableRoomsQuery(RoomType $roomType, Carbon $checkIn, Carbon $checkOut, ?int $exceptReservationId = null): Builder
    {
        return Room::query()
            ->where('room_type_id', $roomType->id)
            ->where('is_active', true)
            ->whereIn('status', ['available', 'reserved'])
            ->whereDoesntHave('reservations', function (Builder $query) use ($checkIn, $checkOut, $exceptReservationId): void {
                $query->whereIn('status', Reservation::ACTIVE_STATUSES)
                    ->where('check_in', '<', $checkOut->toDateString())
                    ->where('check_out', '>', $checkIn->toDateString())
                    ->when($exceptReservationId, fn (Builder $query) => $query->where('id', '<>', $exceptReservationId));
            })
            ->orderBy('number');
    }

    public function unassignedPendingCount(
        RoomType $roomType,
        Carbon $checkIn,
        Carbon $checkOut,
        ?int $exceptReservationId = null,
    ): int {
        return Reservation::query()
            ->where('room_type_id', $roomType->id)
            ->whereNull('room_id')
            ->where('source', 'website')
            ->where('status', Reservation::STATUS_PENDING)
            ->where('check_in', '<', $checkOut->toDateString())
            ->where('check_out', '>', $checkIn->toDateString())
            ->when($exceptReservationId, fn (Builder $query) => $query->where('id', '<>', $exceptReservationId))
            ->count();
    }

    public function availableCount(
        RoomType $roomType,
        Carbon $checkIn,
        Carbon $checkOut,
        ?int $exceptReservationId = null,
    ): int {
        $physicalRooms = $this->availableRoomsQuery($roomType, $checkIn, $checkOut, $exceptReservationId)->count();
        $heldByRequests = $this->unassignedPendingCount($roomType, $checkIn, $checkOut, $exceptReservationId);

        return max($physicalRooms - $heldByRequests, 0);
    }

    public function canAssignHeldReservation(Reservation $reservation, Room $room): bool
    {
        if (
            $reservation->room_id !== null
            || $reservation->source !== 'website'
            || $reservation->status !== Reservation::STATUS_PENDING
            || (int) $reservation->room_type_id !== (int) $room->room_type_id
            || ! $room->is_active
            || ! in_array($room->status, ['available', 'reserved'], true)
        ) {
            return false;
        }

        $checkIn = Carbon::parse($reservation->check_in);
        $checkOut = Carbon::parse($reservation->check_out);
        $availablePhysicalRooms = $this->availableRoomsQuery($reservation->roomType, $checkIn, $checkOut)->count();
        $pendingHolds = $this->unassignedPendingCount($reservation->roomType, $checkIn, $checkOut);

        return $availablePhysicalRooms >= $pendingHolds
            && $this->availableRoomsQuery($reservation->roomType, $checkIn, $checkOut)
                ->whereKey($room->id)
                ->exists();
    }

    public function assignableRoomsForHeldReservation(Reservation $reservation): Collection
    {
        if (
            $reservation->room_id !== null
            || $reservation->source !== 'website'
            || $reservation->status !== Reservation::STATUS_PENDING
            || ! $reservation->roomType
        ) {
            return collect();
        }

        $checkIn = Carbon::parse($reservation->check_in);
        $checkOut = Carbon::parse($reservation->check_out);
        $rooms = $this->availableRoomsQuery($reservation->roomType, $checkIn, $checkOut);

        if ($rooms->count() < $this->unassignedPendingCount($reservation->roomType, $checkIn, $checkOut)) {
            return collect();
        }

        return $rooms->get(['id', 'number']);
    }
}
