<!DOCTYPE html>
<html lang="en">

<head>

    <title>Health Center</title>
    <!--

Template 2098 Health

http://www.tooplate.com/view/2098-health

-->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Tooplate">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/tooplate-style.css') }}">

    <style>
        .rounded-circle {
            border-radius: 50px
        }

        /* auto fill */
        .img-fill {
            object-fit: cover;
            /* gambar penuh tanpa distorsi */
            object-position: center;
            /* posisi tengah */
        }

        /* scroll buat testimonial */
        .scroll-row {
            display: flex;
            flex-wrap: nowrap;
            /* ⛔ cegah turun ke baris bawah */
            overflow-x: auto;
            gap: 16px;
            padding-bottom: 10px;
        }

        .scroll-row::-webkit-scrollbar {
            height: 8px;
        }

        .scroll-row::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 4px;
        }

        /* row */
        .news-info p {
            white-space: nowrap;
            /* jangan pindah baris */
            overflow: hidden;
            /* sembunyikan teks lebih */
            text-overflow: ellipsis;
            /* kasih "..." di akhir */
        }


        .service-info p {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            /* maksimal 4 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>

<body id="top" data-spy="scroll" data-target=".navbar-collapse" data-offset="50">

    @include('layouts.frontend.navbar')
    @yield('content')
    @include('layouts.frontend.footer')

    <!-- SCRIPTS -->
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/smoothscroll.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
</body>

</html>
