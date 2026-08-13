<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from demo.riktheme.com/flohan/side-menu/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 29 Mar 2025 19:16:08 GMT -->
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Title -->
  <title>D & R CODEX</title>

  <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('AdminCss/img/core-img/favicon.ico') }}?v=3">
    <link rel="stylesheet" href="{{ asset('AdminCss/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('AdminCss/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('AdminCss/icss/introjs.min.css') }}">
    <link rel="stylesheet" href="{{ asset('AdminCss/style.css') }}">

</head>

<body>
  <!-- Preloader -->
  <div id="preloader">
    <div class="scene">
      <div class="cube-wrapper">
        <div class="cube">
          <div class="cube-faces">
            <div class="cube-face shadow"></div>
            <div class="cube-face bottom"></div>
            <div class="cube-face top"></div>
            <div class="cube-face left"></div>
            <div class="cube-face right"></div>
            <div class="cube-face back"></div>
            <div class="cube-face front"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /Preloader -->

  <div class="toast toast-frload align-items-center text-primary-cu border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body d-flex align-items-start gap-6">
      <i class='bx bx-bell font-20'></i>
      <div>
        <h5 class="text-white font-15 mb-1">Welcome to Flohan</h5>
        <p class="text-white font-12 mb-0">Easy to costomize the Theme!!!</p>
      </div>
      <button type="button" class="btn-close btn-close-white m-0 ms-auto shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>

  <!-- ======================================
    ******* Page Wrapper Area Start **********
    ======================================= -->
  <div class="flapt-page-wrapper">
    <!-- Sidemenu Area -->
    <div class="flapt-sidemenu-wrapper">
    
      @include('Admin.partials.sidebar')
    </div>

    <!-- Page Content -->
    <div class="flapt-page-content">


         @if(session('success'))
            <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
                <div class="toast align-items-center text-bg-success border-0 show" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
                <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            @foreach ($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
        @endif

      <!-- Top Header Area -->
    @include('Admin.partials.topbar')
      <!-- Main Content Area -->
      <div class="main-content introduction-farm">
        <div class="content-wraper-area">
         @yield('contentAdmin')
        </div>

        <!-- Footer Area -->
        <div class="footer-content-area">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <!-- Footer Area -->
                <footer class="footer-area d-sm-flex justify-content-center align-items-center justify-content-between">
                  <!-- Copywrite Text -->
                  <div class="copywrite-text">
                    <p class="font-13">
                      Developed by &copy; <a href="#">Flohan</a>
                    </p>
                  </div>
                  <div class="fotter-icon text-center">
                    <p class="mb-0 font-13">2025 &copy; FlohanAdmin</p>
                  </div>
                </footer>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

      <link rel="icon" href="{{ asset('AdminCss/img/core-img/favicon.ico') }}">
  <script src="{{ asset('AdminCss/js/jquery.min.js') }}"></script>
  <script src="{{ asset('AdminCss/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('AdminCss/default-assets/setting.js') }}"></script>
  <script src="{{ asset('AdminCss/js/default-assets/scrool-bar.js') }}"></script>
  <script src="{{ asset('AdminCss/js/todo-list.js') }}"></script>
  <script src="{{ asset('AdminCss/js/default-assets/active.js') }}"></script>
  <script src="{{ asset('AdminCss/js/apexcharts.min.js') }}"></script>
  <script src="{{ asset('AdminCss/js/dashboard-custom.js') }}"></script>
 

  
</body>


<!-- Mirrored from demo.riktheme.com/flohan/side-menu/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 29 Mar 2025 19:16:08 GMT -->
</html>
