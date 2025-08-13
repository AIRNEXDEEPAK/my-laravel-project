@include('layouts.header')

<meta name="csrf-token" content="{{ csrf_token() }}">


<div class="content">

  <div class="mb-9">
    <div class="row g-3 mb-4">
      <div class="col-auto">
        <h2 class="mb-0">Orders</h2>
      </div>
    </div>  
    <div id="orderTable" data-list='{"valueNames":["order","total","customer","payment_status","fulfilment_status","delivery_type","date"],"page":10,"pagination":true}'>
      <div class="mb-4">
        <div class="row g-3">
          <div class="col-auto">
            <div class="search-box">
              <form class="position-relative"><input class="form-control search-input search" type="search" placeholder="Search orders" aria-label="Search" />
                <span class="fas fa-search search-box-icon"></span>
              </form>
            </div>
          </div>
          <div class="btn-group position-static text-nowrap" role="group" style="width: auto;">
            <button class="btn btn-phoenix-secondary px-2" 
                    style="min-width: 120px; max-width: 150px;" 
                    type="button" 
                    data-bs-toggle="dropdown">
                {{ $platformId ?? null ? $platforms->firstWhere('id', $platformId)->name : 'Select Platform' }}
                <span class="fas fa-angle-down ms-2"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('orders.index') }}">All Platforms</a></li>
              @foreach($platforms as $platform)
                <li><a class="dropdown-item" href="{{ route('orders.index', ['platform_id' => $platform->id]) }}">{{ $platform->name }}</a></li>
              @endforeach
            </ul>
          </div>

          <div class="col-auto">
            <button class="btn btn-link text-body me-4 px-0"><span class="fa-solid fa-file-export fs-9 me-2"></span>Export</button>
            <button id="addOrderBtn" class="btn btn-primary" type="button">
              <span class="fas fa-plus me-2"></span>Add order
            </button>
          </div>
        </div>
      </div>

      <div class="mx-n4 px-4 mx-lg-n6 px-lg-6 bg-body-emphasis border-top border-bottom border-translucent position-relative top-1">
        <div class="table-responsive scrollbar mx-n1 px-1">
          <table class="table table-sm fs-9 mb-0">
            <thead>
              <tr>
                <th class="white-space-nowrap fs-9 align-middle ps-0" style="width:26px;">
                  <div class="form-check mb-0 fs-8"><input class="form-check-input" id="checkbox-bulk-order-select" type="checkbox" data-bulk-select='{"body":"order-table-body"}' /></div>
                </th>
                <th class="sort white-space-nowrap align-middle pe-3" scope="col" data-sort="order" style="width:5%;">#</th>
                <th class="sort align-middle text-end" scope="col" data-sort="total" style="width:10%;">Product</th>
                <th class="sort align-middle ps-8" scope="col" data-sort="customer" style="width:28%; min-width: 250px;">Platform</th>
                <th class="sort align-middle pe-3" scope="col" data-sort="payment_status" style="width:10%;">Quantity</th>
                <th class="sort align-middle text-start pe-3" scope="col" data-sort="fulfilment_status" style="width:10%; min-width: 50px;">Status</th>
                <th class="sort align-middle text-end pe-0" scope="col" data-sort="date">Created At</th>
                <th class="sort align-middle text-end pe-0" scope="col" data-sort="date">Action</th>
              </tr>
            </thead>
            <tbody class="list" id="order-table-body">
              @foreach ($orders as $order)
              <tr class="hover-actions-trigger btn-reveal-trigger position-static">
                <td class="fs-9 align-middle px-0 py-3">
                  <div class="form-check mb-0 fs-8"><input class="form-check-input" type="checkbox" /></div>
                </td>
                <td class="order align-middle white-space-nowrap py-0"><a class="fw-semibold" href="#!">#{{ $order->id }}</a></td>
                <td class="total align-middle text-end fw-semibold text-body-highlight">{{ $order->product->productname ?? $order->product_id }}</td>
                <td class="customer align-middle white-space-nowrap ps-8">{{ $order->platform->name ?? $order->platform_id }}</td>
                <td class="payment_status align-middle white-space-nowrap text-start fw-bold text-body-tertiary">{{ $order->quantity }}</td>
                <td class="fulfilment_status align-middle white-space-nowrap text-start fw-bold text-body-tertiary">{{ ucfirst($order->status) }}</td>
                <td class="date align-middle white-space-nowrap text-body-tertiary fs-9 ps-4 text-end">{{ $order->created_at->format('M d, h:i A') }}</td>
                <td class="align-middle text-end pe-0">
                  <button class="btn btn-sm btn-outline-primary editOrderBtn" data-id="{{ $order->id }}">
                    Edit
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{-- Pagination controls (optional) --}}
        <div class="row align-items-center justify-content-between py-2 pe-0 fs-9">
          <div class="col-auto d-flex">
            <p class="mb-0 d-none d-sm-block me-3 fw-semibold text-body" data-list-info="data-list-info"></p>
            <a class="fw-semibold" href="#!" data-list-view="*">View all<span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a>
            <a class="fw-semibold d-none" href="#!" data-list-view="less">View Less<span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a>
          </div>
          <div class="col-auto d-flex">
            <button class="page-link" data-list-pagination="prev"><span class="fas fa-chevron-left"></span></button>
            <ul class="mb-0 pagination"></ul>
            <button class="page-link pe-0" data-list-pagination="next"><span class="fas fa-chevron-right"></span></button>
          </div>
        </div>

      </div>
    </div>
  </div>

