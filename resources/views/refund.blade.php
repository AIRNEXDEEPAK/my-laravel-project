@include('layouts.header')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="content">

  <div class="mb-9">
    <div class="row g-3 mb-4">
      <div class="col-auto">
        <h2 class="mb-0">Returns</h2>
      </div>
    </div>

    <div id="returnTable" data-list='{"valueNames":["return","product","platform","quantity","status","date"],"page":10,"pagination":true}'>
      <div class="mb-4">
        <div class="row g-3">
          <div class="col-auto">
            <div class="search-box">
              <form class="position-relative"><input class="form-control search-input search" type="search" placeholder="Search returns" aria-label="Search" />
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
              <li><a class="dropdown-item" href="{{ route('returns.index') }}">All Platforms</a></li>
              @foreach($platforms as $platform)
                <li><a class="dropdown-item" href="{{ route('returns.index', ['platform_id' => $platform->id]) }}">{{ $platform->name }}</a></li>
              @endforeach
            </ul>
          </div>

          <div class="col-auto">
              <button id="addReturnBtn" class="btn btn-primary" type="button">
              <span class="fas fa-plus me-2"></span>Add Return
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
                  <div class="form-check mb-0 fs-8"><input class="form-check-input" id="checkbox-bulk-return-select" type="checkbox" data-bulk-select='{"body":"return-table-body"}' /></div>
                </th>
                <th class="sort white-space-nowrap align-middle pe-3" scope="col" data-sort="return" style="width:5%;">#</th>
                <th class="sort align-middle text-end" scope="col" data-sort="product" style="width:10%;">Product</th>
                <th class="sort align-middle ps-8" scope="col" data-sort="platform" style="width:28%; min-width: 250px;">Platform</th>
                <th class="sort align-middle pe-3" scope="col" data-sort="quantity" style="width:10%;">Quantity</th>
                <th class="sort align-middle text-start pe-3" scope="col" data-sort="status" style="width:10%; min-width: 50px;">Status</th>
                <th class="sort align-middle text-end pe-0" scope="col" data-sort="date">Created At</th>
                <th class="sort align-middle text-end pe-0" scope="col" data-sort="date">Action</th>
              </tr>
            </thead>
            <tbody class="list" id="return-table-body">
              @foreach ($returns as $return)
              <tr class="hover-actions-trigger btn-reveal-trigger position-static" id="return-row-{{ $return->id }}">
                <td class="fs-9 align-middle px-0 py-3">
                  <div class="form-check mb-0 fs-8"><input class="form-check-input" type="checkbox" /></div>
                </td>
                
                <td class="return align-middle white-space-nowrap py-0"><a class="fw-semibold" href="#!">#{{ $return->id }}</a></td>
                <td class="product align-middle text-end fw-semibold text-body-highlight">{{ $return->product->productname ?? $return->product_id }}</td>
                <td class="platform align-middle white-space-nowrap ps-8">{{ $return->platform->name ?? $return->platform_id }}</td>
                <td class="quantity align-middle white-space-nowrap text-start fw-bold text-body-tertiary">{{ $return->quantity }}</td>
                <td class="status align-middle white-space-nowrap text-start fw-bold text-body-tertiary">{{ ucfirst($return->status) }}</td>
                <td class="date align-middle white-space-nowrap text-body-tertiary fs-9 ps-4 text-end">{{ $return->created_at->format('M d, h:i A') }}</td>
                <td class="align-middle text-end pe-0">
             <button 
    class="btn btn-sm btn-outline-primary" 
    onclick="window.location='{{ route('accepts.index') }}?id={{ $return->id }}'">
  Accept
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

{{-- Add/Edit Return Modal --}}
<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="returnForm">
      @csrf
      <input type="hidden" id="return_id" name="return_id" value=""> {{-- For edit --}}
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="returnModalLabel">Add New Return</h5>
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

          {{-- Optionally add status select if needed --}}
          {{-- 
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" disabled>
              <option value="pending" selected>Pending</option>
              <option value="confirmed">Confirmed</option>
            </select>
          </div>
          --}}

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="submitReturnBtn" class="btn btn-primary">Save Return</button>
        </div>
      </div>
    </form>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

  // Reset form helper
  function resetForm(){
    $('#returnForm')[0].reset();
    $('.invalid-feedback').text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    // Enable all fields by default
    $('#product_id, #platform_id, #quantity').prop('disabled', false);
  }

  // Open Add Modal
  $('#addReturnBtn').click(function(){
    resetForm();
    $('#returnModalLabel').text('Add New Return');
    $('#submitReturnBtn').text('Create Return');
    $('#return_id').val('');
    var modal = new bootstrap.Modal(document.getElementById('returnModal'));
    modal.show();
  });

  // Open Edit Modal
