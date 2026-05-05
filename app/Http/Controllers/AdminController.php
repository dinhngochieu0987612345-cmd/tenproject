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

    public function getUpdateBillStatus($id, $status) {
        $bill = Bill::with('customer')->find($id);
        if ($bill) {
            $bill->status = $status;
            $bill->save();

            // Ánh xạ tên trạng thái
            $statusMapping = [
                0 => 'Đang chờ xử lý',
                1 => 'Đang chuẩn bị',
                2 => 'Đang giao hàng',
                3 => 'Đã giao hàng',
                4 => 'Đã hủy'
            ];
            $statusName = $statusMapping[$status] ?? 'Cập nhật trạng thái';

            // Gửi email thông báo cho khách hàng
            if ($bill->customer && $bill->customer->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($bill->customer->email)->send(new \App\Mail\OrderStatusUpdated($bill, $statusName));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Lỗi gửi mail cập nhật trạng thái: ' . $e->getMessage());
                }
            }

            return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công và đã gửi email thông báo');
        }
        return redirect()->back()->with('error', 'Không tìm thấy đơn hàng');
    }

    /* Contact Management */
    public function getListContact() {
        $contacts = \App\Models\Contact::orderBy('created_at', 'desc')->get();
        return view('admin.contact.list', compact('contacts'));
    }

    public function postReplyContact(Request $request, $id) {
        $contact = \App\Models\Contact::find($id);
        if ($contact) {
            $replyContent = $request->reply_content;
            
            // Gửi email phản hồi
            try {
                \Illuminate\Support\Facades\Mail::raw($replyContent, function ($message) use ($contact) {
                    $message->to($contact->email)
                            ->subject('Phản hồi liên hệ từ Laptop Store: ' . ($contact->subject ?? 'Hỗ trợ khách hàng'));
                });
                
                // Cập nhật trạng thái
                $contact->status = 1;
                $contact->reply_content = $replyContent;
                $contact->save();
                
                return redirect()->back()->with('success', 'Đã gửi phản hồi thành công');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Lỗi gửi mail: ' . $e->getMessage());
            }
        }
        return redirect()->back()->with('error', 'Không tìm thấy thông tin liên hệ');
    }
}
