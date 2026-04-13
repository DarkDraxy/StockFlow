
    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}   "></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('assets/js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('assets/js/demo/chart-pie-demo.js') }}"></script>



@if(session()->has('message'))

    <script>
        const message = @json(session('message'));

        Swal.fire({
            title: message.content,
            icon: message.type,
        });

    </script>

@endif

@if($errors->any())

    {{-- <h1>{{ $errors }}</h1> --}}

    <script>

        const errors = @json($errors);

        console.log(errors)

        Swal.fire({
            title: 'Error',
            icon: 'error',
            html: `<ul> @foreach ($errors as $error) <li class="alert alert-danger">{{ $error }}</li>  @endforeach </ul>`
        });

    </script>

@endif
