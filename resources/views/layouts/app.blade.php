<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <!-- ICONS -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- IONICONS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!-- STYLESHEET -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    <title>@yield('title', 'Navbar')</title>

<body>
    <!-- ===== SIDEBAR NAVIGATION ===== -->
    <div class="navigation">
        <div class="sidebar">

            <!-- User Profile -->
            <div class="head">
                <div class="user-img">
                    <img src="{{ asset('img/vanez.jpg') }}" alt="User Profile" />
                </div>
                <div class="user-details">
                    <p class="title">Website PSAJ</p>
                    <p class="name">Vanez</p>
                </div>
            </div>

            <!-- Main Menu -->
            <div class="nav">
                <div class="menu">
                    <p class="title">Main</p>
                    <ul>
                        <li>
                            <a href="/biodata">
                                <i class="icon ph-bold ph-user"></i>
                                <span class="text">Biodata</span>
                            </a>
                        </li>
                    </ul>
                    <ul>
                        <li>
                            <a href="/galeri">
                                <i class="icon ph-bold ph-images"></i>
                                <span class="text">Galeri</span>
                            </a>
                        </li>
                    </ul>
                    <ul>
                        <li class="active">
                            <a href="#">
                                <i class="icon ph-bold ph-table"></i>
                                <span class="text">Data</span>
                                <i class="arrow ph-bold ph-caret-down"></i>
                            </a>
                            <ul class="sub-menu" style="display: block;">
                                <li>
                                    <a href="{{ route('kelas.index') }}">
                                        <span class="text">Kelas</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('jurusans.index') }}">
                                        <span class="text">Jurusan</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('siswas.index') }}">
                                        <span class="text">Siswa</span>
                                    </a>
                                </li>
                            </ul>
                    </ul>
                </div>
            </div>

            <!-- Account Menu -->
            <div class="menu">
                <p class="title">Account</p>

                <ul>
                    <li>
                        <a href="/">
                            <i class="icon ph-bold ph-sign-out"></i>
                            <span class="text">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">
        @if (Request::is('kelas', 'jurusans', 'siswas') || Request::is('kelas/index', 'jurusans/index', 'siswas/index'))
            <div class="search-container">
                <div class="search">
                    <label>
                        <input type="text" id="searchInput" placeholder="Cari kelas..." onkeyup="searchTable()">
                        <ion-icon name="search-outline"></ion-icon>
                    </label>
                </div>
            </div>
        @endif
        @empty($hideContainer)
            <div class="table-container">
                <h2 class="section-title">@yield('title')</h2>
                @yield('content')
            </div>
        @else
            @yield('content')
        @endempty

        <script>
            // Sidebar Toggle Functionality
            $(document).ready(function() {
                // Toggle sidebar collapse/expand
                $(".menu-btn").click(function() {
                    $(".sidebar").toggleClass("active");
                    $(".navigation").toggleClass("active");
                });

                // Menu dropdown functionality
                $(".menu > ul > li").click(function(e) {
                    // Don't toggle if clicking on a link
                    if ($(e.target).is('a')) {
                        return;
                    }

                    // Remove active from siblings
                    $(this).siblings().removeClass("active");

                    // Toggle active on clicked item
                    $(this).toggleClass("active");

                    // Toggle submenu
                    $(this).find("ul").slideToggle();

                    // Close other submenus
                    $(this).siblings().find("ul").slideUp();

                    // Remove active from submenu items
                    $(this).siblings().find("ul").find("li").removeClass("active");
                });

                // Mobile menu toggle
                $(".mobile-menu-btn").click(function() {
                    $(".navigation").toggleClass("active");
                });

                // Table search functionality
                window.searchTable = function() {
                    const input = document.getElementById("searchInput");
                    const filter = input.value.toUpperCase();
                    const table = document.getElementById("KelasTable");
                    const tr = table.getElementsByTagName("tr");

                    for (let i = 0; i < tr.length; i++) {
                        // Skip header row
                        if (i === 0) continue;

                        let found = false;
                        const td = tr[i].getElementsByTagName("td");

                        for (let j = 0; j < td.length; j++) {
                            if (td[j]) {
                                const txtValue = td[j].textContent || td[j].innerText;
                                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                    found = true;
                                    break;
                                }
                            }
                        }

                        tr[i].style.display = found ? "" : "none";
                    }
                }
            });
        </script>

        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
        </script>
</body>

</html>
