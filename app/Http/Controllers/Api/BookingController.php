<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Room;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class BookingController extends Controller
{
    public function mine(): JsonResponse
{
    $perPage = min(max((int) request()->query('per_page', 10), 1), 50);

    $paginator = request()->user()->bookings()
        ->with(['room', 'handovers'])
        ->orderByDesc('created_at')
        ->paginate($perPage);

    $items = $paginator->getCollection()
        ->map(fn (Booking $booking) => (new BookingResource($booking))->resolve())
        ->values();

    return response()->json([
        'data' => $items,
        'meta' => [
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'last_page' => $paginator->lastPage(),
        ],
        'links' => [
            'next' => $paginator->nextPageUrl(),
            'prev' => $paginator->previousPageUrl(),
        ],
    ]);
}

    public function store(StoreBookingRequest $request): JsonResponse
    {
        $data = $request->validated();
        $start = CarbonImmutable::createFromFormat('Y-m-d', $data['start_date']);
        $end = $start->addMonthsNoOverflow((int) $data['duration_months']);
        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Bukti pembayaran gagal disimpan.');
        }

        try {
            $booking = DB::transaction(function () use ($data, $request, $start, $end, $path): Booking {
                $room = Room::query()->whereKey($data['room_id'])->lockForUpdate()->firstOrFail();
                $occupants = (int) $data['occupants'];

                if ($occupants > $room->capacity) {
                    throw ValidationException::withMessages([
                        'occupants' => ['Jumlah penghuni melebihi kapasitas kamar.'],
                    ]);
                }

                if ($room->remainingSlots($start, $end) < $occupants) {
                    throw ValidationException::withMessages([
                        'room_id' => ['Slot kamar tidak mencukupi untuk rentang tanggal tersebut.'],
                    ]);
                }

                return Booking::create([
                    'user_id' => $request->user()->id,
                    'room_id' => $room->id,
                    'start_date' => $start->toDateString(),
                    'duration_months' => (int) $data['duration_months'],
                    'end_date' => $end->toDateString(),
                    'occupants' => $occupants,
                    'payment_proof_path' => $path,
                    'payment_status' => 'menunggu',
                    'status' => 'aktif',
                ])->load(['room', 'handovers']);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        return (new BookingResource($booking))->response()->setStatusCode(201);
    }

        public function cancel(Booking $booking): JsonResponse
    {
        // Booking milik orang lain dianggap tidak ada
        abort_unless((int) $booking->user_id === (int) request()->user()->id, 404);

        $booking = DB::transaction(function () use ($booking): Booking {
            // Kunci baris agar status tidak berubah di tengah proses
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'aktif' || $locked->payment_status === 'terverifikasi') {
                throw ValidationException::withMessages([
                    'booking' => ['Booking ini tidak dapat dibatalkan.'],
                ]);
            }

            $locked->update(['status' => 'dibatalkan']);

            return $locked->load(['room', 'handovers']);
        });

        return (new BookingResource($booking))->response();
    }
}
