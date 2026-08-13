<!-- Top Scroll Progress Bar -->
<div id="scroll-progress" style="position: fixed; top: 0; left: 0; height: 2px; background: linear-gradient(90deg, #71717a, #ffffff, #71717a); z-index: 9999999; width: 0%; transition: width 0.05s linear;"></div>
<script>
    window.addEventListener('scroll', () => {
        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = totalHeight > 0 ? (window.scrollY / totalHeight) * 100 : 0;
        const progressBar = document.getElementById('scroll-progress');
        if (progressBar) progressBar.style.width = progress + '%';
    });
</script>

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



<!-- Spinner Start -->
<div id="spinner"
    class="show position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-grow text-primary" role="status"></div>
</div>
<!-- Spinner End -->

<!-- Topbar Start -->
<div class="container-fluid  py-2 d-none d-md-flex" style="background-color: grey;"> <!-- ✅ bg-light set for grey -->
    <div class="container">
        <div class="d-flex justify-content-between topbar">
            <div class="top-info" style="display:flex;flex-direction:column;">
                <small class="me-3 text-white"><a href="#"><i
                            class="fas fa-map-marker-alt me-2 text-secondary"></i></a>Nikol Naroda
                    Road,Ahmedabad</small>
                <small class="me-3 text-white"><a href="#"><i
                            class="fas fa-envelope me-2 text-secondary"></i></a>desaidixit50@gmail.com</small>
            </div>
            <div id="note" class="text-white d-none d-xl-flex"><small>Note : We help you to Grow your
                    Business</small></div>
            <div class="top-link">
                <a href="" class="bg-light nav-fill btn btn-sm-square rounded-circle"><i
                        class="fab fa-facebook-f text-primary"></i></a>
                <a href="" class="bg-light nav-fill btn btn-sm-square rounded-circle"><i
                        class="fab fa-twitter text-primary"></i></a>
                <a href="" class="bg-light nav-fill btn btn-sm-square rounded-circle"><i
                        class="fab fa-instagram text-primary"></i></a>
                <a href="" class="bg-light nav-fill btn btn-sm-square rounded-circle me-0"><i
                        class="fab fa-linkedin-in text-primary"></i></a>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->


<!-- Navbar Start -->
<div class="container-fluid navBgColor"> <!-- ✅ navBgColor added here -->
    <div class="container-fluid">
        <nav class="navbar navbar-dark navbar-expand-lg py-0">
            <img src="{{ asset('AdminCss/img/logo/logo.svg') }}?v=3" alt="DnrCodex Logo" class="logo" onerror="this.onerror=null; this.src='{{ asset('AdminCss/img/logo/D&RCODEX.png') }}?v=3';">
            <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse bg-transparent" id="navbarCollapse">
                <div class="navbar-nav ms-auto mx-xl-auto p-0">
                    <a href="/" class="nav-item nav-link active text-secondary">Home</a>
                    <a href="about" class="nav-item nav-link">About</a>
                    <a href="{{ route("servicesFrontend.index") }}" class="nav-item nav-link">Services</a>
                    <a href="projects" class="nav-item nav-link">Portfolio</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu rounded">
                            <a href="blog" class="dropdown-item">Our Blog</a>
                            <a href="team" class="dropdown-item">Our Team</a>
                            <a href="testimonials" class="dropdown-item">Testimonial</a>
                            <a href="404.html" class="dropdown-item">404 Page</a>
                        </div>
                    </div>
                    <a href="contact" class="nav-item nav-link">Contact</a>
                </div>
            </div>
            <div class="d-none d-xl-flex flex-shirink-0">
                <div id="phone-tada" class="d-flex align-items-center justify-content-center me-4">
                    <a href="" class="position-relative animated tada infinite">
                        <i class="fa fa-phone-alt text-secondary fa-2x"></i>
                        <div class="position-absolute" style="top: -7px; left: 20px;">
                            <span><i class="fa fa-comment-dots text-secondary" style="color:#005ca9;"></i></span>
                        </div>
                    </a>
                </div>
                <div class="d-flex flex-column pe-4 border-end">
                    <span class="text-secondary">Have any questions?</span>
                    <span class="text-secondary">Call: +91 9737080195</span>
                </div>
                <div class="d-flex align-items-center justify-content-center ms-4 ">
                    <a href="#"><i class="bi bi-search text-secondary fa-2x"></i> </a>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->


<script>
    window.addEventListener("scroll", function () {
        const navbar = document.querySelector(".navBgColor");
        if (window.scrollY > 50) {
            navbar.classList.add("sticky-navbar");
        } else {
            navbar.classList.remove("sticky-navbar");
        }
    });
</script>