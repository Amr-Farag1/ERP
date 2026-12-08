<?php

namespace App\Http\Controllers;

use App\Models\Cashbox;
use App\Models\Purchase;
use App\Models\SupplierPayment;
use App\Services\SupplierPaymentService;
use Illuminate\Http\Request;

class SupplierPaymentController extends Controller
{
    protected $supplierPaymentService;

    public function __construct(SupplierPaymentService $supplierPaymentService)
    {
        $this->supplierPaymentService = $supplierPaymentService;
    }

    public function index()
    {
        $payments = SupplierPayment::with(['purchase.supplier', 'cashbox', 'user',])->latest('payment_date')->paginate(10);
        return view('dashboard.supplier-payments.index', compact('payments'));
    }

    public function create()
    {
        $purchases = Purchase::where('status', 'completed')->with(['supplier', 'purchaseReturns'])->latest()->get();

        foreach ($purchases as $purchase) {
            $returnedAmount = 0;
            foreach ($purchase->purchaseReturns as $return) {

                if ($return->status === 'completed') {
                    $returnedAmount += $return->total;
                }

            }
            $purchase->remaining_amount =
                $purchase->total - $purchase->paid_amount - $returnedAmount;
        }

        $cashboxes = Cashbox::where('is_active', true)->with('branch')->get();

        return view('dashboard.supplier-payments.create', compact('purchases', 'cashboxes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
        ]);

        $payment = $this->supplierPaymentService->registerPayment(
            $data['purchase_id'],
            $request->all()
        );

        return redirect()->route('supplier-payments.show', $payment)
            ->with('success', 'Supplier payment registered successfully.');
    }

    public function show(SupplierPayment $supplierPayment)
    {
        $supplierPayment->load([
            'purchase.supplier',
            'cashbox',
            'user',
            'cashTransactions',
        ]);

        return view('dashboard.supplier-payments.show', compact('supplierPayment'));
    }

    public function edit(SupplierPayment $supplierPayment)
    {
        abort(403, 'Supplier payments cannot be edited.');
    }

    public function update(Request $request, SupplierPayment $supplierPayment)
    {
        abort(403, 'Supplier payments cannot be updated.');
    }

    public function destroy(SupplierPayment $supplierPayment)
    {
        abort(403, 'Supplier payments cannot be deleted.');
    }
}
