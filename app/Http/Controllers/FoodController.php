<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Http\Requests\FoodRequest;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $keyword = $request->get('key');
        
        $query = Food::query();

        if ($category) {
            $query->where('category', $category);
        }
        
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%$keyword%")
                  ->orWhere('description', 'like', "%$keyword%");
            });
        }

        $foods = $query->get();
        
        $categories = ['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'];
        
        return view('food.index', compact('foods', 'categories', 'category', 'keyword'));
    }

    public function create()
    {
        $categories = ['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'];
        return view('food.create', compact('categories'));
    }

    public function store(FoodRequest $request)
    {
        $data = $request->validated();
        
        // Handle image if provided
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('foods', 'public');
            $data['image'] = $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->get('image');
        }

        Food::create($data);

        return redirect()->route('food.index')->with('success', 'Món ăn đã được thêm thành công!');
    }

    public function show($id)
    {
        $food = Food::findOrFail($id);
        return view('food.show', compact('food'));
    }

    public function edit($id)
    {
        $food = Food::findOrFail($id);
        $categories = ['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'];
        return view('food.edit', compact('food', 'categories'));
    }

    public function update(FoodRequest $request, $id)
    {
        $food = Food::findOrFail($id);
        $data = $request->validated();
        
        // Handle image if provided
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('foods', 'public');
            $data['image'] = $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->get('image');
        }

        $food->update($data);

        return redirect()->route('food.index')->with('success', 'Món ăn đã được cập nhật thành công!');
    }

    public function destroy($id)
    {
        $food = Food::findOrFail($id);
        $food->delete();

        return redirect()->route('food.index')->with('success', 'Món ăn đã được xóa thành công!');
    }
}
