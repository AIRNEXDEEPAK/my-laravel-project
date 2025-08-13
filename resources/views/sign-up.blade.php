@include('layouts.header')
    <main class="main" id="top">
      <div class="container">
        <div class="row flex-center min-vh-100 py-5">
          <div class="col-sm-10 col-md-8 col-lg-5 col-xl-6 col-xxl-3">
            </a>
            <div class="text-center mb-7">
              <h3 class="text-body-highlight">Create User</h3>
              <p class="text-body-tertiary">Create your account today</p>
            </div>
            <div class="position-relative ">
              <hr class="bg-body-secondary" />
            
            </div>
          
    <form action="{{ route('register.post') }}" method="POST">
        @csrf
           <div class="mb-3 text-start">
            <label class="form-label" for="name">Name</label>
            <input class="form-control" id="name" name="name" type="text" placeholder="Name" required />
        </div>

             <div class="mb-3 text-start">
            <label class="form-label" for="email">Email address</label>
            <input class="form-control" id="email" name="email" type="email" placeholder="name@example.com" required />
        </div>
        
      <div class="row g-3 mb-3">
  <div class="col-sm-6 text-start">
    <label class="form-label" for="role">Role</label>
    <select class="form-control" id="role" name="role" required>
      <option value="">Select Role</option>
      <option value="super_admin">Super Admin</option>
      <option value="editor">Editor</option>
    </select>
  </div>

  <div class="col-sm-6 text-start">
    <label class="form-label" for="status">Status</label>
    <select class="form-control" id="status" name="status" required>
      <option value="">Select Status</option>
      <option value="active">Active</option>
      <option value="inactive">Inactive</option>
    </select>
  </div>
</div>

               <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label" for="password">Password</label>
                <div class="position-relative" data-password="data-password">
                    <input class="form-control form-icon-input pe-6" id="password" name="password" type="password" placeholder="Password" required />
                    <button type="button" class="btn px-3 py-0 h-100 position-absolute top-0 end-0 fs-7 text-body-tertiary" data-password-toggle="data-password-toggle">
                        <span class="uil uil-eye show"></span>
                        <span class="uil uil-eye-slash hide"></span>
                    </button>
                </div>
            </div>
              <div class="col-sm-6">
                <label class="form-label" for="confirmPassword">Confirm Password</label>
                <div class="position-relative" data-password="data-password">
                    <input class="form-control form-icon-input pe-6" id="confirmPassword" name="password_confirmation" type="password" placeholder="Confirm Password" required />
                    <button type="button" class="btn px-3 py-0 h-100 position-absolute top-0 end-0 fs-7 text-body-tertiary" data-password-toggle="data-password-toggle">
                        <span class="uil uil-eye show"></span>
                        <span class="uil uil-eye-slash hide"></span>
                    </button>
                </div>
            </div>
        </div>

              
        <button class="btn btn-primary w-100 mb-3" type="submit">Sign up</button>

            </form>
          </div>
        </div>
      </div>
    </main>

    <script>
  document.addEventListener("DOMContentLoaded", function () {
    const toggleButtons = document.querySelectorAll('[data-password-toggle]');

    toggleButtons.forEach(button => {
      button.addEventListener('click', function () {
        const input = this.closest('[data-password]').querySelector('input');
        const showIcon = this.querySelector('.uil-eye');
        const hideIcon = this.querySelector('.uil-eye-slash');

        if (input.type === "password") {
          input.type = "text";
          showIcon.style.display = "none";
          hideIcon.style.display = "inline";
        } else {
          input.type = "password";
          showIcon.style.display = "inline";
          hideIcon.style.display = "none";
        }
      });
    });
  });
</script>

    @include('layouts.footer')