@extends('layouts.food')

@section('title', 'Thêm Sản Phẩm Mới')

@section('content')

    <div class="form-section">
        <h2 class="form-title">THÊM MÓN ĂN MỚI</h2>

        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('food.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="name">Tên món ăn</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" 
                       style="{{ $errors->has('name') ? 'border-color: #e53935;' : '' }}">
                @error('name')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="category">Danh mục</label>
                <select name="category" id="category" 
                        style="{{ $errors->has('category') ? 'border-color: #e53935;' : '' }}">
                    <option value="">Chọn danh mục</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Giá bán (ví dụ: 12.000₫)</label>
                <input type="text" name="price" id="price" value="{{ old('price') }}" 
                       style="{{ $errors->has('price') ? 'border-color: #e53935;' : '' }}">
                @error('price')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="old_price">Giá cũ (nếu có)</label>
                <input type="text" name="old_price" id="old_price" value="{{ old('old_price') }}">
            </div>

            <div class="form-group">
                <label for="description">Mô tả sản phẩm</label>
                <textarea name="description" id="description" rows="5" 
                          style="{{ $errors->has('description') ? 'border-color: #e53935;' : '' }}">{{ old('description') }}</textarea>
                @error('description')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Hình ảnh (URL hoặc upload)</label>
                <input type="text" name="image" id="image" value="{{ old('image', 'https://via.placeholder.com/300x200') }}">
            </div>

            <button type="submit" class="btn-detail" style="width: 100%; padding: 15px; border: none; cursor: pointer;">
                LƯU MÓN ĂN
            </button>
        </form>
    </div>

@endsection
