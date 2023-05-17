<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="../../">
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{csrf_token()}}">
    <meta name="description" content="A powerful and conceptual apps base dashboard template that especially build for developers and programmers.">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="{{asset('assets/favicon.png')}}">
    <!-- Page Title  -->
    <title>Multi vendor E-commerce | Admin Panel</title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{asset('assets/css/dashlite.css')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('assets/css/theme.css')}}">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{asset('./assets/gc-css/dashlite.css?ver=2.2.0')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('./assets/gc-css/theme.css?ver=2.2.0')}}">
    <link rel="stylesheet" href="{{asset('assets/css/editors/tinymce.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/editors/summernote.css?ver=2.2.0')}}">
    <link rel="stylesheet" href="{{asset('assets/css/dark-mode.css')}}">
    {{--    summer note--}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>

  {{-- <script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('2b3524517740a2675ab7', {
      cluster: 'ap1'
    });
    var channel = pusher.subscribe('popup-channel');
    channel.bind('order-notify', function(data) {
      alert(JSON.stringify(data));
    });
  </script> --}}
</head>

