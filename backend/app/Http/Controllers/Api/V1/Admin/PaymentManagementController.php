<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentManagementController extends Controller
{
    public function __construct(private PaymentService $service) {}

    public function index()
    {
        $payments = Payment::with('order:id,order_number')->latest()->paginate(15);
        return response()->json(['data' => $payments]);
    }

    public function verify(Request $request, Payment $payment)
    {
        $data    = $request->validate(['approve' => 'required|boolean']);
        $payment = $this->service->verify($payment, $data['approve']);
        return response()->json(['data' => $payment]);
    }
}
