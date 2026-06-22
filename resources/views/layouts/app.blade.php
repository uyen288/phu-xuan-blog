<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>@yield('title', 'Phú Xuân Blog') | Phú Xuân Blog</title>

     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
     @stack('styles')

</head>

<body class="bg-light">
     @include('partials.navbar')

     <main class="container py-4">

          @include('partials.flash-messages')

          @yield('content')
     </main>

     @include('partials.footer')

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

     <script>
          document.addEventListener('DOMContentLoaded', function () {
               document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
                    setTimeout(function () {
                         var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                         if (bsAlert) bsAlert.close();
                    }, 5000);
               });
          });

          document.addEventListener('keydown', function (e) {
               if (e.key === 'Escape') {
                    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
                         bootstrap.Alert.getOrCreateInstance(alert).close();
                    });
               }
          });
     </script>

     @stack('scripts')
</body>

</html>