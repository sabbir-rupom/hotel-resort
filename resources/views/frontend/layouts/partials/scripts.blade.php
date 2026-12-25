<script src="{{ url('build/assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ url('build/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ url('build/assets/vendor/counterup/jquery.counterup.min.js') }}"></script>
<script src="{{ url('build/assets/js/jquery.waypoints.min.js') }}"></script>
<script src="{{ url('build/assets/js/jquery.validate.min.js') }}"></script>
<script src="{{ url('build/assets/vendor/magnific-popup/jquery.magnific-popup.min.js') }}"></script>

@stack('script-vendor')

@vite('resources/frontend/js/scripts.js')

@include('partials.plugins')

@stack('script')
