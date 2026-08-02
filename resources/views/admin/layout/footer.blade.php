    <script src="{{ asset('assets/bundles/libscripts.bundle.js') }}"></script>
    <script src="{{ asset('assets/bundles/vendorscripts.bundle.js') }}"></script>  
    <script src="{{ asset('assets/bundles/datatablescripts.bundle.js') }}"></script>

    <script src="{{ asset('assets/plugins/autosize/autosize.js') }}"></script>
    <script src="{{ asset('assets/plugins/momentjs/moment.js') }}"></script> 
    <script src="{{ asset('assets/plugins/dropzone/dropzone.js') }}"></script>
    <!-- Bootstrap Material Datetime Picker Plugin Js --> 
    <script src="{{ asset('assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>
    <script src="{{ asset('assets/bundles/mainscripts.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/pages/tables/jquery-datatable.js') }}"></script>
    <script src="{{ asset('assets/js/pages/forms/basic-form-elements.js') }}"></script>
    {{-- <script src="https://code.jquery.com"></script> --}}
    <style>
    .modal-backdrop.fade.show {
        display: none;
    }
    </style>
    @stack('scripts')
</body>
</html>