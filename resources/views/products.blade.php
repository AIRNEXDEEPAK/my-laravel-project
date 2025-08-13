@include('layouts.header')

      <div class="content">
       
        <div class="mb-9">
          <div class="row g-3 mb-4">
            <div class="col-auto">
              <h2 class="mb-0">Products</h2>
            </div>
          </div>
         
          <div id="products" data-list='{"valueNames":["product","price","category","tags","vendor","time"],"page":10,"pagination":true}'>
            <div class="mb-4">
              <div class="d-flex flex-wrap gap-3">
                <div class="search-box">
                  <form class="position-relative"><input class="form-control search-input search" type="search" placeholder="Search products" aria-label="Search" />
                    <span class="fas fa-search search-box-icon"></span>
                  </form>
                </div>
               
                <div class="ms-xxl-auto">
                  <button class="btn btn-link text-body me-4 px-0"><span class="fa-solid fa-file-export fs-9 me-2"></span>Export</button>
                  <a href="{{ route('Products.Create') }}" class="btn btn-primary" id="addBtn"><span class="fas fa-plus me-2"></span>Add product</a></div>
              </div>
            </div>
            <div class="mx-n4 px-4 mx-lg-n6 px-lg-6 bg-body-emphasis border-top border-bottom border-translucent position-relative top-1">
              <div class="table-responsive scrollbar mx-n1 px-1">
                <table class="table fs-9 mb-0">
                  <thead>
                    
                    <tr>
                      <th class="white-space-nowrap fs-9 align-middle ps-0" style="max-width:20px; width:18px;">
                        <div class="form-check mb-0 fs-8"><input class="form-check-input" id="checkbox-bulk-products-select" type="checkbox" data-bulk-select='{"body":"products-table-body"}' /></div>
                      </th>
                  
                      <th class="sort white-space-nowrap align-middle ps-4" scope="col" style="width:350px;" data-sort="product">PRODUCT NAME</th>
                      <th class="sort align-middle text-end ps-4" scope="col" data-sort="price" style="width:150px;">PRICE</th>
                      <th class="sort align-middle ps-4" scope="col" data-sort="SKU" >SKU</th>
                      <th class="sort align-middle ps-4" scope="col" data-sort="stock" >stock</th>

                      <th class="sort align-middle ps-4" scope="col" data-sort="time" style="width:50px;">PUBLISHED ON</th>
                      <th class="sort text-end align-middle pe-0 ps-4" scope="col"></th>
                    </tr>
                  </thead>
                  <tbody class="list" id="products-table-body">
                    
                    @foreach ($products as $product)
                    <tr class="posi tion-static">
                      <td class="fs-9 align-middle">
                        <div class="form-check mb-0 fs-8"><input class="form-check-input" type="checkbox" 
                          data-bulk-select-row='{"product":"Fitbit Sense Advanced Smartwatch with Tools for Heart Health, Stress Management & Skin Temperature Trends, Carbon/Graphite, One Size (S & L Bands...","productImage":"/products/1.png","price":"$39","category":"Plants","tags":["Health","Exercise","Discipline","Lifestyle","Fitness"],"star":false,"vendor":"Blue Olive Plant sellers. Inc","publishedOn":"Nov 12, 10:45 PM"}' /></div>
                      </td>
                      <td class="product align-middle ps-4"><a class="fw-semibold line-clamp-3 mb-0" href="#">{{ $product->productname }}</a></td>
                      <td class="price align-middle white-space-nowrap text-end fw-bold text-body-tertiary ps-4">   ₹{{ number_format($product->price, 2) }}</td>
                      <td class="category align-middle white-space-nowrap text-body-quaternary fs-9 ps-4 fw-semibold">  {{ $product->sku }}</td>
                      <td class="category align-middle white-space-nowrap text-body-quaternary fs-9 ps-4 fw-semibold">  {{ $product->stock }}</td>

                     
                      <td class="time align-middle white-space-nowrap text-body-tertiary text-opacity-85 ps-4"> {{ $product->created_at->format('M d, h:i A') }}</td>
                      <td class="align-middle white-space-nowrap text-end pe-0 ps-4 btn-reveal-trigger">
    <div class="btn-reveal-trigger position-static">
      <button class="btn btn-sm dropdown-toggle dropdown-caret-none transition-none btn-reveal fs-10"
        type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true"
        aria-expanded="false" data-bs-reference="parent">
        <span class="fas fa-ellipsis-h fs-10"></span>
      </button>
      <div class="dropdown-menu dropdown-menu-end py-2">
      
        <a class="dropdown-item" href="{{ route('products.edit', $product->id) }}">Edit</a>
        <div class="dropdown-divider"></div>
        <form action="{{ route('product.destroy', $product->id) }}" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="dropdown-item text-danger">Delete</button>
        </form>
      </div>
    </div>
  </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <div class="row align-items-center justify-content-between py-2 pe-0 fs-9">
                <div class="col-auto d-flex">
                  <p class="mb-0 d-none d-sm-block me-3 fw-semibold text-body" data-list-info="data-list-info"></p><a class="fw-semibold" href="#!" data-list-view="*">View all<span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a><a class="fw-semibold d-none" href="#!" data-list-view="less">View Less<span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a>
                </div>
                <div class="col-auto d-flex"><button class="page-link" data-list-pagination="prev"><span class="fas fa-chevron-left"></span></button>
                  <ul class="mb-0 pagination"></ul><button class="page-link pe-0" data-list-pagination="next"><span class="fas fa-chevron-right"></span></button>
                </div>
              </div>
            </div>
          </div>
        </div>
         @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
      @include('layouts.footer')
