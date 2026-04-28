<!-- FIXED DOCTOR DASHBOARD LAYOUT FILE -->
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('assets/images/avatars/apple-touch-icon.png') }}" type="image/png">
     <!-- Plugins CSS -->
    <link href="{{ asset('assets/plugins/vectormap/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
<meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap and App CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/header-colors.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/Backend/dashboard.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/Backend/table.css') }}" />

    <!-- DataTables CSS - MOVED TO HEAD AND CLEANED UP -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <!-- Pusher and Echo Configuration -->
    <script>
        window.appConfig = {
            pusherKey: "{{ env('PUSHER_APP_KEY') }}",
            pusherCluster: "{{ env('PUSHER_APP_CLUSTER') }}",
            broadcaster: "pusher"
        };
    </script>

    <title>My Weightloss Centre</title>
</head>

<body>
<div class="wrapper">
    @include('partials.doctor.sidebar')
    @include('partials.doctor.header')
    <div class="page-wrapper">
        @yield('doctor-content')
    </div>
    @include('partials.doctor.footer')
</body>
</html>
