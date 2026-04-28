<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customre Dashboard</title>
    <link rel="icon" href="{{ asset('assets/images/avatars/apple-touch-icon.png') }}" type="image/png">
    <meta name="csrf-token" content="{{ csrf_token() }}">
 @vite(['resources/js/app.js'])
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('doctor/assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('doctor/assets/css/chat.css') }}" />
    <link rel="stylesheet" href="{{ asset('doctor/assets/css/right-sidebar.css') }}" />
    <link rel="stylesheet" href="{{ asset('doctor/assets/css/left-sidebar.css') }}" />
</head>
<body>
<div class="container-fluid p-0 main-container">
    <div class="row g-0">
        @include('customer.components.partial.header')
        @include('customer.components.patient-sidebar')
        @include('customer.components.chat-area')
        @include('customer.components.model.scheduled-calendar')
        @include('customer.components.right-sidebar')
    </div>
</div>
@include('customer.components.mobile.patient-info')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('doctor/js/chat.js') }}"></script>
</body>
</html>
