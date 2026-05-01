<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Http\Traits\QueryTraits;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    use QueryTraits;
    public function index(Request $request)
    {
        $purchases = Purchase::with(['submissions.user', 'rcic', 'servicess', 'form'])
            ->latest()
            ->get();

        // dd($purchases);

        $user = $this->getUser();
        $username = $this->getUserName();

        return view('admin.purchases.index', compact('purchases', 'user', 'username'));
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['submissions.user', 'rcic', 'servicess', 'form']);
        return view('admin.purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        $purchase->load(['submissions.user', 'rcic', 'servicess', 'form']);
        $user = $this->getUser();
        $username = $this->getUserName();
        return view('admin.purchases.edit', compact('purchase', 'user', 'username'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        try {
            // Only allow updating safe admin fields; ignore unknowns gracefully
            $data = $request->only([
                'meeting_link',
                'meeting_time',
                'commission'
            ]);

            // Filter out null entries to avoid overwriting unintentionally
            $data = array_filter($data, function ($v) {
                return !is_null($v);
            });

            $purchase->update($data);

            return response()->json([
                'success' => true,
                'status' => 'success',
                'message' => 'Purchase updated successfully',
                'redirect' => route('purchases.edit', $purchase)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating purchase: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Purchase $purchase)
    {
        try {
            $purchase->delete();
            return response()->json([
                'success' => true,
                'message' => 'Purchase deleted successfully',
                'redirect' => route('purchases.index')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting purchase: ' . $e->getMessage()
            ], 500);
        }
    }
}
