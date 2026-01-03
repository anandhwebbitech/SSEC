<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Sree Sakthi</title>

    <!-- Template CSS -->
</head>

<body>


    <!-- Topbar -->
    @include('frontend.headerlink')

        @include('frontend.header')

    <!-- MAIN CONTENT AREA -->
    <main class="content-wrapper">
        @yield('content')

    </main>

    <!-- Footer -->

    @include('frontend.footer')


    <!-- JS Files -->    

    @yield('scripts')
</body>
</html>
