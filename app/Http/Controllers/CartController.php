<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Cart;
use App\Wishlist;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function getAddToCart(Request $request, $id) {
        $product = Product::find($id);
        if(!$product) return redirect()->back()->with('error', 'Sản phẩm không tồn tại!');

        $quantity = $request->has('quantity') ? (int)$request->quantity : 1;
        if ($quantity <= 0) $quantity = 1;

        $oldCart = Session('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->add($product, $id, $quantity);
        $request->session()->put('cart', $cart);

        return redirect()->back()->with('thongbao', 'Đã thêm '. $quantity .' sản phẩm vào giỏ hàng');
    }

    public function getDelItemCart($id) {
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        if($oldCart) {
            $cart = new Cart($oldCart);
            $cart->removeItem($id);
            if(count($cart->items) > 0) {
                Session::put('cart', $cart);
            } else {
                Session::forget('cart');
            }
        }
        return redirect()->back();
    }

    public function getIncreaseItemCart($id) {
        $product = Product::find($id);
        if(!$product) return redirect()->back();

        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        if($oldCart) {
            $cart = new Cart($oldCart);
            $cart->add($product, $id, 1);
            Session::put('cart', $cart);
        }
        return redirect()->back();
    }

    public function getReduceItemCart($id) {
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        if($oldCart) {
            $cart = new Cart($oldCart);
            if(array_key_exists($id, $cart->items)) {
                $cart->reduceByOne($id);
                if(count($cart->items) > 0) {
                    Session::put('cart', $cart);
                } else {
                    Session::forget('cart');
                }
            }
        }
        return redirect()->back();
    }

    public function getCart() {
        if (!Session::has('cart')) {
            return view('pages.shopping_cart');
        }
        $oldCart = Session::get('cart');
        $cart = new Cart($oldCart);
        return view('pages.shopping_cart', ['product_cart' => $cart->items, 'totalPrice' => $cart->totalPrice, 'totalQty' => $cart->totalQty]);
    }

    public function getCheckout() {
        if (!Session::has('cart')) {
            return redirect()->route('home');
        }
        $oldCart = Session::get('cart');
        $cart = new Cart($oldCart);
        return view('pages.checkout', ['product_cart' => $cart->items, 'totalPrice' => $cart->totalPrice, 'totalQty' => $cart->totalQty]);
    }

    public function postCheckout(Request $request) {
        $cart = Session::get('cart');
        $shipping_fee = 30000;
        $discount = 0;
        $coupon_code = $request->coupon;

        if ($coupon_code) {
            $coupon = \App\Models\Coupon::where('code', $coupon_code)
                                       ->where(function($query) {
                                           $query->whereNull('expiry_date')
                                                 ->orWhere('expiry_date', '>=', date('Y-m-d'));
                                       })->first();
            
            if ($coupon) {
                if ($coupon->type == 'percent') {
                    $discount = ($cart->totalPrice * $coupon->value) / 100;
                } else {
                    $discount = $coupon->value;
                }
            } else {
                return redirect()->back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn');
            }
        }

        $customer = new Customer;
        $customer->name = $request->name;
        $customer->gender = $request->gender;
        $customer->email = $request->email;
        $customer->address = $request->address;
        $customer->phone_number = $request->phone;
        $customer->note = $request->notes ?? '';
        $customer->save();

        $bill = new Bill;
        $bill->id_customer = $customer->id;
        $bill->date_order = date('Y-m-d');
        $bill->shipping_fee = $shipping_fee;
        $bill->discount = $discount;
        $bill->coupon_code = $coupon_code;
        $bill->total = ($cart->totalPrice + $shipping_fee) - $discount;
        $bill->payment = $request->payment_method;
        $bill->note = $request->notes ?? '';
        $bill->save();

        foreach ($cart->items as $key => $value) {
            $bill_detail = new BillDetail;
            $bill_detail->id_bill = $bill->id;
            $bill_detail->id_product = $key;
            $bill_detail->quantity = $value['qty'];
            $bill_detail->unit_price = ($value['price'] / $value['qty']);
            $bill_detail->save();
        }

        // Gửi email thông báo
        try {
            \Illuminate\Support\Facades\Mail::to($request->email)->send(new \App\Mail\OrderConfirmation($bill));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Lỗi gửi mail: ' . $e->getMessage());
        }

        Session::forget('cart');
        Session::forget('applied_coupon');
        return redirect()->route('home')->with('thongbao', 'Đặt hàng thành công! Một email chi tiết đã được gửi đến bạn.');
    }

    public function postApplyCoupon(Request $request) {
        $coupon_code = $request->coupon;
        $totalPrice = $request->total;

        $coupon = \App\Models\Coupon::where('code', $coupon_code)
                                   ->where(function($query) {
                                       $query->whereNull('expiry_date')
                                             ->orWhere('expiry_date', '>=', date('Y-m-d'));
                                   })->first();

        if ($coupon) {
            $discount = 0;
            if ($coupon->type == 'percent') {
                $discount = ($totalPrice * $coupon->value) / 100;
            } else {
                $discount = $coupon->value;
            }

            Session::put('applied_coupon', $coupon_code);
            return response()->json([
                'success' => true,
                'discount' => $discount,
                'newTotal' => ($totalPrice + 30000) - $discount,
                'message' => 'Áp dụng mã giảm giá thành công!'
            ]);
        }

        Session::forget('applied_coupon');
        return response()->json([
            'success' => false,
            'message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn'
        ]);
    }

    public function getAddWishlist($id) {
        $product = Product::find($id);
        if(!$product) return redirect()->back();

        $oldWishlist = Session('wishlist') ? Session::get('wishlist') : null;
        $wishlist = new Wishlist($oldWishlist);
        if($wishlist->add($product, $id)) {
            $request = request();
            $request->session()->put('wishlist', $wishlist);
            return redirect()->back()->with('thongbao', 'Đã thêm vào danh sách yêu thích');
        }
        return redirect()->back()->with('thongbao', 'Sản phẩm đã có trong danh sách yêu thích');
    }

    public function getDelWishlist($id) {
        $oldWishlist = Session::has('wishlist') ? Session::get('wishlist') : null;
        if($oldWishlist) {
            $wishlist = new Wishlist($oldWishlist);
            $wishlist->removeItem($id);
            if(count($wishlist->items) > 0) {
                Session::put('wishlist', $wishlist);
            } else {
                Session::forget('wishlist');
            }
        }
        return redirect()->back()->with('thongbao', 'Đã xóa khỏi danh sách yêu thích');
    }

    public function getWishlist() {
        if (!Session::has('wishlist')) {
            return view('pages.wishlist', ['product_wishlist' => []]);
        }
        $oldWishlist = Session::get('wishlist');
        $wishlist = new Wishlist($oldWishlist);
        return view('pages.wishlist', ['product_wishlist' => $wishlist->items]);
    }
}
