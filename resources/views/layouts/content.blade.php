      <main class="app-main">
          <!--begin::App Content Header-->
          <div class="app-content-header">
              <!--begin::Container-->
              <div class="container-fluid">
                  <h1 class="mb-0 fs-3"> @yield('titlepage')</h1>
              </div>
              <!--end::Container-->
          </div>
          <!--end::App Content Header-->
          <div class = "app-content">
              <div class="container-fluid">

                  @yield('content')
              </div>
          </div>
          <!--begin::App Content-->
          <!--end::App Content-->
      </main>