</div>

{{-- Add/Edit Order Modal --}}
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="orderForm">
      @csrf
      <input type="hidden" id="order_id" name="order_id" value=""> {{-- For edit --}}
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="orderModalLabel">Add New Order</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="mb-3">
            <label for="product_id" class="form-label">Product</label>
            <select name="product_id" id="product_id" class="form-select" required>
              <option value="">Select Product</option>
              @foreach ($products as $product)
              <option value="{{ $product->id }}">{{ $product->productname }}</option>
              @endforeach
            </select>
            <div class="invalid-feedback" id="product_id_error"></div>
          </div>

          <div class="mb-3">
            <label for="platform_id" class="form-label">Platform</label>
            <select name="platform_id" id="platform_id" class="form-select" required>
              <option value="">Select Platform</option>
              @foreach ($platforms as $platform)
              <option value="{{ $platform->id }}">{{ $platform->name }}</option>
              @endforeach
            </select>
            <div class="invalid-feedback" id="platform_id_error"></div>
          </div>

          <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" min="1" required />
            <div class="invalid-feedback" id="quantity_error"></div>
          </div>

         

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="submitOrderBtn" class="btn btn-primary">Save Order</button>
        </div>
      </div>
    </form>
  </div>
</div>
<style>
  #customToast {
    position: fixed;
    top: 20px;
    left: 20px;
    background: #dc3545;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    display: none;
    font-weight: 600;
    z-index: 9999;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  }
</style>

