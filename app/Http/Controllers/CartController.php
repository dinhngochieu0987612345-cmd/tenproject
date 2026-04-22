<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Cart;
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
        $bill->total = $cart->totalPrice;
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

        Session::forget('cart');
        return redirect()->route('home')->with('thongbao', 'Đặt hàng thành công');
    }
}
