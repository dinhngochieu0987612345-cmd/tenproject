@extends('layouts.food')

@section('title', $food->name)

@section('content')

    <div class="detail-container">
        <div class="detail-img">
            <img src="{{ str_contains($food->image, 'http') ? $food->image : (Str::startsWith($food->image, 'img/') ? asset($food->image) : asset('storage/' . $food->image)) }}" alt="{{ $food->name }}">
        </div>

        <div class="detail-info">
            <p class="detail-category">{{ $food->category }}</p>
            <h2 class="detail-name">{{ $food->name }}</h2>

            <div class="detail-price-box">
                <span style="font-size: 32px; font-weight: 800; color: var(--primary-color);">{{ $food->price }}</span>
                @if($food->old_price)
                    <span class="old-price" style="font-size: 18px;">{{ $food->old_price }}</span>
                @endif
            </div>

            <p class="detail-desc">
                {{ $food->description }}
            </p>

            <div class="nutrients">
                <div class="nutrient-item">
                    <div class="nutrient-dot"></div>
                    <span>{{ $food->sodium ?? '10mg' }} Sodium</span>
                </div>
                <div class="nutrient-item">
                    <div class="nutrient-dot"></div>
                    <span>{{ $food->fiber ?? '2g' }} Fiber</span>
                </div>
                <div class="nutrient-item">
                    <div class="nutrient-dot"></div>
                    <span>{{ $food->vitamin_c ?? '17mg' }} Vitamin C</span>
                </div>
            </div>

            <a href="{{ route('food.index') }}" class="btn-detail" style="margin-top: 40px;">TRỞ VỀ DANH SÁCH</a>
        </div>
    </div>

@endsection
