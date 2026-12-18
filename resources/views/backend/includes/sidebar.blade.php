      <aside class="app-aside app-aside-expand-md app-aside-light">
          <!-- .aside-content -->
          <div class="aside-content">
              <!-- .aside-header -->
              <header class="aside-header d-block d-md-none">
                  <!-- .btn-account -->
                  <button class="btn-account" type="button" data-toggle="collapse" data-target="#dropdown-aside"><span
                          class="user-avatar user-avatar-lg"><img
                              src="{{ asset(Auth::user()->image ? 'Backend/userimage/' . Auth::user()->image : 'Backend/userimage/user.jpeg') }}"
                              alt=""></span> <span class="account-icon"><span
                              class="fa fa-caret-down fa-lg"></span></span> <span class="account-summary"><span
                              class="account-name">{{ Auth::user()->name }} </span> <!--<span class="account-description"> Marketing
                              Manager</span>--></span></button>
                  <!-- .dropdown-aside -->
                  <div id="dropdown-aside" class="dropdown-aside collapse">
                      <!-- dropdown-items -->
                      <div class="pb-3">
                          <a class="dropdown-item" href="{{ route('password.change') }}"><span
                                  class="dropdown-icon fas fa-key"></span> Password Change</a>
                          <a class="dropdown-item" href="{{ route('profile.edit') }}"><span
                                  class="dropdown-icon oi oi-person"></span> Profile</a>
                          <form method="POST" action="{{ route('logout') }}">
                              @csrf
                              <button class="dropdown-item" type="submit"><span
                                      class="dropdown-icon oi oi-account-logout"></span>
                                  Logout</button>
                          </form>
                          {{-- <div class="dropdown-divider"></div> --}}
                          {{-- <a class="dropdown-item" href="#">Help Center</a> <a
                              class="dropdown-item" href="#">Ask Forum</a> <a class="dropdown-item"
                              href="#">Keyboard Shortcuts</a> --}}
                      </div><!-- /dropdown-items -->
                  </div><!-- /.dropdown-aside -->
              </header><!-- /.aside-header -->
              <!-- .aside-menu -->
              <div class="aside-menu overflow-hidden">
                  <!-- .stacked-menu -->
                  <nav id="stacked-menu" class="stacked-menu">
                      <!-- .menu -->
                      <ul class="menu">
                          <!-- Dashboard -->
                          <li class="menu-item {{ request()->routeIs('dashboard') ? 'has-active' : '' }}">
                              <a href="{{ route('dashboard') }}" class="menu-link">
                                  <span class="menu-icon fas fa-home"></span>
                                  <span class="menu-text">Dashboard</span>
                              </a>
                          </li>

                          <li
                              class="menu-item has-child {{ request()->routeIs('home.*', 'about.*', 'project.*', 'mmessage.*', 'notice.*', 'event.*', 'course.*','gallery.*', 'video.*', 'homepage-sections.*') ? 'has-active' : '' }}">
                              <a href="#" class="menu-link">
                                  <span class="menu-icon fas fa-book"></span>
                                  <span class="menu-text">Web Contents</span>
                              </a>


                              <ul class="menu">
                                  <li class="menu-item">
                                      <a href="{{ route('homepage-sections.index') }}"
                                          class="menu-link {{ request()->routeIs('homepage-sections.*') ? 'active' : '' }}">
                                          <span class="menu-text">Homepage Sections</span>
                                      </a>
                                  </li>
                                  <li class="menu-item ">
                                      <a href="{{ route('home.index') }}"
                                          class="menu-link {{ request()->routeIs('home.*') ? 'active' : '' }}"><span
                                              class="menu-text">Slider</span></a>
                                  </li>
                                  <li class="menu-item ">
                                      <a href="{{ route('about.index') }}"
                                          class="menu-link {{ request()->routeIs('about.*') ? 'active' : '' }}">
                                          <span class="menu-text">About</span></a>
                                  </li>

                                  {{-- <li class="menu-item ">
                                      <a href="{{ route('project.index') }}"
                                          class="menu-link {{ request()->routeIs('project.*') ? 'active' : '' }}">
                                          <span class="menu-text">Project</span></a>
                                  </li> --}}
                                  <li class="menu-item ">
                                      <a href="{{ route('mmessage.index') }}"
                                          class="menu-link {{ request()->routeIs('mmessage.*') ? 'active' : '' }}">
                                          <span class="menu-text">Management
                                              Message</span></a>
                                  </li>
                                  <li class="menu-item ">
                                      <a href="{{ route('notice.index') }}"
                                          class="menu-link {{ request()->routeIs('notice.*') ? 'active' : '' }}">
                                          <span class="menu-text">Notices</span></a>
                                  </li>

                                  <li class="menu-item ">
                                      <a href="{{ route('event.index') }}"
                                          class="menu-link {{ request()->routeIs('event.*') ? 'active' : '' }}">
                                          <span class="menu-text">Events</span></a>
                                  </li>
                                    <li class="menu-item ">
                                      <a href="{{ route('gallery.index') }}"
                                          class="menu-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">
                                          <span class="menu-text">Gallery</span></a>
                                  </li>

                                  <li class="menu-item ">
                                      <a href="{{ route('course.index') }}"
                                          class="menu-link {{ request()->routeIs('course.*') ? 'active' : '' }}">
                                          <span class="menu-text">Training</span></a>
                                  </li>
                                  <li class="menu-item">
                                      <a href="{{ route('video.index') }}"
                                          class="menu-link {{ request()->routeIs('video.*') ? 'active' : '' }}">
                                          <span class="menu-text">Videos</span></a>
                                  </li>

                              </ul>
                          </li>
                          <li class="menu-item {{ request()->routeIs('service.*') ? 'has-active' : '' }}">
                              <a href="{{ route('service.index') }}" class="menu-link"><span
                                      class="menu-icon fas fa-cogs"></span> <span class="menu-text">Service</span></a>
                          </li>

                          <li class="menu-item {{ request()->routeIs('settings.index') ? 'has-active' : '' }}">
                              <a href="{{ route('settings.index') }}" class="menu-link"><span
                                      class="menu-icon fas fa-briefcase"></span> <span class="menu-text">Company
                                      Profile</span></a>
                          </li>

                          <li class="menu-item {{ request()->routeIs('contact.index') ? 'has-active' : '' }}">
                              <a href="{{ route('contact.index') }}" class="menu-link"><span
                                      class="menu-icon fas fa-envelope"></span> <span class="menu-text">Public
                                      Message</span></a>
                          </li>
                          <li class="menu-item {{ request()->routeIs('member.*') ? 'has-active' : '' }}">
                              <a href="{{ route('member.index') }}" class="menu-link"><span
                                      class="menu-icon fas fa-user"></span> <span class="menu-text">Members
                                  </span></a>
                          </li>
                          <li class="menu-item {{ request()->routeIs('register') ? 'has-active' : '' }}">
                              <a href="{{ route('register') }}" class="menu-link"><span
                                      class="menu-icon fas fa-user-plus"></span> <span class="menu-text">Create
                                      User</span></a>
                          </li>
                      </ul>
                  </nav>
              </div>
          </div>
      </aside>
