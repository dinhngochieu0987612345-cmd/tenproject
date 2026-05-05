<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function getIndex()
    {
        $new_products = Product::where('new', 1)->paginate(4, ['*'], 'new_page');
        $promotion_products = Product::where('promotion_price', '<>', 0)->paginate(4, ['*'], 'promo_page');
        $all_products = Product::paginate(8, ['*'], 'all_page');
        
        return view('pages.index', compact('new_products', 'promotion_products', 'all_products'));
    }

    public function getLoaiSp($id) {
        $products_by_type = Product::where('id_type', $id)->paginate(6);
        $other_types = \App\Models\ProductType::where('id', '<>', $id)->get();
        $best_sellers = Product::where('new', 0)->take(4)->get();
        $type_name = \App\Models\ProductType::find($id)->name;

        return view('pages.loaisanpham', compact('products_by_type', 'other_types', 'best_sellers', 'type_name'));
    }

    public function getProduct($id) {
        $product = Product::find($id);
        if (!$product) return redirect()->route('home');
        
        $related_products = Product::where('id_type', $product->id_type)->where('id', '<>', $id)->take(3)->get();
        $best_sellers = Product::where('new', 0)->take(4)->get();
        $new_products = Product::where('new', 1)->take(4)->get();

        return view('pages.product', compact('product', 'related_products', 'best_sellers', 'new_products'));
    }

    public function getLogin() {
        return view('pages.dangnhap');
    }

    public function getSignin() {
        return view('pages.dangki');
    }

    public function postSignin(Request $req) {
        $req->validate(
            [
                'email'=>'required|email|unique:users,email',
                'password'=>'required|min:6|max:20',
                'fullname'=>'required',
                're_password'=>'required|same:password'
            ],
            [
                'email.required'=>'Vui lòng nhập email',
                'email.email'=>'Không đúng định dạng email',
                'email.unique'=>'Email đã có người sử dụng',
                'password.required'=>'Vui lòng nhập mật khẩu',
                're_password.same'=>'Mật khẩu không giống nhau',
                'password.min'=>'Mật khẩu ít nhất 6 kí tự'
            ]);
        $user = new User();
        $user->full_name = $req->fullname;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->phone = $req->phone;
        $user->address = $req->address;
        $user->save();
        return redirect()->back()->with('thanhcong','Tạo tài khoản thành công');
    }

    public function postLogin(Request $req) {
        $req->validate(
            [
                'email'=>'required|email',
                'password'=>'required|min:6|max:20'
            ],
            [
                'email.required'=>'Vui lòng nhập email',
                'email.email'=>'Email không đúng định dạng',
                'password.required'=>'Vui lòng nhập mật khẩu',
                'password.min'=>'Mật khẩu ít nhất 6 kí tự',
                'password.max'=>'Mật khẩu không quá 20 kí tự'
            ]
        );
        $credentials = array('email'=>$req->email,'password'=>$req->password);
        if(Auth::attempt($credentials)){
            return redirect()->route('home')->with(['flag'=>'success','message'=>'Đăng nhập thành công']);
        }
        else{
            return redirect()->back()->with(['flag'=>'danger','message'=>'Đăng nhập không thành công']);
        }
    }

    public function postLogout() {
        Auth::logout();
        return redirect()->route('home');
    }

    public function getSearch(Request $req) {
        $product = Product::where('name', 'like', '%' . $req->key . '%')
                            ->orWhere('unit_price', $req->key)
                            ->get();
        return view('pages.search', compact('product'));
    }

    public function getTrackOrder() {
        if (!Auth::check()) {
            return redirect()->route('login')->with(['flag' => 'danger', 'message' => 'Vui lòng đăng nhập để theo dõi đơn hàng']);
        }

        $email = Auth::user()->email;
        $bills = \App\Models\Bill::whereHas('customer', function($query) use ($email) {
            $query->where('email', $email);
        })->with('bill_detail.product')->orderBy('created_at', 'desc')->get();

        return view('pages.track_order', compact('bills'));
    }

    public function getEditOrder($id) {
        if (!Auth::check()) return redirect()->route('login');
        
        $bill = \App\Models\Bill::where('id', $id)->first();
        if (!$bill) return redirect()->back()->with('error', 'Không tìm thấy đơn hàng');

        // Check if the order belongs to the user (via email)
        if ($bill->customer->email != Auth::user()->email) {
            return redirect()->back()->with('error', 'Bạn không có quyền sửa đơn hàng này');
        }

        // Check status (only allow edit if status < 2)
        if ($bill->status >= 2) {
            return redirect()->back()->with('error', 'Đơn hàng đang giao hoặc đã hoàn thành, không thể sửa thông tin');
        }

        return view('pages.edit_order', compact('bill'));
    }

    public function postEditOrder(Request $req, $id) {
        $bill = \App\Models\Bill::find($id);
        if (!$bill) return redirect()->back();

        if ($bill->status >= 2) return redirect()->back();

        $customer = $bill->customer;
        $customer->name = $req->name;
        $customer->address = $req->address;
        $customer->phone_number = $req->phone;
        $customer->note = $req->note;
        $customer->save();

        return redirect()->route('track_order')->with('thanhcong', 'Cập nhật thông tin đơn hàng thành công');
    }

    public function getContact() {
        return view('pages.contact');
    }

    public function postContact(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'message' => 'required'
        ]);

        \App\Models\Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 0
        ]);

        return redirect()->back()->with('thongbao', 'Gửi liên hệ thành công! Chúng tôi sẽ sớm phản hồi bạn.');
    }
}
