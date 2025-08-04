<!-- Optional JavaScript -->
<script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('js/jquery-migrate-3.0.1.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/mobile-nav.js') }}"></script>
<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/isotope.js') }}"></script>
<script src="{{ asset('js/jquery.prettyPhoto.js') }}"></script>
<script src="{{ asset('js/jquery.countdown.js') }}"></script>
<script src="{{ asset('js/custom.js') }}"></script>
<!--Rev Slider Start-->
<script type="text/javascript" src="{{ asset('js/rev-slider/js/jquery.themepunch.tools.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/jquery.themepunch.revolution.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/rev-slider.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.actions.min.js') }}">
</script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.carousel.min.js') }}">
</script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.kenburn.min.js') }}">
</script>
<script type="text/javascript"
    src="{{ asset('js/rev-slider/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.migration.min.js') }}">
</script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.navigation.min.js') }}">
</script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.parallax.min.js') }}">
</script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.slideanims.min.js') }}">
</script>
<script type="text/javascript" src="{{ asset('js/rev-slider/js/extensions/revolution.extension.video.min.js') }}">
</script>


@if (Request::getRequestUri() == '/register' || Request::getRequestUri() == '/login')
    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/libs/list.js/list.min.js') }}"></script>
    <script src="{{ asset('assets/libs/list.pagination.js/list.pagination.min.js') }}"></script>

    <!-- listjs init -->
    <script src="{{ asset('js/backend/pages/listjs.init.js') }}"></script>
    <script src="{{ asset('js/backend/pages/form-wizard.init.js') }}"></script>
    <script src="{{ asset('js/backend/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('js/backend/plugins.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('js/backend/app.js') }}"></script>
    <!-- particles js -->
    <script src="{{ asset('js/particles.js/particles.js') }}"></script>
    <!-- particles app js -->
    <script src="{{ asset('js/backend/pages/particles.app.js') }}"></script>
    <!-- password-addon init -->
    <script src="{{ asset('js/backend/pages/password-addon.init.js') }}"></script>
@endif
