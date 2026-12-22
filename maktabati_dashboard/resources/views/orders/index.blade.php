@extends('layouts.app')

@section('title', __('Orders'))

@section('content')
    <div class="tabs">
        <a href="{{ route('orders.index') }}" class="tab {{ ! $status ? 'active' : '' }}">{{ __('All') }}</a>
        @foreach (\App\Services\LibraryService::ORDER_STATUSES as $s)
            <a href="{{ route('orders.index', ['status' => $s]) }}" class="tab {{ $status === $s ? 'active' : '' }}">{{ __(ucfirst($s)) }}</a>
        @endforeach
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Borrower') }}</th>
                    <th>{{ __('Books & return date') }}</th>
                    <th>{{ __('Order date') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th>{{ __('Order status') }}</th>
                    <th>{{ __('Payment status') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>#{{ $order['id'] }}</strong></td>
                        <td>
                            <strong>{{ $order['borrower_name'] }}</strong>
                            <div class="muted">{{ $order['borrower_phone'] }}</div>
                            <div class="muted">{{ $order['address'] }}</div>
                            @if ($order['payment_method'])<div class="muted">{{ __('Payment method') }}: {{ __(ucfirst($order['payment_method'])) }}</div>@endif
                        </td>
                        <td>
                            <ul class="item-list">
                                @foreach ($order['items'] as $item)
                                    <li>
                                        {{ $item['title'] }} <span class="muted">×{{ $item['quantity'] }}</span>
                                        <div class="muted"><span class="material-symbols-rounded" style="font-size:15px">event</span> {{ $item['return_date'] }}</div>
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="muted">{{ \Carbon\Carbon::parse($order['order_date'])->format('Y-m-d') }}</td>
                        <td class="price">{{ number_format($order['total']) }} {{ __('SYP') }}</td>
                        <td>
                            <form method="POST" action="{{ route('orders.status', $order['id']) }}" class="inline-form">
                                @csrf @method('PATCH')
                                <select name="status" class="input" onchange="this.form.submit()">
                                    @foreach (\App\Services\LibraryService::ORDER_STATUSES as $s)
                                        <option value="{{ $s }}" @selected($order['status'] === $s)>{{ __(ucfirst($s)) }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <div style="margin-top:6px">@include('partials.status-chip', ['status' => $order['status']])</div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('orders.payment', $order['id']) }}" class="inline-form">
                                @csrf @method('PATCH')
                                <select name="payment_status" class="input" onchange="this.form.submit()">
                                    @foreach (\App\Services\LibraryService::PAYMENT_STATUSES as $p)
                                        <option value="{{ $p }}" @selected($order['payment_status'] === $p)>{{ __(ucfirst($p)) }}</option>
                                    @endforeach
                                </select>
                            </form>
                            <div style="margin-top:6px">@include('partials.status-chip', ['status' => $order['payment_status']])</div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">{{ __('No orders found.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="muted"><span class="material-symbols-rounded" style="font-size:16px">info</span> {{ __('Changing an order to "Sent" deducts its books from the stock automatically.') }}</p>
@endsection
