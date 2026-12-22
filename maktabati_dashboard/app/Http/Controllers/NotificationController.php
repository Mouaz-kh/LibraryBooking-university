<?php

namespace App\Http\Controllers;

use App\Services\LibraryService;

class NotificationController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function index()
    {
        $notifications = $this->library->notifications();
        $this->library->markAllRead($notifications); // opening the page marks them as read

        return view('notifications.index', compact('notifications'));
    }
}
