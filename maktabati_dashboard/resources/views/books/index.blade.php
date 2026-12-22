@extends('layouts.app')

@section('title', __('Books'))

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('books.index') }}">
            <input type="search" name="search" class="input" value="{{ request('search') }}" placeholder="{{ __('Search by title, author or category...') }}">
            <select name="category" class="input" onchange="this.form.submit()">
                <option value="">{{ __('All categories') }}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat['id'] }}" @selected((int) request('category') === $cat['id'])>{{ $cat['name'] }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary"><span class="material-symbols-rounded">search</span>{{ __('Search') }}</button>
        </form>
        <button type="button" class="btn btn-accent" onclick="document.getElementById('add-book').showModal()">
            <span class="material-symbols-rounded">add</span>{{ __('Add book') }}
        </button>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>{{ __('Book') }}</th>
                    <th>{{ __('Category') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Available quantity') }}</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            <div class="book-cell">
                                @include('partials.cover', ['icon' => $book['category_icon'], 'image' => $book['cover_image']])
                                <div>
                                    <strong>{{ $book['title'] }}</strong>
                                    <span class="muted">{{ $book['author'] }}</span>
                                </div>
                            </div>
                        </td>
                        <td><span class="chip chip-accent">{{ $book['category'] }}</span></td>
                        <td class="price">{{ number_format($book['price']) }} {{ __('SYP') }}</td>
                        <td>
                            @if ($book['quantity'] > 0)
                                <span class="chip chip-success">{{ $book['quantity'] }}</span>
                            @else
                                <span class="chip chip-error">{{ __('Out of stock') }}</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('book-{{ $book['id'] }}').showModal()">
                                <span class="material-symbols-rounded">visibility</span>{{ __('Details') }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">{{ __('No books found.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Book details modals --}}
    @foreach ($books as $book)
        <dialog id="book-{{ $book['id'] }}">
            <div class="modal-head">
                <h2>{{ __('Book details') }}</h2>
                <button class="close-btn" onclick="this.closest('dialog').close()"><span class="material-symbols-rounded">close</span></button>
            </div>
            <div class="modal-body">
                <div class="detail-top">
                    @include('partials.cover', ['icon' => $book['category_icon'], 'image' => $book['cover_image'], 'size' => 'lg'])
                    <div>
                        <span class="chip chip-accent">{{ $book['category'] }}</span>
                        <h3>{{ $book['title'] }}</h3>
                        <div class="muted">{{ __('Author') }}: {{ $book['author'] }}</div>
                    </div>
                </div>
                <div class="detail-grid">
                    <div><span>{{ __('Price') }}</span><strong>{{ number_format($book['price']) }} {{ __('SYP') }}</strong></div>
                    <div><span>{{ __('Available quantity') }}</span><strong>{{ $book['quantity'] }}</strong></div>
                </div>
                <strong>{{ __('Description') }}</strong>
                <p class="muted">{{ $book['description'] ?: '—' }}</p>
            </div>
        </dialog>
    @endforeach

    {{-- Add book modal --}}
    <dialog id="add-book">
        <form method="POST" action="{{ route('books.store') }}">
            @csrf
            <div class="modal-head">
                <h2>{{ __('Add book') }}</h2>
                <button type="button" class="close-btn" onclick="this.closest('dialog').close()"><span class="material-symbols-rounded">close</span></button>
            </div>
            <div class="modal-body">
                <div class="grid-2">
                    <div class="field">
                        <label>{{ __('Book title (Arabic)') }}</label>
                        <input type="text" name="title_ar" class="input" value="{{ old('title_ar') }}" dir="rtl" required>
                        @error('title_ar')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label>{{ __('Book title (English)') }}</label>
                        <input type="text" name="title_en" class="input" value="{{ old('title_en') }}" dir="ltr" required>
                        @error('title_en')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label>{{ __('Author (Arabic)') }}</label>
                        <input type="text" name="author_ar" class="input" value="{{ old('author_ar') }}" dir="rtl" required>
                        @error('author_ar')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label>{{ __('Author (English)') }}</label>
                        <input type="text" name="author_en" class="input" value="{{ old('author_en') }}" dir="ltr" required>
                        @error('author_en')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label>{{ __('Category') }}</label>
                        <select name="category_id" class="input" required>
                            <option value="">—</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['id'] }}" @selected((int) old('category_id') === $cat['id'])>{{ $cat['name'] }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label>{{ __('Available quantity') }}</label>
                        <input type="number" name="available_quantity" class="input" value="{{ old('available_quantity') }}" min="0" required>
                        @error('available_quantity')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label>{{ __('Price') }}</label>
                        <input type="number" name="price" class="input" value="{{ old('price') }}" min="0" required>
                        @error('price')<div class="error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="field">
                    <label>{{ __('Description (Arabic)') }}</label>
                    <textarea name="description_ar" class="input" dir="rtl">{{ old('description_ar') }}</textarea>
                    @error('description_ar')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>{{ __('Description (English)') }}</label>
                    <textarea name="description_en" class="input" dir="ltr">{{ old('description_en') }}</textarea>
                    @error('description_en')<div class="error">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-outline" onclick="this.closest('dialog').close()">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-accent">{{ __('Save') }}</button>
            </div>
        </form>
    </dialog>
@endsection

@if ($errors->any())
    @push('scripts')
        <script>document.getElementById('add-book').showModal();</script>
    @endpush
@endif
