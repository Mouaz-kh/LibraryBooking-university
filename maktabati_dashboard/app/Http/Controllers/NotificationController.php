<?php

namespace App\Http\Controllers;

use App\Services\LibraryService;

class NotificationController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function index()
    {
        $notifications = $this->library->notifications();
        $this->library->markAllRead(); // opening the page marks them as read

        return view('notifications.index', compact('notifications'));
    }

    /** Mock only: simulates a new borrow request coming from the mobile app. */
    public function simulate()
    {
        $this->library->simulateNewOrder();

        return back()->with('success', __('A new borrow request was received.'));
    }

    /** Mock only: restores the initial mock data. */
    public function reset()
    {
        $this->library->reset();

        return redirect()->route('books.index')->with('success', __('Mock data was reset.'));
    }
}
