<?php

namespace App\Http\Controllers;

use App\Models\Cashbox;
use App\Models\CustomerPayment;
use App\Models\Sale;
use App\Services\CustomerPaymentService;
use Illuminate\Http\Request;

class CustomerPaymentController extends Controller
{
    protected $customerPaymentService;

    public function __construct(CustomerPaymentService $customerPaymentService)
    {
        $this->customerPaymentService = $customerPaymentService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = CustomerPayment::with(['sale.customer', 'cashbox', 'user'])->latest('payment_date')->paginate(10);
        return view('dashboard.customer-payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sales = Sale::where('status', 'completed')->with('customer')->latest()->get()
            ->map(function ($sale) {
                $sale->remaining_amount =
                    $this->customerPaymentService->calculateRemainingAmount($sale);
                return $sale;
            })
            ->filter(function ($sale) {
                return $sale->remaining_amount > 0;
            })->values();

        $cashboxes = Cashbox::where('is_active', true)->with('branch')->orderBy('name')->get();

        return view('dashboard.customer-payments.create', compact('sales', 'cashboxes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'sale_id' => 'required|exists:sales,id',
        ]);

        $payment = $this->customerPaymentService->registerPayment($data['sale_id'],
            $request->all() );

        return redirect()->route('customer-payments.show', $payment)
            ->with('success', 'Customer payment registered successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerPayment $customerPayment)
    {
        $customerPayment->load(['sale.customer', 'cashbox', 'user', 'cashTransactions']);
        return view('dashboard.customer-payments.show', compact('customerPayment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerPayment $customerPayment)
    {
        abort(403, 'Customer payments cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomerPayment $customerPayment)
    {
        abort(403, 'Customer payments cannot be updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerPayment $customerPayment)
    {
        abort(403, 'Customer payments cannot be deleted.');
    }
}
