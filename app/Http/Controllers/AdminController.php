<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\ProductType;
use App\Models\Bill;

class AdminController extends Controller
{
    public function getIndex()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    /* Product Management */
    public function getDeleteProduct($id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Xóa sản phẩm thành công');
        }
        return redirect()->back()->with('error', 'Không tìm thấy sản phẩm');
    }

    /* User Management */
    public function getListUser() {
        $users = User::all();
        return view('admin.user.list', compact('users'));
    }

    public function getDeleteUser($id) {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->back()->with('success', 'Xóa người dùng thành công');
        }
        return redirect()->back()->with('error', 'Không tìm thấy người dùng');
    }

    /* Product Type Management */
    public function getListType() {
        $types = ProductType::all();
        return view('admin.type.list', compact('types'));
    }

    public function getDeleteType($id) {
        $type = ProductType::find($id);
        if ($type->products()->count() > 0) {
            return redirect()->back()->with('error', 'Không thể xóa loại sản phẩm đang có sản phẩm');
        }
        if ($type) {
            $type->delete();
            return redirect()->back()->with('success', 'Xóa loại sản phẩm thành công');
        }
        return redirect()->back()->with('error', 'Không tìm thấy loại sản phẩm');
    }

    /* Bill (Order) Management */
    public function getListBill() {
        $bills = Bill::with('customer')->orderBy('created_at', 'desc')->get();
        return view('admin.bill.list', compact('bills'));
    }

    public function getDeleteBill($id) {
        $bill = Bill::find($id);
        if ($bill) {
            $bill->bill_detail()->delete();
            $bill->delete();
            return redirect()->back()->with('success', 'Xóa đơn hàng thành công');
        }
        return redirect()->back()->with('error', 'Không tìm thấy đơn hàng');
    }
}
