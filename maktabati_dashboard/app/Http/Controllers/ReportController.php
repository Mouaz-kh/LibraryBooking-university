<?php

namespace App\Http\Controllers;

use App\Services\LibraryService;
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
        $from = $request->query('from', now()->subDays(30)->toDateString());
        $to = $request->query('to', now()->toDateString());

        return view('reports.index', [
            'report' => $this->library->report($from, $to),
            'from' => $from,
            'to' => $to,
        ]);
    }
}
