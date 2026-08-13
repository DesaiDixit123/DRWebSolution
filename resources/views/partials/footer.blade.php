<style>
    .navBgColor {
        background-color: #f4f4f4 !important;
        transition: all 0.3s ease-in-out;
    }

    .logo {
        width: 220px;
        height: auto;
    }

    .navbar-nav .nav-link {
        color: #000000 !important;
        font-weight: 500;
        padding: 0 15px;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #005ca9 !important;
        /* 🔵 Match logo blue */
    }

    .nav-item.dropdown .dropdown-menu {
        background-color: #ffffff;
        border: none;
    }

    .nav-item.dropdown .dropdown-menu .dropdown-item {
        color: #000000;
    }

    .nav-item.dropdown .dropdown-menu .dropdown-item:hover {
        background-color: #005ca9;
        color: #ffffff;
    }

    .phone-icon i,
    .search-icon i {
        color: #005ca9 !important;
    }

    .topbar {
        /* background-color: #eaeaea; */
    }

    .top-info small {
        color: #333333;
    }

    .topbar a {
        text-decoration: none;
        color: #333333;
    }

    .topbar i {
        color: #005ca9 !important;
    }

    .text-secondary {
        color: #005ca9 !important;
    }

    .navbar {
        padding: 10px 0 !important;
    }

    .navbar-collapse {
        flex-grow: 1;
    }

    .nav-item {
        margin-left: 10px;
    }

    .navbar-nav {
        align-items: center;
    }

    .d-xl-flex .text-secondary {
        font-weight: bold;
    }

    .btn-sm-square {
        width: 36px;
        height: 36px;
        line-height: 36px;
    }

    /* Sticky effect */
    .sticky-navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 999;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
</style>


<!-- Footer Start -->
<div class="container-fluid footer bg-dark wow fadeIn navBgColor" data-wow-delay=".3s">
    <div class="container pt-5 pb-4">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <a href="/">
                    <img src="{{ asset('AdminCss/img/logo/logo.svg') }}?v=3" alt="DnrCodex Logo" class="logo" onerror="this.onerror=null; this.src='{{ asset('AdminCss/img/logo/D&RCODEX.png') }}?v=3';">
                </a>
                <p class="mt-4 text-dark">D&RCODEX is a leading IT solutions provider, delivering innovative and reliable services to clients worldwide.</p>
                <div class="d-flex hightech-link">
                    <a href="" class="btn-light nav-fill btn btn-square rounded-circle me-2"><i
                            class="fab fa-facebook-f text-primary"></i></a>
                    <a href="" class="btn-light nav-fill btn btn-square rounded-circle me-2"><i
                            class="fab fa-twitter text-primary"></i></a>
                    <a href="" class="btn-light nav-fill btn btn-square rounded-circle me-2"><i
                            class="fab fa-instagram text-primary"></i></a>
                    <a href="" class="btn-light nav-fill btn btn-square rounded-circle me-0"><i
                            class="fab fa-linkedin-in text-primary"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="#" class="h3 text-secondary">Short Link</a>
                <div class="mt-4 d-flex flex-column short-link">
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>About
                        us</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Contact
                        us</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Our
                        Services</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Our
                        Portfolio</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Latest
                        Blog</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="#" class="h3 text-secondary">Help Link</a>
                <div class="mt-4 d-flex flex-column help-link">
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Terms Of
                        use</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Privacy
                        Policy</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Helps</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>FQAs</a>
                    <a href="" class="mb-2 text-dark"><i class="fas fa-angle-right text-secondary me-2"></i>Contact</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="#" class="h3 text-secondary">Contact Us</a>
                <div class="text-dark mt-4 d-flex flex-column contact-link">
                    <a href="#" class="pb-3 text-dark border-bottom border-primary"><i
                            class="fas fa-map-marker-alt text-secondary me-2"></i> Nikol Naroda Road , Ahmedabad , Gujarat</a>
                    <a href="#" class="py-3 text-dark border-bottom border-primary"><i
                            class="fas fa-phone-alt text-secondary me-2"></i> +91 9737080195</a>
                    <a href="#" class="py-3 text-dark border-bottom border-primary"><i
                            class="fas fa-envelope text-secondary me-2"></i> info@drcodex.com</a>
                </div>
            </div>
        </div>
        <hr class="text-dark mt-5 mb-4">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <span class="text-dark">&copy; {{ date('Y') }} <a href="{{ url('/') }}" class="text-secondary">D&RCODEX</a>. All Rights Reserved.</span>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span class="text-dark">Designed By <a href="https://htmlcodex.com" class="text-secondary">HTML Codex</a></span>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->