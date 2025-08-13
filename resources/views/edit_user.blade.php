@include('layouts.header')
<main class="main" id="top">
  <div class="container">
    <div class="row flex-center min-vh-100 py-5">
      <div class="col-sm-10 col-md-8 col-lg-5 col-xl-6 col-xxl-3">
        <div class="text-center mb-7">
          <h3 class="text-body-highlight">Edit User</h3>
          <p class="text-body-tertiary">Update user details</p>
        </div>
        <hr class="bg-body-secondary" />

        {{-- Validation Errors --}}
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3 text-start">
            <label class="form-label" for="name">Name</label>
            <input class="form-control" id="name" name="name" type="text" placeholder="Name" value="{{ old('name', $user->name) }}" required />
          </div>

          <div class="mb-3 text-start">
            <label class="form-label" for="email">Email address</label>
            <input class="form-control" id="email" name="email" type="email" placeholder="name@example.com" value="{{ old('email', $user->email) }}" required />
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-6 text-start">
              <label class="form-label" for="role">Role</label>
              <select class="form-control" id="role" name="role" required>
                <option value="">Select Role</option>
                <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="editor" {{ old('role', $user->role) == 'editor' ? 'selected' : '' }}>Editor</option>
              </select>
            </div>

            <div class="col-sm-6 text-start">
              <label class="form-label" for="status">Status</label>
              <select class="form-control" id="status" name="status" required>
                <option value="">Select Status</option>
                <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label class="form-label" for="password">Password </label>
              <div class="position-relative">
                <input class="form-control form-icon-input pe-6" id="password" name="password" type="password" placeholder="New Password" />
                <button type="button" class="btn px-3 py-0 h-100 position-absolute top-0 end-0 fs-7 text-body-tertiary password-toggle-btn" aria-label="Toggle password visibility">
                  <span class="uil uil-eye show"></span>
                  <span class="uil uil-eye-slash hide" style="display:none;"></span>
                </button>
              </div>
            </div>

            <div class="col-sm-6">
              <label class="form-label" for="password_confirmation">Confirm Password</label>
              <div class="position-relative">
                <input class="form-control form-icon-input pe-6" id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm New Password" />
                <button type="button" class="btn px-3 py-0 h-100 position-absolute top-0 end-0 fs-7 text-body-tertiary password-toggle-btn" aria-label="Toggle password visibility">
                  <span class="uil uil-eye show"></span>
                  <span class="uil uil-eye-slash hide" style="display:none;"></span>
                </button>
              </div>
            </div>
          </div>

          <button class="btn btn-primary w-100 mb-3" type="submit">Update</button>
        </form>
      </div>
    </div>
  </div>
</main>
@include('layouts.footer')

{{-- Password toggle script --}}
<script>
  document.querySelectorAll('.password-toggle-btn').forEach(button => {
    button.addEventListener('click', () => {
      const input = button.previousElementSibling;
      const showIcon = button.querySelector('.uil-eye');
      const hideIcon = button.querySelector('.uil-eye-slash');

      if (input.type === 'password') {
        input.type = 'text';
        showIcon.style.display = 'none';
        hideIcon.style.display = 'inline';
      } else {
        input.type = 'password';
        showIcon.style.display = 'inline';
        hideIcon.style.display = 'none';
      }
    });
  });
</script>
