@include('layouts.header')

<div class="content">

  {{-- EDIT PRODUCT FORM --}}
  <form action="{{ route('products.update', $product->id) }}" method="POST" class="mb-9">
      @csrf
      @method('PUT')

      <div class="row g-3 flex-between-end mb-5">
        <div class="col-auto">
          <h2 class="mb-2">Edit Product</h2>
          <h5 class="text-body-tertiary fw-semibold">Update your product details</h5>
        </div>
        <div class="col-auto"><button class="btn btn-primary mb-2 mb-sm-0" type="submit">Update Product</button></div>
      </div>

      <div class="row g-5">
        <div class="col-12 col-xl-8">
          <h4 class="mb-3">Product Name</h4>
          <input name="productname" class="form-control mb-5" type="text" placeholder="Write Name here..." value="{{ $product->productname }}" />

          <h4 class="mb-3">Inventory</h4>
          <div class="row g-0 border-top border-bottom">
            <div class="col-sm-4">
              <div class="nav flex-sm-column border-bottom border-bottom-sm-0 border-end-sm fs-9 vertical-tab h-100 justify-content-between" role="tablist" aria-orientation="vertical">
                <a class="nav-link border-end border-end-sm-0 border-bottom-sm text-center text-sm-start cursor-pointer outline-none d-sm-flex align-items-sm-center active" id="pricingTab" data-bs-toggle="tab" data-bs-target="#pricingTabContent" role="tab" aria-controls="pricingTabContent" aria-selected="true">
                  <span class="me-sm-2 fs-4 nav-icons" data-feather="tag"></span><span class="d-none d-sm-inline">Pricing</span>
                </a>
                <a class="nav-link border-end border-end-sm-0 border-bottom-sm text-center text-sm-start cursor-pointer outline-none d-sm-flex align-items-sm-center" id="restockTab" data-bs-toggle="tab" data-bs-target="#restockTabContent" role="tab" aria-controls="restockTabContent" aria-selected="false">
                  <span class="me-sm-2 fs-4 nav-icons" data-feather="package"></span><span class="d-none d-sm-inline">Restock</span>
                </a>
                <a class="nav-link text-center text-sm-start cursor-pointer outline-none d-sm-flex align-items-sm-center" id="advancedTab" data-bs-toggle="tab" data-bs-target="#advancedTabContent" role="tab" aria-controls="advancedTabContent" aria-selected="false">
                  <span class="fas fa-hashtag fs-4 me-sm-2 nav-icons"></span><span class="d-none d-sm-inline">SKU</span>
                </a>
              </div>
            </div>

            <div class="col-sm-8">
              <div class="tab-content py-3 ps-sm-4 h-100">

                {{-- Pricing --}}
                <div class="tab-pane fade show active" id="pricingTabContent" role="tabpanel">
                  <h4 class="mb-3 d-sm-none">Pricing</h4>
                  <div class="row g-3">
                    <div class="col-12 col-lg-6">
                      <h5 class="mb-2 text-body-highlight">Price</h5>
                      <input name="price" class="form-control" type="text" placeholder="₹" value="{{ $product->price }}" />
                    </div>
                  </div>
                </div>

                {{-- Stock --}}
                <div class="tab-pane fade h-100" id="restockTabContent" role="tabpanel" aria-labelledby="restockTab">
                  <div class="d-flex flex-column h-100">
                    <h5 class="mb-3 text-body-highlight">Add to Stock</h5>
                    <div class="row g-3 flex-1 mb-4">
                      <div class="col-sm-7">
                        <input class="form-control" name="stock" type="number" placeholder="Quantity" value="{{ $product->stock }}" />
                      </div>
                      <div class="col-sm">
                        <button class="btn btn-primary" type="button"><span class="fa-solid fa-check me-1 fs-10"></span>Confirm</button>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- SKU --}}
                <div class="tab-pane fade" id="advancedTabContent" role="tabpanel" aria-labelledby="advancedTab">
                  <h5 class="mb-3 text-body-highlight">SKU NO:</h5>
                  <div class="row g-3">
                    <div class="col-12 col-lg-6">
                      <h5 class="mb-2 text-body-highlight">Product SKU NO:</h5>
                      <input name="sku" class="form-control" type="text" placeholder="SKU Number" value="{{ $product->sku }}" />
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
  </form>

  {{-- Success message --}}
  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
  @endif

  @include('layouts.footer')
</div>
