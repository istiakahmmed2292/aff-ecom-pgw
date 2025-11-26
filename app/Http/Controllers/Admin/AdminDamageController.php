<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Damage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDamageController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display damages
     */
    public function index()
    {
        $damages = Damage::with(['product', 'reporter'])
            ->orderBy('damage_date', 'desc')
            ->paginate(20);

        return view('admin.damages.index', compact('damages'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $products = Product::where('is_active', true)->get();

        return view('admin.damages.create', compact('products'));
    }

    /**
     * Store damage record
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'loss_amount' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
            'description' => 'nullable|string',
            'damage_date' => 'required|date',
        ]);

        try {
            Damage::create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'loss_amount' => $request->loss_amount,
                'reason' => $request->reason,
                'description' => $request->description,
                'damage_date' => $request->damage_date,
                'reported_by' => Auth::id(),
            ]);

            // Update product stock
            $product = Product::findOrFail($request->product_id);
            $product->decrement('stock_quantity', $request->quantity);

            return redirect()->route('admin.damages.index')
                ->with('success', 'Damage record created successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Delete damage record
     */
    public function destroy(int $damageId)
    {
        try {
            $damage = Damage::findOrFail($damageId);
            
            // Restore stock
            $damage->product->increment('stock_quantity', $damage->quantity);
            
            $damage->delete();

            return back()->with('success', 'Damage record deleted successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
