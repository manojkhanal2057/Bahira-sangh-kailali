  <!-- Main Sidebar Container -->
  @php
      $profile = \Modules\Setting\Entities\CompanyProfile::first();
  @endphp
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="{{ route('home') }}" class="brand-link text-center" style="text-decoration: none;">
          {{-- <img src="{{ asset('backend/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}

          <span class="brand-text font-weight-light">{{ $profile['company_name'] }}</span>
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
          <!-- Sidebar user panel (optional) -->
          <div class="user-panel mt-3 pb-3 mb-3 d-flex">

              <img src="{{ asset('upload/images/settings/' . $profile->logo) }}" class="w-100 mt-2" alt="User Image">

          </div>

          <!-- SidebarSearch Form -->
          <div class="form-inline">
              <div class="input-group" data-widget="sidebar-search">
                  <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                      aria-label="Search">
                  <div class="input-group-append">
                      <button class="btn btn-sidebar">
                          <i class="fas fa-search fa-fw"></i>
                      </button>
                  </div>
              </div>
          </div>

          <!-- Sidebar Menu -->
          <nav class="mt-2 mb-4">
              <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                  data-accordion="false">
                  <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                  <li class="nav-item {{ request()->routeIs('home') ? 'menu-open' : '' }}">
                      <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-tachometer-alt"></i>
                          <p>
                              Dashboard

                          </p>
                      </a>
                  </li>

                  @can('access_user_management')
                      <li class="nav-item">
                          <a href="{{ route('users.index') }}"
                              class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">
                              <i class="nav-icon fas fa-users"></i>
                              <p>
                                  Users
                              </p>
                          </a>

                      </li>
                  @endcan

                  @can('access_sliders')
                      <li class="nav-item">
                          <a href="{{ route('sliders.index') }}"
                              class="nav-link {{ request()->routeIs('sliders.index') ? 'active' : '' }}">
                              <i class="nav-icon fas fa-image"></i>
                              <p>
                                  Sliders
                              </p>
                          </a>

                      </li>
                  @endcan

                  @can('access_sliders')
                      <li class="nav-item {{ request()->routeIs('services.*') ? 'menu-is-opening menu-open' : '' }}">
                          <a href="#" class="nav-link" {{ request()->routeIs('services.*') ? 'active' : '' }}>
                              <i class="nav-icon fas fa-image"></i>
                              <p>
                                  Programs
                                  <i class="right fas fa-angle-left"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="{{ route('services_category.index') }}"
                                      class="nav-link {{ request()->routeIs('services_category.index') ? 'active' : '' }}">
                                      {{-- <i class="far fa-circle nav-icon"></i> --}}
                                      <p>Category</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="{{ route('services.index') }}"
                                      class="nav-link {{ request()->routeIs('services.index') ? 'active' : '' }}">
                                      {{-- <i class="far fa-circle nav-icon"></i> --}}
                                      <p>Programs</p>
                                  </a>
                              </li>
                          </ul>
                      </li>
                  @endcan
                  @can('access_blogs')
                      <li class="nav-item">
                          <a href="{{ route('blogs.index') }}"
                              class="nav-link {{ request()->routeIs('blogs.index') ? 'active' : '' }}">
                              <i class="nav-icon fas fa-newspaper"></i>
                              <p>
                                  Blogs
                              </p>
                          </a>

                      </li>
                  @endcan
                  <!--
          @can('access_blogs')
    <li class="nav-item {{ request()->routeIs('expenses.*') ? 'menu-is-opening menu-open' : '' }}">
                    <a href="#" class="nav-link" {{ request()->routeIs('expenses.*') ? 'active' : '' }}>
                      <i class="nav-icon fas fa-newspaper"></i>
                      <p>
                        Expenses
                        <i class="right fas fa-angle-left"></i>
                      </p>
                    </a>
                    <ul class="nav nav-treeview">
                      <li class="nav-item">
                        <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.index') ? 'active' : '' }}">
                          {{-- <i class="far fa-circle nav-icon"></i> --}}
                          <p>Expenses</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="{{ route('expenses.create') }}" class="nav-link {{ request()->routeIs('expenses.create') ? 'active' : '' }}">
                          {{-- <i class="far fa-circle nav-icon"></i> --}}
                          <p>Create expenses</p>
                        </a>
                      </li>
                    </ul>
                  </li>
                -->
                  @endcan
                  <!--
          @can('access_advertisements')
    <li class="nav-item {{ request()->routeIs('advertisements.*') ? 'menu-is-opening menu-open' : '' }}">
                    <a href="#" class="nav-link" {{ request()->routeIs('advertisements.*') ? 'active' : '' }}>
                      <i class="nav-icon fas fa-image"></i>
                      <p>
                        Advertisements
                        <i class="right fas fa-angle-left"></i>
                      </p>
                    </a>
                    <ul class="nav nav-treeview">
                      <li class="nav-item">
                        <a href="{{ route('advertisements.index') }}" class="nav-link {{ request()->routeIs('advertisements.index') ? 'active' : '' }}">
                          {{-- <i class="far fa-circle nav-icon"></i> --}}
                          <p>Advertisements</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="{{ route('advertisements.create') }}" class="nav-link {{ request()->routeIs('advertisements.create') ? 'active' : '' }}">
                          {{-- <i class="far fa-circle nav-icon"></i> --}}
                          <p>Create Advertisements</p>
                        </a>
                      </li>
                    </ul>
                  </li>
@endcan
        -->
                  @can('access_teams')
                      <li class="nav-item">
                          <a href="{{ route('teams.index') }}"
                              class="nav-link {{ request()->routeIs('teams.index') ? 'active' : '' }}">
                              <i class="nav-icon fas fa-user"></i>
                              <p>
                                  Teams

                              </p>
                          </a>
                      </li>
                  @endcan
                  @can('access_faqs')
                      <li class="nav-item">
                          <a href="{{ route('faqs.index') }}"
                              class="nav-link {{ request()->routeIs('faqs.index') ? 'active' : '' }}">
                              <i class="nav-icon fas fa-question-circle"></i>
                              <p>
                                  FAQs
                              </p>
                          </a>

                      </li>
                  @endcan

                  <li class="nav-item">
                      <a href="{{ route('grievance.index') }}"
                          class="nav-link {{ request()->routeIs('grievance.index') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-exclamation-triangle"></i>
                          <p>
                              Grievance
                          </p>
                      </a>

                  </li>

                  @can('access_testimonials')
                      <li class="nav-item">
                          <a href="{{ route('testimonials.index') }}"
                              class="nav-link {{ request()->routeIs('testimonials.index') ? 'active' : '' }}">
                              <i class="nav-icon fas fa-comment"></i>
                              <p>
                                  Testimonial
                              </p>
                          </a>

                      </li>
                  @endcan
                  <li class="nav-item">
                      <a href="{{ route('banks.index') }}"
                          class="nav-link {{ request()->routeIs('banks.index') ? 'active' : '' }}">
                          <i class="nav-icon fas fa-comment"></i>
                          <p>
                              Banks
                          </p>
                      </a>

                  </li>
                  <li class="nav-item">
                      <a href="{{ route('events.index') }}"
                          class="nav-link {{ request()->routeIs('events.index') ? 'active' : '' }}">
                          <i class="fa fa-address-book nav-icon"></i>
                          <p>Events</p>
                      </a>
                  </li>

                  <li class="nav-item">
                      <a href="{{ route('notices.index') }}"
                          class="nav-link {{ request()->routeIs('notices.index') ? 'active' : '' }}">
                          <i class="fa fa-receipt nav-icon"></i>
                          <p>Notice</p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('publications.index') }}"
                          class="nav-link {{ request()->routeIs('publications.index') ? 'active' : '' }}">
                          <i class="fa fa-address-book nav-icon"></i>
                          <p>Publication</p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('updates.index') }}"
                          class="nav-link {{ request()->routeIs('updates.index') ? 'active' : '' }}">
                          <i class="fa fa-newspaper nav-icon"></i>
                          <p>News</p>
                      </a>
                  </li>
                  <!--
          @can('access_vacancies')
    <li class="nav-item {{ request()->routeIs('vacancies.*') ? 'menu-is-opening menu-open' : '' }}">
                    <a href="#" class="nav-link" {{ request()->routeIs('vacancies.*') ? 'active' : '' }}>
                      <i class="nav-icon fas fa-briefcase"></i>
                      <p>
                        Vacancies
                        <i class="right fas fa-angle-left"></i>
                      </p>
                    </a>
                    <ul class="nav nav-treeview">
                      <li class="nav-item">
                        <a href="{{ route('vacancies.index') }}" class="nav-link {{ request()->routeIs('vacancies.index') ? 'active' : '' }}">
                          {{-- <i class="far fa-circle nav-icon"></i> --}}
                          <p>Vacancies</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="{{ route('vacancies.create') }}" class="nav-link {{ request()->routeIs('vacancies.create') ? 'active' : '' }}">
                          {{-- <i class="far fa-circle nav-icon"></i> --}}
                          <p>Create Vacancy</p>
                        </a>
                      </li>
                    </ul>
                  </li>
