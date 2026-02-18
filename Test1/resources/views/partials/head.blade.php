    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bazar de Alejandro')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            500: '#FDFF38',
                            600: '#FF5E3D',
                            700: '#FDFF38',
                        }
                    }
                }
            }
        }
    </script>
    @stack('styles')