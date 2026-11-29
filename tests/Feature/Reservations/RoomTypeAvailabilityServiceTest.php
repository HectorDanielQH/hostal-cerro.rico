<?php

namespace Tests\Feature\Reservations;

use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Reservations\RoomTypeAvailabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RoomTypeAvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_web_requests_hold_category_capacity_but_remain_assignable_by_reception(): void
    {
        $roomType = RoomType::query()->create([
            'name' => 'Doble',
            'slug' => 'doble',
            'base_price' => 100,
            'max_guests' => 2,
        ]);
        $rooms = collect(['201', '202'])->map(fn (string $number) => Room::query()->create([
            'room_type_id' => $roomType->id,
            'number' => $number,
            'status' => 'available',
            'is_active' => true,
        ]));
        $customer = Customer::query()->create(['full_name' => 'Huesped de prueba']);
        $checkIn = Carbon::parse('2030-05-10');
        $checkOut = Carbon::parse('2030-05-12');

        $requestOne = $this->createOnlineRequest($roomType, $customer, 'WEB-001', $checkIn, $checkOut);
        $requestTwo = $this->createOnlineRequest($roomType, $customer, 'WEB-002', $checkIn, $checkOut);
        $availability = app(RoomTypeAvailabilityService::class);

        $this->assertSame(0, $availability->availableCount($roomType, $checkIn, $checkOut));
        $this->assertCount(2, $availability->assignableRoomsForHeldReservation($requestOne));

        $requestOne->update(['room_id' => $rooms[0]->id]);

        $this->assertSame(0, $availability->availableCount($roomType, $checkIn, $checkOut));
        $assignableRooms = $availability->assignableRoomsForHeldReservation($requestTwo);
        $this->assertCount(1, $assignableRooms);
        $this->assertSame($rooms[1]->id, $assignableRooms->first()->id);
    }

    private function createOnlineRequest(RoomType $roomType, Customer $customer, string $code, Carbon $checkIn, Carbon $checkOut): Reservation
    {
        return Reservation::query()->create([
            'code' => $code,
            'customer_id' => $customer->id,
            'room_id' => null,
            'room_type_id' => $roomType->id,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'nights' => 2,
            'adults' => 2,
            'children' => 0,
            'base_price' => 100,
            'price_per_night' => 100,
            'total_amount' => 200,
            'deposit_percentage' => 20,
            'deposit_amount_required' => 40,
            'paid_amount' => 0,
            'balance_amount' => 200,
            'status' => Reservation::STATUS_PENDING,
            'source' => 'website',
        ]);
    }
}
