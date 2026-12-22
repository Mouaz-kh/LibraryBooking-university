@extends('layouts.app')

@section('title', __('Reports'))

@section('content')
    <form method="GET" action="{{ route('reports.index') }}" class="card toolbar" style="margin-bottom:20px">
        <div class="field" style="margin:0">
            <label>{{ __('From') }}</label>
            <input type="date" name="from" class="input" value="{{ $from }}">
        </div>
        <div class="field" style="margin:0">
            <label>{{ __('To') }}</label>
            <input type="date" name="to" class="input" value="{{ $to }}">
            @error('to')<div class="error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary" style="align-self:flex-end"><span class="material-symbols-rounded">filter_alt</span>{{ __('Apply') }}</button>
    </form>

    <div class="stats">
        @foreach ([
            ['menu_book', 'Borrowed books', $report['books_count'], '--accent'],
            ['receipt_long', 'Orders count', $report['orders_count'], '--primary'],
            ['payments', 'Paid amount', number_format($report['paid_total']).' '.__('SYP'), '--success'],
        ] as [$icon, $label, $value, $color])
            <div class="card stat">
                <div class="stat-icon" style="background: color-mix(in srgb, var({{ $color }}) 12%, transparent); color: var({{ $color }})">
                    <span class="material-symbols-rounded">{{ $icon }}</span>
                </div>
                <div>
                    <div class="stat-value">{{ $value }}</div>
                    <div class="stat-label">{{ __($label) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="two-cols">
        {{-- Report 1: borrowed books in the period --}}
        <div class="card">
            <h2 class="card-title"><span class="material-symbols-rounded">menu_book</span>{{ __('Most borrowed books') }}</h2>
            <table>
                <thead><tr><th>{{ __('Book') }}</th><th>{{ __('Borrowed copies') }}</th></tr></thead>
                <tbody>
                @forelse ($report['top_books'] as $row)
                    <tr><td>{{ $row['title'] }}</td><td><strong>{{ $row['count'] }}</strong></td></tr>
                @empty
                    <tr><td colspan="2" class="empty">{{ __('No data in this period.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Report 2: orders in the period --}}
        <div class="card">
            <h2 class="card-title"><span class="material-symbols-rounded">receipt_long</span>{{ __('Orders report') }}</h2>
            <table>
                <thead><tr><th>{{ __('Order status') }}</th><th>{{ __('Orders count') }}</th></tr></thead>
                <tbody>
                @foreach ($report['by_status'] as $s => $count)
                    <tr><td>@include('partials.status-chip', ['status' => $s])</td><td><strong>{{ $count }}</strong></td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
