<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="google-site-verification" content="vuyjo4ub0R_bzmGs6DigIh7oddA5D-MrUq7SHKKeCt0" />
    <meta name="google-site-verification" content="gRJjuXNy14R7YgVxUpK5oIht16ICHTRFe-bDoVW0Lj8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tittle ?? 'Anur Mustakim' }}</title>

    <link rel="shortcut icon" href="{{ asset('storage/img/logo.webp') }}" type="image/x-icon">
    <!-- bootstrap css -->
    <link rel="stylesheet" href="{{ asset('storage/css/plugins/bootstrap.min.css') }}">
    <!-- font awesome css -->
    <link rel="stylesheet" href="{{ asset('storage/css/plugins/font-awesome.min.css') }}">
    <!-- swiper css -->
    <link rel="stylesheet" href="{{ asset('storage/css/plugins/swiper.min.css') }}">
    <!-- fancybox css -->
    <link rel="stylesheet" href="{{ asset('storage/css/plugins/fancybox.min.css') }}">
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('storage/css/style.css') }}">
</head>
<body>

    <!-- app -->
    <div class="art-app">

        <!-- mobile top bar -->
        <div class="art-mobile-top-bar"></div>

        <!-- app wrapper -->
        <div class="art-app-wrapper">

            <!-- app container -->
            <div class="art-app-container">

                <!-- skill left bar -->
                @include('components.sidebar') 
        
                <!-- mid content -->
                @yield('content')
                    
                <!-- navbar right -->
                @include('components.navbar')
                    
            </div>
            <!-- app container end -->
        </div>
        <!-- app wrapper end -->

        <!-- preloader -->
        <div class="art-preloader">
            <div class="art-preloader-content">
                <h4>Anur Mustakim</h4>
                <div id="preloader" class="art-preloader-load"></div>
            </div>
        </div>
        <!-- preloader end -->
    </div>

    <script src="{{ asset('storage/js/plugins/jquery.min.js') }}"></script>
    <!-- anime js -->
    <script src="{{ asset('storage/js/plugins/anime.min.js') }}"></script>
    <!-- swiper js -->
    <script src="{{ asset('storage/js/plugins/swiper.min.js') }}"></script>
    <!-- progressbar js -->
    <script src="{{ asset('storage/js/plugins/progressbar.min.js') }}"></script>
    <!-- smooth scrollbar js -->
    <script src="{{ asset('storage/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <!-- overscroll js -->
    <script src="{{ asset('storage/js/plugins/overscroll.min.js') }}"></script>
    <!-- typing js -->
    <script src="{{ asset('storage/js/plugins/typing.min.js') }}"></script>
    <!-- isotope js -->
    <script src="{{ asset('storage/js/plugins/isotope.min.js') }}"></script>
    <!-- fancybox js -->
    <script src="{{ asset('storage/js/plugins/fancybox.min.js') }}"></script>
    <!-- swup js -->
    <script src="{{ asset('storage/js/plugins/swup.min.js') }}"></script>

    <!-- main js -->
    <script src="{{ asset('storage/js/main.js') }}"></script>
    <!-- smooth scrolling js -->
    <script src="{{ asset('storage/js/smoothscroll.js') }}"></script>

    <!-- SMTPJS Elastic email config for contact form-->
    <script src="https://smtpjs.com/v3/smtp.js"></script>
    <script>
        function sendemail() {
            Email.send({
                SecureToken : "c8b8ef37-3c49-42df-a57a-8fc9d6c3fc01",
                To: 'mursalinir@gmail.com',
                From: "mursalinir@gmail.com",
                Subject: "Message from portfolio contact form",
                Body: "Name: " + document.getElementById("name").value
                        + "<br> Email: " + document.getElementById("email").value
                        + "<br> Message: <br>" + document.getElementById("message").value
            }).then(
                message => alert("Mail sent successfully. Thank you for contact with me. I will reply you back as soon as possible.")
            );
        }
    </script>
</body>
</html>
