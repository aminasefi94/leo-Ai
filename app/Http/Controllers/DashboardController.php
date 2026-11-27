<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('app');
    }

    /** Whole screen state in a single JSON response. */
    public function state()
    {
        $categories = Category::with('devices')->orderBy('name')->get();

        $active = Rental::with('device.category')
            ->whereNull('ended_at')->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'device_id' => $r->device_id,
                'device' => $r->device->name,
                'customer' => $r->customer,
                'started_at' => $r->started_at->toIso8601String(),
                'hourly_rate' => $r->hourly_rate,
                'current_cost' => $r->costUntil(now()),
            ]);

        $unpaid = Rental::with('device')
            ->whereNotNull('ended_at')->withSum('payments', 'amount')->latest()->limit(50)->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'device' => $r->device->name,
                'customer' => $r->customer,
                'total' => $r->total,
                'paid' => (int) $r->payments_sum_amount,
                'due' => $r->total - (int) $r->payments_sum_amount,
            ])->filter(fn ($r) => $r['due'] > 0)->values();

        return response()->json([
            'categories' => $categories,
            'active' => $active,
            'unpaid' => $unpaid,
            'today_income' => (int) Payment::whereDate('created_at', today())->sum('amount'),
        ]);
    }

    public function report(Request $request)
    {
        $data = $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);
        $from = ($data['from'] ?? today()->toDateString()).' 00:00:00';
        $to = ($data['to'] ?? today()->toDateString()).' 23:59:59';

        $rows = Rental::with('device.category')
            ->whereNotNull('ended_at')
            ->whereBetween('ended_at', [$from, $to])
            ->get()
            ->groupBy(fn ($r) => $r->device->category->name)
            ->map(fn ($g, $name) => [
                'category' => $name,
                'rentals' => $g->count(),
                'total' => $g->sum('total'),
            ])->values();

        return response()->json([
            'rows' => $rows,
            'billed' => $rows->sum('total'),
            'received' => (int) Payment::whereBetween('created_at', [$from, $to])->sum('amount'),
        ]);
    }
}