$(document).on('click', '.editReturnBtn', function(e) {
  e.preventDefault();
  let id = $(this).data('id');

  $.get(`/accepts/${id}`, function(data) {
    $('#returnModalLabel').text(data.accepted ? 'Edit Accept #' + data.id : 'Accept Return #' + id);
    $('#return_id').val(id);
    $('#product_id').val(data.product_id).prop('disabled', true);
    $('#platform_id').val(data.platform_id).prop('disabled', true);
    $('#quantity').val(data.quantity || '').prop('disabled', false);
    // you can fill barcode and accepted_date if present
    // $('#barcode').val(data.barcode || '');
    // $('#accepted_date').val(data.accepted_date || '');

    var modal = new bootstrap.Modal(document.getElementById('returnModal'));
    modal.show();
  }).fail(function() {
    alert('Failed to fetch data');
  });
});


  // Submit form (Add or Edit)
  $('#returnForm').on('submit', function(e){
    e.preventDefault();

    $('.invalid-feedback').text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    let returnId = $('#return_id').val();
    let url = returnId ? `/returns/${returnId}` : "{{ route('returns.store') }}";
    let method = returnId ? 'PUT' : 'POST';

    $('#submitReturnBtn').attr('disabled', true).text('Saving...');

    $.ajax({
      url: url,
      method: method,
      data: $(this).serialize(),
      success: function(response){
        $('#returnModal').modal('hide');
        location.reload();
        $('#submitReturnBtn').attr('disabled', false).text(returnId ? 'Update Return' : 'Create Return');

        // Update or add row in table
        let ret = response.return;
        let existingRow = $(`#return-table-body tr`).filter(function(){
          return $(this).find('td.return a').text() == '#' + ret.id;
        });

        let newRowHtml = `<tr class="hover-actions-trigger btn-reveal-trigger position-static" id="return-row-${ret.id}">
            <td class="fs-9 align-middle px-0 py-3">
              <div class="form-check mb-0 fs-8">
                <input class="form-check-input" type="checkbox" />
              </div>
            </td>
            <td class="return align-middle white-space-nowrap py-0"><a class="fw-semibold" href="#!">#${ret.id}</a></td>
            <td class="product align-middle text-end fw-semibold text-body-highlight">${ret.product_name}</td>
            <td class="platform align-middle white-space-nowrap ps-8">${ret.platform_name}</td>
            <td class="quantity align-middle white-space-nowrap text-start fw-bold text-body-tertiary">${ret.quantity}</td>
            <td class="status align-middle white-space-nowrap text-start fw-bold text-body-tertiary">${ret.status.charAt(0).toUpperCase() + ret.status.slice(1)}</td>
            <td class="date align-middle white-space-nowrap text-body-tertiary fs-9 ps-4 text-end">${ret.created_at}</td>
            <td class="align-middle text-end pe-0">
              <button class="btn btn-sm btn-outline-primary editReturnBtn" data-id="${ret.id}">
                Edit
              </button>
            </td>
          </tr>`;

        if(existingRow.length){
          existingRow.replaceWith(newRowHtml);
        } else {
          $('#return-table-body').prepend(newRowHtml);
        }
      },
      error: function(xhr){
        $('#submitReturnBtn').attr('disabled', false).text(returnId ? 'Update Return' : 'Create Return');
        if(xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors){
          let errors = xhr.responseJSON.errors;
          for(let key in errors){
            $(`#${key}_error`).text(errors[key][0]);
            $(`#${key}`).addClass('is-invalid');
          }
        } else {
          alert('Something went wrong. Please try again.');
          console.error(xhr.responseText);
        }
      }
    });
  });

});
</script>

@include('layouts.footer')