@endcan
        -->
                  {{-- <li class="nav-item">
              <a href="{{ route('galleries.index') }}" class="nav-link {{ request()->routeIs('galleries.index') ? 'active' : '' }}">
                  <i class="far fa-image nav-icon"></i>
                  <p>Gallery</p>
                  </a>
                  </li> --}}
                  <li class="nav-item {{ request()->routeIs('galleries.*') ? 'menu-is-opening menu-open' : '' }}">
                      <a href="#" class="nav-link" {{ request()->routeIs('galleries.*') ? 'active' : '' }}>
                          <i class="nav-icon fas fa-image"></i>
                          <p>
                              Galleries
                              <i class="right fas fa-angle-left"></i>
                          </p>
                      </a>
                      <ul class="nav nav-treeview">
                          <li class="nav-item">
                              <a href="{{ route('galleries-category.index') }}"
                                  class="nav-link {{ request()->routeIs('galleries-category.index') ? 'active' : '' }}">
                                  {{-- <i class="far fa-circle nav-icon"></i> --}}
                                  <p>Category</p>
                              </a>
                          </li>
                          <li class="nav-item">
                              <a href="{{ route('galleries.index') }}"
                                  class="nav-link {{ request()->routeIs('galleries.index') ? 'active' : '' }}">
                                  {{-- <i class="far fa-circle nav-icon"></i> --}}
                                  <p>Galleries</p>
                              </a>
                          </li>
                      </ul>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('videos.index') }}"
                          class="nav-link {{ request()->routeIs('videos.index') ? 'active' : '' }}">
                          <i class="far fa-address-book nav-icon"></i>
                          <p>Videos</p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('inquires.index') }}"
                          class="nav-link {{ request()->routeIs('inquires.index') ? 'active' : '' }}">
                          <i class="far fa-address-book nav-icon"></i>
                          <p>Inquiries</p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="{{ route('donation.index') }}"
                          class="nav-link {{ request()->routeIs('donation.index') ? 'active' : '' }}">
                          <i class="far fa-address-book nav-icon"></i>
                          <p>Donation</p>
                      </a>
                  </li>
                  @can('access_settings')
                      <li class="nav-item">
                          <a href="{{ route('company.index') }}"
                              class="nav-link {{ request()->routeIs('company.index') ? 'active' : '' }}">
                              <i class="nav-icon fas fa-cogs"></i>
                              <p>
                                  Setting
                              </p>
                          </a>

                      </li>
                  @endcan

              </ul>
          </nav>
          <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
  </aside>
