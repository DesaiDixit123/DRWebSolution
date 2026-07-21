     <header class="top-header-area d-flex align-items-center justify-content-between">
        <div class="left-side-content-area d-flex align-items-center">
          <!-- Mobile Logo -->
          <div class="mobile-logo">
            <a href="{{ route('admin.dashboard') }}" class="logo-light">
              <img class="small-logo" src="{{ asset('AdminCss/img/logo/Untitled-1.png') }}?v=2" alt="Mobile Logo" />
            </a>
    
            <a href="{{ route('admin.dashboard') }}" class="logo-dark">
              <img class="small-logo" src="{{ asset('AdminCss/img/logo/Untitled-1.png') }}?v=2" alt="Mobile Logo" />
            </a>
          </div>

          

          <!-- Triggers -->
          <div class="flapt-triggers">
            <div class="menu-collasped" id="menuCollasped">
              <i class="bx bx-grid-alt"></i>
            </div>
            <div class="mobile-menu-open" id="mobileMenuOpen">
              <i class="bx bx-grid-alt"></i>
            </div>
          </div>

          <!-- Left Side Nav -->
          <ul class="left-side-navbar d-flex align-items-center">
            <li class="hide-phone app-search">
              <input type="text" class="form-control" placeholder="Search..." />
              <span class="bx bx-search-alt"></span>
            </li>
          </ul>
        </div>

        <div class="right-side-navbar d-flex align-items-center justify-content-end">
          <!-- Mobile Trigger -->
          <div class="right-side-trigger" id="rightSideTrigger">
            <i class="bx bx-menu-alt-right"></i>
          </div>

          <!-- Top Bar Nav -->
          <ul class="right-side-content d-flex align-items-center">
            <li class="nav-item dropdown">
              <div class="btn dropdown-toggle navicon-wrap action-dark">
                <i class="bx bx-moon icon-light"></i>
                <i class="bx bx-sun icon-dark"></i>
              </div>
            </li>
            <li class="nav-item dropdown">
              <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <span><i class='bx bx-flag'></i></span>
              </button>
              <div class="dropdown-menu language-dropdown dropdown-menu-right">
                <div class="user-profile-area">
                  <a href="#" class="dropdown-item mb-15"><img src="img/core-img/l5.jpg" alt="Image" />
                    <span>USA</span></a>
                  <a href="#" class="dropdown-item mb-15"><img src="img/core-img/l2.jpg" alt="Image" />
                    <span>German</span></a>
                  <a href="#" class="dropdown-item mb-15"><img src="img/core-img/l3.jpg" alt="Image" />
                    <span>Italian</span></a>
                  <a href="#" class="dropdown-item"><img src="img/core-img/l4.jpg" alt="Image" />
                    <span>Russian</span></a>
                </div>
              </div>
            </li>

            <li class="nav-item dropdown">
              <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <i class="bx bx-envelope"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-right">
                <!-- Message Area -->
                <div class="top-message-area">
                  <!-- Heading -->
                  <div class="message-heading">
                    <div class="heading-title">
                      <h6 class="mb-0">All Messages</h6>
                    </div>
                    <span>10</span>
                  </div>

                  <div class="message-box" id="messageBox">
                    <a href="#" class="dropdown-item">
                      <i class="bx bx-dollar-circle"></i>
                      <div>
                        <span>Did you know?</span>
                        <p class="mb-0 font-12">
                          Adipisicing elit. Ipsa, porro!
                        </p>
                      </div>
                    </a>

                    <a href="#" class="dropdown-item">
                      <i class="bx bx-shopping-bag"></i>
                      <div>
                        <span>Congratulations! </span>
                        <p class="mb-0 font-12">
                          Consectetur adipisicing elit.
                        </p>
                      </div>
                    </a>

                    <a href="#" class="dropdown-item">
                      <i class="bx bx-wallet-alt"></i>
                      <div>
                        <span>Hello Obeta</span>
                        <p class="mb-0 font-12">
                          Consectetur adipisicing elit.
                        </p>
                      </div>
                    </a>

                    <a href="#" class="dropdown-item">
                      <i class="bx bx-border-all"></i>
                      <div>
                        <span>Your order is placed</span>
                        <p class="mb-0 font-12">
                          Consectetur adipisicing elit.
                        </p>
                      </div>
                    </a>
                    <a href="#" class="dropdown-item">
                      <i class="bx bx-wallet-alt"></i>
                      <div>
                        <span>Haslina Obeta</span>
                        <p class="mb-0 font-12">
                          Consectetur adipisicing elit.
                        </p>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </li>

            <li class="nav-item dropdown">
              <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <i class="bx bx-bell {{ auth()->guard('admin')->user()->unreadNotifications->count() > 0 ? 'bx-tada' : '' }}"></i>
                @if(auth()->guard('admin')->user()->unreadNotifications->count() > 0)
                    <span class="active-status"></span>
                @endif
              </button>
              <div class="dropdown-menu dropdown-menu-right">
                <!-- Top Notifications Area -->
                <div class="top-notifications-area">
                  <!-- Heading -->
                  <div class="notifications-heading">
                    <div class="heading-title">
                      <h6>Notifications</h6>
                    </div>
                    <span>{{ auth()->guard('admin')->user()->unreadNotifications->count() }}</span>
                  </div>

                  <div class="notifications-box" id="notificationsBox">
                    @forelse(auth()->guard('admin')->user()->unreadNotifications->take(5) as $notification)
                        <a href="{{ isset($notification->data['url']) ? $notification->data['url'] : '#' }}" class="dropdown-item">
                            @if(isset($notification->data['type']) && $notification->data['type'] == 'success')
                                <i class="bx bx-check-circle text-success"></i>
                            @elseif(isset($notification->data['type']) && $notification->data['type'] == 'info')
                                <i class="bx bx-info-circle text-info"></i>
                            @elseif(isset($notification->data['type']) && $notification->data['type'] == 'warning')
                                <i class="bx bx-error text-warning"></i>
                            @elseif(isset($notification->data['type']) && $notification->data['type'] == 'danger')
                                <i class="bx bx-x-circle text-danger"></i>
                            @else
                                <i class="bx bx-bell"></i>
                            @endif
                          <div>
                            <span>{{ $notification->data['title'] ?? 'Notification' }}</span>
                            <p class="mb-0 font-12">
                              {{ \Illuminate\Support\Str::limit($notification->data['message'] ?? '', 40) }}
                            </p>
                          </div>
                        </a>
                    @empty
                        <div class="text-center p-3 text-muted">
                            <small>No new notifications</small>
                        </div>
                    @endforelse
                    
                    <div class="text-center p-2 border-top">
                        <a href="{{ route('notifications.index') }}" class="small">View All</a>
                         @if(auth()->guard('admin')->user()->unreadNotifications->count() > 0)
                            | <a href="{{ route('notifications.markAllRead') }}" class="small">Mark All Read</a>
                        @endif
                    </div>
                  </div>
                </div>
              </div>
            </li>

            <li class="nav-item dropdown">
              <button type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <img src="img/bg-img/per-2.jpg" alt="" />
              </button>
              <div class="dropdown-menu profile dropdown-menu-right">
                <!-- User Profile Area -->
                <div class="user-profile-area">
                  <a href="#" class="dropdown-item"><i class="bx bx-user font-15" aria-hidden="true"></i> My
                    profile</a>
                  <a href="#" class="dropdown-item"><i class="bx bx-wallet font-15" aria-hidden="true"></i>
                    My wallet</a>
                  <a href="#" class="dropdown-item"><i class="bx bx-wrench font-15" aria-hidden="true"></i>
                    settings</a>
                  <a href="#" class="dropdown-item"><i class="bx bx-power-off font-15" aria-hidden="true"></i>
                    Sign-out</a>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </header>
