{{-- resources/views/accepts/index.blade.php --}}
@include('layouts.header')

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
  #customToast {
    position: fixed;
    top: 20px;
    left: 20px;
    background: #28a745; /* green by default */
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    display: none;
    font-weight: 600;
    z-index: 9999;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  }
</style>

<div class="content">
  <div class="mb-9">
    <div class="row g-3 mb-4">
      <div class="col-auto">
        <h2 class="mb-0">Accepts</h2>
      </div>
    </div>

    <div id="acceptTable" data-list='{"valueNames":["accept","product","platform","barcode","status","date"],"page":10,"pagination":true}'>
      <div class="mb-4">
        <div class="row g-3">
          <div class="col-auto">
            <div class="search-box">
              <form class="position-relative">
                <input class="form-control search-input search" type="search" placeholder="Search accepts" aria-label="Search" />
                <span class="fas fa-search search-box-icon"></span>
              </form>
            </div>
          </div>

          <div class="btn-group position-static text-nowrap" role="group" style="width: auto;">
            <button class="btn btn-phoenix-secondary px-2" type="button" data-bs-toggle="dropdown">
              {{ $platformId ?? null ? $platforms->firstWhere('id', $platformId)->name : 'Select Platform' }}
              <span class="fas fa-angle-down ms-2"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('accepts.index') }}">All Platforms</a></li>
              @foreach($platforms as $platform)
                <li><a class="dropdown-item" href="{{ route('accepts.index', ['platform_id' => $platform->id]) }}">{{ $platform->name }}</a></li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>

      {{-- Accepts Table --}}
      <div class="mx-n4 px-4 mx-lg-n6 px-lg-6 bg-body-emphasis border-top border-bottom border-translucent position-relative top-1">
        <div class="table-responsive scrollbar mx-n1 px-1">
          <table class="table table-sm fs-9 mb-0">
            <thead>
              <tr>
                <th class="white-space-nowrap fs-9 align-middle ps-0" style="width:26px;">
                  <div class="form-check mb-0 fs-8">
                    <input class="form-check-input" id="checkbox-bulk-accept-select" type="checkbox" data-bulk-select='{"body":"accept-table-body"}' />
                  </div>
                </th>
                <th class="sort white-space-nowrap align-middle pe-3" scope="col" data-sort="accept" style="width:5%;">#</th>
                <th class="sort align-middle text-end" scope="col" data-sort="product" style="width:10%;">Product</th>
                <th class="sort align-middle ps-8" scope="col" data-sort="platform" style="width:28%; min-width: 250px;">Platform</th>
                <th class="sort align-middle text-start pe-3" scope="col" data-sort="barcode" style="width:15%;">Barcode</th>
                <th class="sort align-middle text-start pe-3" scope="col" data-sort="status" style="width:10%;">Status</th>
                <th class="sort align-middle text-end pe-0" scope="col" data-sort="date">Date</th>
              </tr>
            </thead>
            <tbody class="list" id="accept-table-body">
              @foreach ($accepts as $accept)
              <tr class="hover-actions-trigger btn-reveal-trigger position-static" id="accept-row-{{ $accept->id }}">
                <td class="fs-9 align-middle px-0 py-3">
                  <div class="form-check mb-0 fs-8"><input class="form-check-input" type="checkbox" /></div>
                </td>
                <td class="accept align-middle white-space-nowrap py-0"><a class="fw-semibold" href="#!">#{{ $accept->id }}</a></td>
                <td class="product align-middle text-end fw-semibold text-body-highlight">{{ $accept->product->productname ?? 'N/A' }}</td>
                <td class="platform align-middle white-space-nowrap ps-8">{{ $accept->platform->name ?? 'N/A' }}</td>
                <td class="barcode align-middle white-space-nowrap text-start fw-bold text-body-tertiary">{{ $accept->barcode ?? '-' }}</td>
                <td class="status align-middle white-space-nowrap text-start fw-bold text-body-tertiary">{{ ucfirst($accept->status) }}</td>
                <td class="date align-middle white-space-nowrap text-body-tertiary fs-9 ps-4 text-end">
                  {{ \Carbon\Carbon::parse($accept->accepted_date)->format('M d, Y') }}
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      {{-- Add New Accept Form --}}
      <div class="mt-5 p-4 bg-light border rounded">
        <h4>Add New Accept</h4>
        <form id="acceptForm">
          @csrf
          <input type="hidden" name="return_models_id" value="{{ $id }}">

          <div class="row g-3 align-items-end">
            <div class="col-md-2">
              <label for="product_id" class="form-label">Product</label>
           <select name="product_id" id="product_id" class="form-select" required>
    <option value="">Select Product</option>
    @foreach ($products as $product)
        <option value="{{ $product->id }}"
            data-barcode="{{ $product->barcode ?? '' }}"
            {{ isset($prefill) && $prefill->product_id == $product->id ? 'selected' : '' }}>
            {{ $product->productname }}
        </option>
    @endforeach
