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


    @if($keyword)
        <div class="search-info" style="margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
            <p style="font-size: 18px;">Tìm thấy <strong>{{ $foods->count() }}</strong> sản phẩm cho từ khóa: <span style="color: var(--primary-color);">"{{ $keyword }}"</span></p>
            <a href="{{ route('food.index') }}" style="font-size: 14px; color: var(--text-muted); text-decoration: none;">&times; Xóa tìm kiếm</a>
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
