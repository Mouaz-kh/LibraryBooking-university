@php($colors = ['preparing' => 'warning', 'sent' => 'accent', 'received' => 'success', 'paid' => 'success', 'unpaid' => 'error'])
<span class="chip chip-{{ $colors[$status] ?? 'warning' }}">{{ __(ucfirst($status)) }}</span>