</select>

              <div class="invalid-feedback" id="product_id_error"></div>
            </div>

            <div class="col-md-2">
              <label for="platform_id" class="form-label">Platform</label>
         <select name="platform_id" id="platform_id" class="form-select" required>
    <option value="">Select Platform</option>
    @foreach ($platforms as $platform)
        <option value="{{ $platform->id }}"
            {{ isset($prefill) && $prefill->platform_id == $platform->id ? 'selected' : '' }}>
            {{ $platform->name }}
        </option>
    @endforeach
</select>
              <div class="invalid-feedback" id="platform_id_error"></div>
            </div>

      <div class="col-md-2">
    <label for="rto" class="form-label">Delivery Type</label>
    <select name="rto" id="rto" class="form-select" required>
        <option value="">-- Select Delivery Type --</option>
        <option value="RTO" {{ (old('rto') ?? $selectedDeliveryType) == 'RTO' ? 'selected' : '' }}>RTO</option>
        <option value="Delivery Partner" {{ (old('rto') ?? $selectedDeliveryType) == 'Delivery Partner' ? 'selected' : '' }}>Delivery Partner</option>
    </select>
    <div class="invalid-feedback" id="rto_error"></div>
</div>


            
              <div class="col-md-2">
              <label for="accepted_date" class="form-label">Date</label>
              <input type="date" name="accepted_date" id="accepted_date" class="form-control" value="{{ date('Y-m-d') }}" required />
              <div class="invalid-feedback" id="accepted_date_error"></div>
            </div>


            <div class="col-md-3">
              <label for="barcode" class="form-label">Barcode</label>
              <input type="text" name="barcode" id="barcode" class="form-control" />
              <div class="invalid-feedback" id="barcode_error"></div>
            </div>

          

            <div class="col-12 mt-3">
              <button type="submit" id="submitAcceptBtn" class="btn btn-primary">Add Accept</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div id="customToast"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  function showToast(message, type = 'success', duration = 1000) {
    const toast = $('#customToast');
    toast.text(message);
    toast.css('background', type === 'success' ? '#28a745' : '#dc3545');
    toast.fadeIn();

    setTimeout(() => {
      toast.fadeOut();
    }, duration);
  }

  $(function () {
    // Auto-fill barcode from selected product
    $('#product_id').on('change', function () {
      const barcode = $(this).find('option:selected').data('barcode') || '';
      $('#barcode').val(barcode);
    });

    $('#acceptForm').on('submit', function (e) {
      e.preventDefault();

     
      $('.invalid-feedback').text('');
      $('.form-control, .form-select').removeClass('is-invalid');
      $('#submitAcceptBtn').attr('disabled', true).text('Saving...');

      $.ajax({
        url: "{{ route('accepts.store') }}",
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
    showToast('Accept added successfully', 'success', 1000);
    $('#barcode').val(''); 
      $('#submitAcceptBtn').attr('disabled', true).text('Accepted');

    // Redirect to the next id page after toast
    setTimeout(function() {
        window.location.href = response.next_url;
    }, 1000);
},

        error: function (xhr) {
          $('#submitAcceptBtn').attr('disabled', false).text('Add Accept');

          if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            let errors = xhr.responseJSON.errors;

            if (errors.barcode && errors.barcode.some(e => e.toLowerCase().includes('duplicate'))) {
           
              showToast('Duplicate barcode ', 'error', 1000);
              $('#barcode').val(''); 
              $('#barcode_error').text(errors.barcode[0]);
              $('#barcode').addClass('is-invalid');
            } else {
              // Show other validation errors
              for (let key in errors) {
               
                $(`#${key}_error`).text(errors[key][0]);
                $(`#${key}`).addClass('is-invalid');
                $('#barcode').val(''); 
              }
            }
          } else {
            showToast('Something went wrong. Please try again.', 'error', 5000);
            console.error(xhr.responseText);
          }
        }
      });
    });
  });
</script>

@include('layouts.footer')
