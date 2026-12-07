      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
          <!--begin::Sidebar Brand-->
          <div class="sidebar-brand">
              <!--begin::Brand Link-->
              <a href="./index.html" class="brand-link">
                  <!--begin::Brand Image-->

                  <!--end::Brand Image-->
                  <!--begin::Brand Text-->
                  <span class="brand-text fw-light">POS Nazri</span>
                  <!--end::Brand Text-->
              </a>
              <!--end::Brand Link-->
          </div>
          <!--end::Sidebar Brand-->
          <!--begin::Sidebar Search-->
          <div class="sidebar-search" role="search">
              <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
              <input type="search" id="sidebar-search-input" class="form-control form-control-sm"
                  placeholder="Filter menu…" autocomplete="off" data-lte-toggle="sidebar-search"
                  data-lte-target="#navigation" />
              <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
                  No matching pages.
              </p>
          </div>
          <!--end::Sidebar Search-->
          <!--begin::Sidebar Wrapper-->
          <div class="sidebar-wrapper">
              <nav class="mt-2" aria-label="Main navigation">
                  <!--begin::Sidebar Menu-->
                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false"
                      id="navigation">
<<<<<<< HEAD
                          <li class="nav-item">
                              <a href="#"
                                  class="nav-link">
                                  <i class="nav-icon bi bi-speedometer"></i>
                                  <p>Dashboard</p>
                              </a>
                          </li>
                          <li class="nav-item">
                              <a href="{{ route('kategori.index') }}"
                                  class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                                  <i class="nav-icon bi bi-tags"></i>
                                  <p>Kategori</p>
                              </a>
                          </li>
                          <li class="nav-item">
                              <a href="#" class="nav-link *:active">
                                  <i class="nav-icon bi bi-people"></i>
                                  <p>Pelanggan</p>
                              </a>
                          </li>
                          <li class="nav-item">
                              <a href="{{ route('product.index') }}"
                                  class="nav-link {{ request()->routeIs('product.*') ? 'active' : '' }}">
                                  <i class="nav-icon bi bi-box-seam"></i>
                                  <p>Produk</p>
                              </a>
                          </li>
                          <li class="nav-item">
                              <a href="{{ route('supplier.index') }}"
                                  class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}    ">
                                  <i class="nav-icon bi bi-truck"></i>
                                  <p>Supplier</p>
                              </a>
                          </li>
                  </ul>
=======
                      <li class="nav-item">
                          <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                              <i class="nav-icon bi bi-speedometer"></i>
                              <p>Dashboard</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('kategori.index') }}"
                              class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                              <i class="nav-icon bi  bi-tags"></i>
                              <p>Kategori</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-people"></i>
                              <p>Pelanggan</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('product.index') }}"
                              class="nav-link {{ request()->routeIs('product.*') ? 'active' : '' }}">
                              <i class="nav-icon bi  bi-box-seam"></i>
                              <p>Produk</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="{{ route('supplier.index') }}"
                              class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                              <i class="nav-icon bi bi-truck"></i>
                              <p>Supplier</p>
                          </a>
                      </li>
                  </ul>
                  <!--end::Sidebar Menu-->
              </nav>
          </div>
          <!--end::Sidebar Wrapper-->
>>>>>>> b04041d48ffa8438ca6900eff154b1c812fdc05d
      </aside>
