<?php

namespace App\Http\Controllers;

use App\Models\ReturnModel;  // Agar model ka naam 'Return' ho to 'Return' Laravel me reserved hai, toh model ka naam kuch alag rakho, yahan 'ReturnModel' liya
use Illuminate\Http\Request;
use App\Models\Platform;
use App\Models\Product;
use Illuminate\Support\Facades\DB;


class ReturnController extends Controller
{

public function index(Request $request)
{
    $platformId = $request->get('platform_id');

  
    $orderedProductIds = \App\Models\Order::pluck('product_id')->unique()->toArray();

   
    $returns = ReturnModel::with(['platform', 'product'])
        ->when($platformId, function ($query) use ($platformId) {
            $query->where('platform_id', $platformId);
        })
        ->whereIn('product_id', $orderedProductIds)
        ->paginate(500); 


    $platforms = Platform::all();
    $products = Product::whereIn('id', $orderedProductIds)->get();

    return view('refund', compact('returns', 'platforms', 'products', 'platformId'));
}



public function accept($id)
{
    $return = ReturnModel::findOrFail($id);

    $return->status = 'accepted';
    $return->save();

    // View page show
    return view('accept', [
        'return' => $return,
        'message' => 'Return request has been accepted successfully.'
    ]);
}


    // Return create form dikhana
    public function create()
    {
        // Agar products aur platforms chahiye toh yahan fetch karo
        // $products = Product::all();
        // $platforms = Platform::all();

        return view('returns.create'); // , compact('products', 'platforms'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'product_id'  => 'required|exists:products,id',
        'platform_id' => 'required|exists:platforms,id',
        'quantity'    => 'required|integer|min:1',
        'status'      => 'nullable|string',  
    ]);

    $validated['status'] = $validated['status'] ?? 'pending';

    DB::transaction(function () use ($validated) {

        // Pehle existing return check karo
        $existingReturn = ReturnModel::where('product_id', $validated['product_id'])
            ->where('platform_id', $validated['platform_id'])
            ->where('status', $validated['status'])
            ->first();

        if ($existingReturn) {
            // Quantity add karo
            $newReturnQuantity = $existingReturn->quantity + $validated['quantity'];
            $existingReturn->update([
                'quantity' => $newReturnQuantity
            ]);
        } else {
            // Naya return record banao
            ReturnModel::create([
                'product_id'  => $validated['product_id'],
                'platform_id' => $validated['platform_id'],
                'status'      => $validated['status'],
                'quantity'    => $validated['quantity']
            ]);
        }

        // Order quantity ko kam karna hai (agar zarurat hai)
        $order = \App\Models\Order::where('product_id', $validated['product_id'])->first();

        if ($order) {
            $newOrderQuantity = $order->quantity - $validated['quantity'];
            if ($newOrderQuantity < 0) $newOrderQuantity = 0; // Negative quantity na ho

            $order->update(['quantity' => $newOrderQuantity]);
        }

        // ***Product stock update nahi karna Return create karte waqt***
    });

    return redirect()->route('returns.index')
        ->with('success', $validated['quantity'].' return process ho gayi.');
}




    // Ek return ki detail dikhana
    public function show(ReturnModel $return)
    {
        return view('returns.show', compact('return'));
    }

    // Return edit form dikhana
    public function edit(ReturnModel $return)
    {
        return view('returns.edit', compact('return'));
    }

    // Update karna
    public function update(Request $request, ReturnModel $return)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'status'   => 'required|string',
        ]);

        $return->update($validated);

        return redirect()->route('returns.index')->with('success', 'Return request updated successfully.');
    }

    // Delete karna (optional)
    public function destroy(ReturnModel $return)
    {
        $return->delete();
        return redirect()->route('returns.index')->with('success', 'Return request deleted.');
    }

    // Extra: Status confirm karne ke liye (jab machine scan kare)
    public function confirm(ReturnModel $return)
    {
        $return->status = 'confirmed';
        $return->save();

        return response()->json(['message' => 'Return confirmed successfully.']);
    }
}
