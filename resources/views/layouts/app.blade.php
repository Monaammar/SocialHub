<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    @livewireStyles
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @livewire('navigation-menu')
        <main>{{ $slot }}</main>
    </div>
    <!-- Check if the user is currently authenticated (logged in) -->
    @if(auth()->check())
    @php
    $pendingCount = \App\Models\Connection::where('friend_id', auth()->id())->where('status', 'pending')->count();
    @endphp

    {{-- Count & check the Session--}}
    @if($pendingCount > 0 && !session()->has('login_alert_shown'))
    <script>
        window.onload = function() {
            alert("Welcome back! You have {{ $pendingCount }} pending friend requests.");
        };
    </script>
    {{-- Session's been stored--}}
    @php
    session()->put('login_alert_shown', true);
    @endphp
    @endif
    @endif

    @livewireScripts
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        Pusher.logToConsole = true;

        var pusher = new Pusher('3cae3ba398d178668147', {
            cluster: 'mt1'
        });

        var channel = pusher.subscribe('social-hub-channel');

        // Listen for the 'new-notification' event on the subscribed Pusher channel
        channel.bind('new-notification', function(data) {

            // Assign the authenticated user's ID from Laravel to a JavaScript variable
            // Using double quotes to wrap the Blade expression ensures the ID is treated as a string by JavaScript, 
            // which prevents syntax highlighting errors in the editor and handles null values safely.
            let currentUserId = "{{ auth()->check() ? auth()->id() : 0 }}";

            // Verify if the notification is intended for the current user and ensure they are not the sender
            if (data.receiver_id == currentUserId && data.sender_id != currentUserId) {

                // Display a real-time browser alert with the notification message
                alert(data.message);

                // Access the notification badge element by its ID
                let counter = document.getElementById('notif-count');

                if (counter) {
                    // Parse the current count and increment it by 1 instantly
                    let currentCount = parseInt(counter.innerText) || 0;
                    counter.innerText = currentCount + 1;
                }
            }
        });
    </script>
</body>

</html>