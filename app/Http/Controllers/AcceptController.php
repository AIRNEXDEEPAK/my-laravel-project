<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Accept;
    use App\Models\Platform;
    use App\Models\Product;
    use App\Models\ReturnModel;
    use Illuminate\Validation\Rule;


    class AcceptController extends Controller
    {
  public function index(Request $request)
{
    $id = $request->query('id');

    $acceptsQuery = Accept::query();

    if ($id) {
        $acceptsQuery->where('return_models_id', $id);
    }

    $accepts = $acceptsQuery->with('returnModel')->latest()->get();

    $prefill = null;
    $selectedDeliveryType = null;
    $products = collect();
    $platforms = collect();

    if ($id) {
        $returnModel = ReturnModel::find($id);
        if ($returnModel) {
         
            $products = Product::where('id', $returnModel->product_id)->get();

            
            $platforms = Platform::where('id', $returnModel->platform_id)->get();
        }

        $prefill = Accept::where('return_models_id', $id)->first();
        if (!$prefill) {
            $prefill = $returnModel;
        }

        if ($prefill) {
            $selectedDeliveryType = $prefill->rto ?? null; 
        }
    } else {
        
        $products = Product::all();
        $platforms = Platform::all();
    }

    return view('accept', compact('accepts', 'platforms', 'products', 'id', 'prefill', 'selectedDeliveryType'));
}





public function store(Request $request)
{
    $request->validate([
        'product_id'        => 'required|exists:products,id',
        'platform_id'       => 'required|exists:platforms,id',
        'rto'               => 'required|string|max:255',
        'barcode'           => 'nullable|string|max:255|unique:accepts,barcode',
        'accepted_date'     => 'required|date',
        'scanned_quantity'  => 'nullable|integer|min:1',
    ]);

    $scannedQuantity = $request->input('scanned_quantity', 1);

    // Accept रिकॉर्ड बनाओ और status accepted रखो
    $accept = new Accept();
    $accept->product_id        = $request->product_id;
    $accept->platform_id       = $request->platform_id;
    $accept->rto               = $request->rto;
    $accept->barcode           = $request->barcode;
    $accept->return_models_id  = $request->return_models_id;
    $accept->accepted_date     = $request->accepted_date;
    $accept->status            = 'accepted';  
    $accept->save();

    // पहले return_models की मौजूदा quantity निकालो
    $returnModel = \DB::table('return_models')->where('id', $request->return_models_id)->first();

    // नई quantity निकालो (quantity - scannedQuantity)
    $newQuantity = $returnModel->quantity - $scannedQuantity;
    if ($newQuantity < 0) $newQuantity = 0;  // नेगेटिव न हो

    // Update data तैयार करो
    $updateData = [
        'quantity' => $newQuantity,
        'rto' => $request->rto,
    ];

    // अगर quantity 0 हो गई हो तो status भी update करो
    if ($newQuantity == 0) {
        $updateData['status'] = 'accepted';
    }

    // return_models टेबल अपडेट करो
    \DB::table('return_models')
        ->where('id', $request->return_models_id)
        ->update($updateData);

    // **Products की stock बढ़ाओ (decrement की जगह increment)**
    \DB::table('products')
        ->where('id', $request->product_id)
        ->increment('stock', $scannedQuantity);

    // अगला id तय करो
    if ($newQuantity > 0) {
        $nextId = $request->return_models_id;
    } else {
        $nextId = $request->return_models_id + 1;
    }

    return response()->json([
        'message'  => 'Accept entry created successfully',
        'next_url' => url('/accepts?id=' . $nextId)
    ]);
}


        public function show($id)
    {
        $accept = Accept::with(['product', 'platform'])->find($id);

        if (!$accept) {
            // If no Accept record, maybe fallback to ReturnModel data? 
            $return = \App\Models\ReturnModel::with(['product', 'platform'])->findOrFail($id);

            return response()->json([
                'id' => $return->id,
                'product_id' => $return->product_id,
                'platform_id' => $return->platform_id,
                'quantity' => $return->quantity,
                'status' => $return->status,
                'product_name' => $return->product->productname ?? '',
                'platform_name' => $return->platform->name ?? '',
                'accepted' => false,
            ]);
        }

        return response()->json([
            'id' => $accept->id,
            'product_id' => $accept->product_id,
            'platform_id' => $accept->platform_id,
            'barcode' => $accept->barcode,
            'accepted_date' => $accept->accepted_date->format('Y-m-d'),
            'status' => $accept->status,
            'product_name' => $accept->product->productname ?? '',
            'platform_name' => $accept->platform->name ?? '',
            'accepted' => true,
        ]);
    }

        public function destroy($id)
        {
            $accept = Accept::findOrFail($id);
            $accept->delete();

            return redirect()->route('accepts.index')->with('success', 'Accepted request deleted successfully.');
        }
    }
