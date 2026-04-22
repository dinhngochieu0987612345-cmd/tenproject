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
}
