<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        return view('calculator');
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'a' => 'required|numeric',
            'b' => 'required|numeric',
            'operation' => 'required|in:linear,add,subtract,multiply,divide'
        ], [
            'a.required' => 'Hệ số a không được để trống.',
            'a.numeric' => 'Hệ số a phải là một giá trị số hợp lệ.',
            'b.required' => 'Hệ số b không được để trống.',
            'b.numeric' => 'Hệ số b phải là một giá trị số hợp lệ.',
            'operation.required' => 'Vui lòng chọn phép tính cần thực hiện.',
            'operation.in' => 'Phép tính được chọn không hợp lệ.'
        ]);

        $a = $request->input('a');
        $b = $request->input('b');
        $operation = $request->input('operation');

        $result = null;

        switch ($operation) {
            case 'linear':
                if ($a == 0) {
                    if ($b == 0) {
                        $result = 'Phương trình có vô số nghiệm';
                    } else {
                        $result = 'Phương trình vô nghiệm';
                    }
                } else {
                    $x = -$b / $a;
                    $result = 'Nghiệm của phương trình x = ' . number_format($x, 2);
                }
                break;
            case 'add':
                $result = 'Tổng: ' . number_format($a + $b, 2);
                break;
            case 'subtract':
                $result = 'Hiệu: ' . number_format($a - $b, 2);
                break;
            case 'multiply':
                $result = 'Tích: ' . number_format($a * $b, 2);
                break;
            case 'divide':
                if ($b == 0) {
                    $result = 'Không thể chia cho 0';
                } else {
                    $result = 'Thương: ' . number_format($a / $b, 2);
                }
                break;
        }

        return view('calculator', compact('a', 'b', 'operation', 'result'));
    }
}
