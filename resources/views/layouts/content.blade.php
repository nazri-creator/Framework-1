      <main class="app-main">
<<<<<<< HEAD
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
=======
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            @yield('content')
>>>>>>> b04041d48ffa8438ca6900eff154b1c812fdc05d
          </div>
          <!--begin::App Content-->
          <!--end::App Content-->
      </main>
