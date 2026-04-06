@extends('layouts.food')

@section('title', 'Sản Phẩm')

@section('content')

    <div class="categories-nav">
        <ul class="categories-list">
            <li><a href="{{ route('food.index') }}" class="{{ !isset($category) ? 'active' : '' }}">Tất cả</a></li>
            @foreach($categories as $cat)
                <li>
                    <a href="{{ route('food.index', ['category' => $cat]) }}" 
                       class="{{ (isset($category) && $category == $cat) ? 'active' : '' }}">
                        {{ $cat }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @if(session('success'))
        <div class="alert-success" style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 6px; margin-bottom: 25px; border-left: 5px solid #43a047;">
            {{ session('success') }}
        </div>
    @endif

    <div class="product-grid">
        @forelse($foods as $food)
            <div class="product-card">
                <div class="product-img">
                    <img src="{{ str_contains($food->image, 'http') ? $food->image : asset($food->image) }}" alt="{{ $food->name }}">
                </div>
                <div class="product-info">
                    <h3 class="product-name">{{ $food->name }}</h3>
                    <div class="product-price">
                        {{ $food->price }}
                        @if($food->old_price)
                            <span class="old-price">{{ $food->old_price }}</span>
                        @endif
                    </div>
                    <a href="{{ route('food.show', $food->id) }}" class="btn-detail">CHI TIẾT</a>
                </div>
            </div>
        @empty
            <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">Không tìm thấy sản phẩm nào.</p>
        @endforelse
    </div>

@endsection
