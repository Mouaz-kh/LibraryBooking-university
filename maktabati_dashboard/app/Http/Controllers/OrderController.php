<?php

namespace App\Http\Controllers;

use App\Services\LibraryService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(private LibraryService $library) {}

    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('orders.index', [
            'orders' => $this->library->orders(in_array($status, LibraryService::ORDER_STATUSES) ? $status : null),
            'status' => $status,
        ]);
    }

    public function updateStatus(Request $request, int $id)
    {
        $data = $request->validate(['status' => ['required', Rule::in(LibraryService::ORDER_STATUSES)]]);

        try {
            $this->library->updateOrderStatus($id, $data['status']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Order status updated.'));
    }

    public function updatePayment(Request $request, int $id)
    {
        $data = $request->validate(['payment_status' => ['required', Rule::in(LibraryService::PAYMENT_STATUSES)]]);
        $this->library->updatePaymentStatus($id, $data['payment_status']);

        return back()->with('success', __('Payment status updated.'));
    }
}
