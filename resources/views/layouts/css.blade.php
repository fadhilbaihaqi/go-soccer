 <!-- Bootstrap CSS -->
 <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
 <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
 <link rel="stylesheet" href="{{ asset('css/color.css') }}">
 <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/fontawesome.css') }}">
 <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/prettyPhoto.css') }}">
 <!--Rev Slider Start-->
 <link rel="stylesheet" href="{{ asset('js/rev-slider/css/settings.css') }}" type='text/css' media='all' />
 <link rel="stylesheet" href="{{ asset('js/rev-slider/css/layers.css') }}" type='text/css' media='all' />
 <link rel="stylesheet" href="{{ asset('js/rev-slider/css/navigation.css') }}" type='text/css' media='all' />

 <link href="{{ asset('css/backend/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
 <!-- Icons Css -->
 <link href="{{ asset('css/backend/icons.min.css') }}" rel="stylesheet" type="text/css" />
 <!-- App Css-->
 <link href="{{ asset('css/backend/app.min.css') }}" rel="stylesheet" type="text/css" />
 <!-- custom Css-->
 <link href="{{ asset('css/backend/custom.min.css') }}" rel="stylesheet" type="text/css" />
 <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

 @if (Request::getRequestUri() == '/register' ||Request::getRequestUri() == '/login' )
     <!-- Layout config Js -->
     <script src="{{ asset('js/backend/layout.js') }}"></script>
     <!-- Bootstrap Css -->
     <link href="{{ asset('css/backend/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
     <!-- Icons Css -->
     <link href="{{ asset('css/backend/icons.min.css') }}" rel="stylesheet" type="text/css" />
     <!-- App Css-->
     <link href="{{ asset('css/backend/app.min.css') }}" rel="stylesheet" type="text/css" />
     <!-- custom Css-->
     <link href="{{ asset('css/backend/custom.min.css') }}" rel="stylesheet" type="text/css" />
 @endif