<div id="customToast"></div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

  let previousQuantity = 0; // global variable to store old quantity

  function showToast(message, duration = 3000) {
    const toast = $('#customToast');
    toast.text(message).fadeIn();

    setTimeout(() => {
      toast.fadeOut();
    }, duration);
  }

  // Reset form helper
  function resetForm(){
    $('#orderForm')[0].reset();
    $('.invalid-feedback').text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    $('#product_id, #platform_id, #quantity, #status').prop('disabled', false);
    previousQuantity = 0;  // reset previous quantity on reset
  }

  // Open Add Modal
  $('#addOrderBtn').click(function(){
    resetForm();
    $('#orderModalLabel').text('Add New Order');
    $('#submitOrderBtn').text('Create Order');
    $('#order_id').val('');
    var modal = new bootstrap.Modal(document.getElementById('orderModal'));
    modal.show();
  });

  // Open Edit Modal
  $(document).on('click', '.editOrderBtn', function(e){
    e.preventDefault();

    resetForm();
    let orderId = $(this).data('id');
    $('#orderModalLabel').text('Edit Order #' + orderId);
    $('#submitOrderBtn').text('Update Order');
    $('#order_id').val(orderId);

    $.get(`/orders/${orderId}`, function(data){
      $('#product_id').val(data.product_id).prop('disabled', true);
      $('#platform_id').val(data.platform_id).prop('disabled', true);
      $('#status').val(data.status).prop('disabled', true);
      $('#quantity').val(data.quantity).prop('disabled', false);

      previousQuantity = parseInt(data.quantity) || 0; // store previous quantity here

      var modal = new bootstrap.Modal(document.getElementById('orderModal'));
      modal.show();
    }).fail(function(){
      showToast('Failed to fetch order data');
    });
  });

  // Submit form (Add or Edit)
  $('#orderForm').on('submit', function(e){
    e.preventDefault();

    $('.invalid-feedback').text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    let orderId = $('#order_id').val();
    let url = orderId ? `/orders/${orderId}` : "{{ route('orders.store') }}";
    let method = orderId ? 'PUT' : 'POST';

    let newQuantity = parseInt($('#quantity').val());

    $('#submitOrderBtn').attr('disabled', true).text('Saving...');

    $.ajax({
      url: url,
      method: method,
      data: $(this).serialize(),
      success: function(response){
        $('#orderModal').modal('hide');
        $('#submitOrderBtn').attr('disabled', false).text(orderId ? 'Update Order' : 'Create Order');

        let order = response.order;

        // Calculate displayed quantity: previousQuantity - newQuantity from response
        // अगर backend ने सही quantity भेजी है, तो वही दिखाएं। नहीं तो subtract करें।
        let displayedQuantity = order.quantity; // backend से जो quantity आता है, वो दिखाएं

        let existingRow = $(`#order-table-body tr`).filter(function(){
          return $(this).find('td.order a').text() == '#' + order.id;
        });

        let newRowHtml = `<tr class="hover-actions-trigger btn-reveal-trigger position-static">
            <td class="fs-9 align-middle px-0 py-3">
              <div class="form-check mb-0 fs-8">
                <input class="form-check-input" type="checkbox" />
              </div>
            </td>
            <td class="order align-middle white-space-nowrap py-0"><a class="fw-semibold" href="#!">#${order.id}</a></td>
            <td class="total align-middle text-end fw-semibold text-body-highlight">${order.product_name}</td>
            <td class="customer align-middle white-space-nowrap ps-8">${order.platform_name}</td>
            <td class="payment_status align-middle white-space-nowrap text-start fw-bold text-body-tertiary">${displayedQuantity}</td>
            <td class="fulfilment_status align-middle white-space-nowrap text-start fw-bold text-body-tertiary">${order.status.charAt(0).toUpperCase() + order.status.slice(1)}</td>
            <td class="date align-middle white-space-nowrap text-body-tertiary fs-9 ps-4 text-end">${order.created_at}</td>
            <td class="align-middle text-end pe-0">
              <button class="btn btn-sm btn-outline-primary editOrderBtn" data-id="${order.id}">
                Edit
              </button>
            </td>
          </tr>`;

        if(existingRow.length){
          existingRow.replaceWith(newRowHtml);
        } else {
          $('#order-table-body').prepend(newRowHtml);
        }
      },
      error: function(xhr){
        $('#submitOrderBtn').attr('disabled', false).text(orderId ? 'Update Order' : 'Create Order');

        if(xhr.status === 422 && xhr.responseJSON){
          if(xhr.responseJSON.errors){
            let errors = xhr.responseJSON.errors;
            for(let key in errors){
              $(`#${key}_error`).text(errors[key][0]);
              $(`#${key}`).addClass('is-invalid');
            }
          } else if(xhr.responseJSON.message){
            showToast(xhr.responseJSON.message);
          }
        } else {
          showToast('Something went wrong. Please try again.');
          console.error(xhr.responseText);
        }
      }
    });
  });

});
</script>




@include('layouts.footer')