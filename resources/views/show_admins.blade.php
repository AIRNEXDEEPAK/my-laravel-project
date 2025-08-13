@include('layouts.header')



<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="content">
  <div class="mb-9">
    <div class="row g-3 mb-4">
      <div class="col-auto">
        <h2 class="mb-0">Admin Panel</h2>
      </div>
    </div>

    <div id="userTable" data-list='{"valueNames":["id","name","email","role","created_at"],"page":10,"pagination":true}'>
      <div class="mb-4">
        <div class="row g-3">
          <div class="col-auto">
            <div class="search-box">
              <form class="position-relative">
                <input class="form-control search-input search" type="search" placeholder="Search users..." aria-label="Search" />
                <span class="fas fa-search search-box-icon"></span>
              </form>
            </div>
          </div>

          <div class="col-auto">
            <a href="{{ route('register') }}" class="btn btn-primary">
              <span class="fas fa-user-plus me-2"></span>Add Admin/Editor
            </a>
          </div>
        </div>
      </div>

      <div class="table-responsive scrollbar">
        <table class="table table-sm fs-9 mb-0">
          <thead>
            <tr>
              <th class="sort" data-sort="id">#</th>
              <th class="sort" data-sort="name">Name</th>
              <th class="sort" data-sort="email">Email</th>
              <th class="sort" data-sort="role">Role</th>
              <th class="sort" data-sort="status">Status</th>
              <th class="sort" data-sort="created_at">Created At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody class="list">
            @foreach($users as $user)
            <tr>
             <td class="id">{{ $loop->iteration }}</td>

              <td class="name">{{ $user->name }}</td>
              <td class="email">{{ $user->email }}</td>
             <td class="role">{{ Str::headline($user->role) }}</td>

            <td class="status">
  <form method="POST" action="{{ route('admin.users.toggleStatus', $user->id) }}">
    @csrf
    @method('PATCH') 
    <button type="submit" class="btn btn-sm 
      {{ $user->status === 'active' ? 'btn-success' : 'btn-danger' }}">
      {{ $user->status === 'active' ? 'Active' : 'Deactivate' }}
    </button>
  </form>
</td>

              <td class="created_at">{{ $user->created_at->format('M d, Y h:i A') }}</td>
              <td class="align-middle ">
                <div class="btn-group" role="group">
                  <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-edit"></i>
                  </a>

               <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger ms-1">
        <i class="fas fa-trash-alt"></i>
    </button>
</form>

        

                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      <div class="row align-items-center justify-content-between py-2 pe-0 fs-9">
        <div class="col-auto d-flex">
          <p class="mb-0 d-none d-sm-block me-3 fw-semibold text-body" data-list-info="data-list-info"></p>
          <a class="fw-semibold" href="#!" data-list-view="*">View all<span class="fas fa-angle-right ms-1"></span></a>
          <a class="fw-semibold d-none" href="#!" data-list-view="less">View less<span class="fas fa-angle-right ms-1"></span></a>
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

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert">
        <strong>Error!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<style>
  .custom-alert {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1050;
    min-width: 300px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
</style>


<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        let alerts = document.querySelectorAll('.custom-alert');
        alerts.forEach(alert => {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 3000);
});
</script>


@include('layouts.footer')
