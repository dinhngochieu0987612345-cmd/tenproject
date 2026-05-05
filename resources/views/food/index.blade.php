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
                    <img src="{{ str_contains($food->image, 'http') ? $food->image : (Str::startsWith($food->image, 'img/') ? asset($food->image) : asset('storage/' . $food->image)) }}" alt="{{ $food->name }}">
                </div>
                <div class="product-info">
                    <h3 class="product-name">{{ $food->name }}</h3>
                    <div class="product-price">
                        {{ $food->price }}
                        @if($food->old_price)
                            <span class="old-price">{{ $food->old_price }}</span>
                        @endif
                    </div>
                    <div style="display: flex; gap: 5px; margin-top: 15px;">
                        <a href="{{ route('food.show', $food->id) }}" class="btn-detail" style="flex: 1; text-align: center; padding: 10px 5px; font-size: 13px;">CHI TIẾT</a>
                        <a href="{{ route('food.edit', $food->id) }}" class="btn-detail" style="flex: 1; text-align: center; background-color: #ffb300; color: #fff; padding: 10px 5px; font-size: 13px;">SỬA</a>
                        <form action="{{ route('food.destroy', $food->id) }}" method="POST" style="flex: 1; margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-detail" style="width: 100%; height: 100%; text-align: center; background-color: #e53935; color: white; padding: 10px 5px; font-size: 13px; border: none; cursor: pointer; border-radius: 4px;" onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này này?')">XÓA</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">Không tìm thấy sản phẩm nào.</p>
        @endforelse
    </div>

@endsection
