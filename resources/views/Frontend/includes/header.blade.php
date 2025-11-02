<style>
#active-nav {
    color: #0d6efd;
}

.headerarea__2__input input {
    color: #eae0e0 !important;
    display: flex;
}

@media (max-width: 767px) {
    .marquee-sec {
        display: block !important;
    }
}

.dashboard-dropdown-menu {
    margin-left: -100px;
}

.headerarea__login.dropdown:hover .dropdown-menu {
    display: block;
    margin-top: 0;
    opacity: 1;
    visibility: visible;
}

.headerarea__login .dropdown-menu {
    display: none;
    opacity: 0;
    visibility: hidden;
    transition: 0.2s ease-in-out;
}

.dropdown-item:hover {
    color: #fff !important;
}
</style>

<!--Marquee-->
<div class="topbararea--2 marquee-sec" style="background-color: #f2277e">
    <div class="container-flex">
        <div class="col-12">
            <marquee behavior="" direction="" style="color:#e8d9d9;margin-top: 2px;font-size: 22px;" scrolldelay="10"
                scrollamount="5">
                {{ $basicInfo?->marquee_text ?? '' }}
            </marquee>
        </div>
    </div>
</div>

<!-- topbar__section__start -->
<div class="topbararea topbararea--2">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="topbar__left">
                    <ul>
                        <li>Call Us: {{ $basicInfo?->phone_1 ?? '+880' }}</li>
                        <li>- Mail Us: {{ $basicInfo?->mail ?? 'contact@gmail.com' }}</li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="topbar__right">
                    <div class="topbar__icon">
                        <i class="icofont-location-pin"></i>
                    </div>
                    <div class="topbar__text">
                        <p>{{ $basicInfo?->address ?? 'Dhaka, Bangladesh' }}</p>
                    </div>
                    <div class="topbar__list">
                        <ul>
                            <li><a href="{{ $basicInfo?->fb_link ?? '#' }}"><i class="icofont-facebook"></i></a></li>
                            <li><a href="{{ $basicInfo?->twitter_link ?? '#' }}"><i class="icofont-twitter"></i></a>
                            </li>
                            <li><a href="{{ $basicInfo?->insta_link ?? '#' }}"><i class="icofont-instagram"></i></a>
                            </li>
                            <li><a href="{{ $basicInfo?->youtube_link ?? '#' }}"><i
                                        class="icofont-youtube-play"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- topbar__section__end -->

<!-- header section start -->
<header>
    <div class="headerarea headerarea__2 header__area">
        <div class="container desktop__menu__wrapper">

            <div class="row headerarea__search__wrap align-items-center">
                <div class="col-xl-3 col-lg-3">
                    <div class="headerarea__2__inner justify-content-center">
                        <div class="headerarea__left">
                            <div class="headerarea__left__logo" style="height: 55px;">
                                <a href="{{ route('home') }}">
                                    <img loading="lazy"
                                        src="{{ asset($basicInfo?->light_logo ?? 'frontend/img/logo/logo_1.png') }}"
                                        width="187px" height="48px" alt="logo">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6">
                    <form action="{{ route('search-results') }}">
                        @csrf
                        <div class="headerarea__2__input d-flex">
                            <input type="text" placeholder="Search Course" name="content" required>
                            <button class="btn btn-primary" type="submit"><i class="icofont-search-1"></i></button>
                        </div>
                    </form>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="headerarea__right">
                        <div class="headerarea__button me-2">
                            <a href="#">Join Facebook Group</a>
                        </div>

                        <div class="headerarea__login dropdown">
                            <a href="#" class="dropdown-toggle">
                                <i class="icofont-user-alt-5"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-start dashboard-dropdown-menu">
                                <div class="headerarea__login">
                                    <li><a class="text-dark dropdown-item mx-1 my-1"
                                            href="{{ route('student.dashboard.index') }}">Student Panel</a></li>
                                    <li><a class="dropdown-item text-dark mx-1 my-1"
                                            href="{{ url('admin/dashboards') }}">Teacher Panel</a></li>
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12 col-lg-12 main_menu_wrap">
                        <div class="headerarea__main__menu">
                            <nav>
                                <ul>
                                    <li><a class="headerarea__has__dropdown"
                                            id="{{ Route::is('home') ? 'active-nav' : '' }}"
                                            href="{{ url('/') }}">Home</a></li>
                                    <li><a class="headerarea__has__dropdown"
                                            id="{{ Route::is('course-list') ? 'active-nav' : '' }}"
                                            href="{{ route('course-list') }}">Courses</a></li>
                                    <li><a class="headerarea__has__dropdown"
                                            id="{{ Route::is('teacher.page') ? 'active-nav' : '' }}"
                                            href="{{ route('teacher.page') }}">Teachers</a></li>
                                    <li><a class="headerarea__has__dropdown"
                                            id="{{ Route::is('blog-list') ? 'active-nav' : '' }}"
                                            href="{{ route('blog-list') }}">Blogs</a></li>
                                    <li><a class="headerarea__has__dropdown"
                                            id="{{ Route::is('community-page') ? 'active-nav' : '' }}"
                                            href="{{ route('community-question.index') }}">Q/A Section</a></li>
                                    <li><a class="headerarea__has__dropdown"
                                            id="{{ Route::is('page') ? 'active-nav' : '' }}"
                                            href="{{ route('page', 'about-us') }}">About Us</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Mobile Header -->
    <div class="headerarea headerarea__2 header__sticky header__area">
        <div class="container-fluid mob_menu_wrapper">
            <div class="row align-items-center">
                <div class="col-6">
                    <div class="mobile-logo">
                        <a class="logo__dark" href="{{ route('home') }}">
                            <img loading="lazy"
                                src="{{ asset($basicInfo?->light_logo ?? 'frontend/img/logo/logo_1.png') }}" alt="logo">
                        </a>
                    </div>
                </div>

                <div class="col-4">
                    <div class="header-right-wrap">
                        <div class="mobile-off-canvas">
                            <a class="btn btn-primary btn-sm" href="">Join Group</a>
                        </div>
                    </div>
                </div>

                <div class="col-2">
                    <div class="header-right-wrap">
                        <div class="mobile-off-canvas">
                            <a class="mobile-aside-button" href="#"><i class="icofont-navigation-menu"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header section end -->