<?php

namespace App\Http\Controllers;

use App\Services\LibraryService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function index(Request $request)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        // default period: last 30 days
        $from = Carbon::parse($request->query('from', now()->subDays(30)->toDateString()));
        $to = Carbon::parse($request->query('to', now()->toDateString()));

        return view('reports.index', [
            'report' => $this->library->report($from, $to),
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
        ]);
    }
}
