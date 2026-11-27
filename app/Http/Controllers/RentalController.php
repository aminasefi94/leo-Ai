<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function start(Request $request)
    {
        $data = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'customer' => 'nullable|string|max:100',
        ]);

        return DB::transaction(function () use ($data) {
            $device = Device::with('category')->lockForUpdate()->findOrFail($data['device_id']);

            if ($device->status !== 'available') {
                return response()->json(['message' => 'این دستگاه آزاد نیست.'], 422);
            }

            $rental = Rental::create([
                'device_id' => $device->id,
                'customer' => $data['customer'] ?? null,
                'hourly_rate' => $device->category->hourly_rate,
                'started_at' => now(),
            ]);
            $device->update(['status' => 'busy']);

            return response()->json($rental, 201);
        });
    }

    public function stop(Rental $rental)
    {
        if ($rental->ended_at) {
            return response()->json(['message' => 'این اجاره قبلاً پایان یافته است.'], 422);
        }

        return DB::transaction(function () use ($rental) {
            $end = now();
            $rental->update(['ended_at' => $end, 'total' => $rental->costUntil($end)]);
            $rental->device()->update(['status' => 'available']);

            return response()->json($rental->fresh());
        });
    }

    public function pay(Request $request, Rental $rental)
    {
        $data = $request->validate(['amount' => 'required|integer|min:1']);

        if (! $rental->ended_at) {
            return response()->json(['message' => 'ابتدا اجاره را پایان دهید.'], 422);
        }

        $due = $rental->total - $rental->payments()->sum('amount');
        if ($data['amount'] > $due) {
            return response()->json(['message' => 'مبلغ بیشتر از مانده است.'], 422);
        }

        return response()->json(
            Payment::create(['rental_id' => $rental->id, 'amount' => $data['amount']]),
            201
        );
    }
}
