<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/png">
    @include('layouts.css')
    @stack('pusher')
    
    <!--Rev Slider End-->
    <title>@yield('title')</title>
</head>

<body>

    <!--Wrapper Start-->
    <div class="wrapper">
        <!--Header Start-->
        <header id="main-header" class="main-header">
            <!--topbar-->
            @include('layouts.topbar')
            <!--topbar end-->

            <!--Logo + Navbar Start-->
            @include('layouts.navbar')
            <!--Logo + Navbar End-->
        </header>
        <!--Header End-->

        <!--Main Slider Start-->
        @yield('slider')
        <!--Main Slider Start-->

        <!--Main Content Start-->
        @yield('content')
        <!--Main Content End-->

        <!--Main Footer Start-->
        @include('layouts.footer')
        <!--Main Footer End-->
    </div>
    <!--Wrapper End-->



    @include('layouts.scripts')
    <script>
        // function cekCheckbox() {
        //     var checkbox = document.getElementById("exampleCheckbox");
        //     var submitButton = document.getElementById("submitButton");

        //     // Memeriksa apakah checkbox dicentang
        //     if (checkbox.checked) {
        //         // Menghapus atribut disabled dari tombol
        //         submitButton.removeAttribute("disabled");
        //     } else {
        //         // Menambahkan atribut disabled ke tombol
        //         submitButton.setAttribute("disabled", "disabled");
        //     }
        // }

        function cekCheckbox() {
            var checkbox = document.getElementById("exampleCheckbox");
            var submitButton = document.getElementById("submitButton");
            var submitManualButton = document.getElementById("submitManualButton");

            console.log("Checkbox Checked:", checkbox.checked);
            console.log("Submit Button:", submitButton);
            console.log("Submit Manual Button:", submitManualButton);

            if (checkbox.checked) {
                if (submitButton) {
                    submitButton.removeAttribute("disabled");
                    console.log("Submit Button Enabled");
                }
                if (submitManualButton) {
                    submitManualButton.removeAttribute("disabled");
                    console.log("Submit Manual Button Enabled");
                }
            } else {
                if (submitButton) {
                    submitButton.setAttribute("disabled", "disabled");
                    console.log("Submit Button Disabled");
                }
                if (submitManualButton) {
                    submitManualButton.setAttribute("disabled", "disabled");
                    console.log("Submit Manual Button Disabled");
                }
            }
        }
    </script>
    @stack('script')
</body>

</html>
