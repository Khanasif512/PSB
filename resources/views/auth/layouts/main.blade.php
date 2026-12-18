
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"><!-- End Required meta tags -->
    <!-- Begin SEO tag -->
  <title>{{ $settings?->site_name ?? 'Company Name' }}</title>
    <meta property="og:title" content="Sign In">
    <meta name="author" content="">
    <meta property="og:locale" content="en_US">
    <meta name="description" content="Responsive admin theme build on top of Bootstrap 4">
    <meta property="og:description" content="Responsive admin theme build on top of Bootstrap 4">
    <link rel="canonical" href="">
    <meta property="og:url" content="">
    <meta property="og:site_name" content="{{ $settings?->site_name}}">
 
    <!-- Favicons -->
      <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('Backend/settingsimage/' . @$settings->favicon ) }}">
    <link rel="shortcut icon" href="{{ asset('Backend/settingsimage/' .@$settings->favicon ) }}">
    <meta name="theme-color" content="#3063A0"><!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Fira+Sans:400,500,600" rel="stylesheet"><!-- End GOOGLE FONT -->

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  
    <!-- END PLUGINS STYLES -->
    <!-- BEGIN THEME STYLES -->
    <link rel="stylesheet" href="{{ asset('Backend/assets/stylesheets/theme.min.css') }}" data-skin="default">
    <link rel="stylesheet" href="{{ asset('Backend/assets/stylesheets/theme-dark.min.css') }}" data-skin="dark">
    <link rel="stylesheet" href="{{ asset('Backend/assets/stylesheets/custom.css') }}">
    <script>
      var skin = localStorage.getItem('skin') || 'default';
      var disabledSkinStylesheet = document.querySelector('link[data-skin]:not([data-skin="' + skin + '"])');
      // Disable unused skin immediately
      disabledSkinStylesheet.setAttribute('rel', '');
      disabledSkinStylesheet.setAttribute('disabled', true);
      // add loading class to html immediately
      document.querySelector('html').classList.add('loading');
    </script><!-- END THEME STYLES -->
  </head>
  <body>
    <main class="auth">

     @yield('authlog')
 
      <footer class="auth-footer"> Designed & Developed by <span class="bg-primary p-1 " style="border-radius:15px;"><a class="text-white " 
                  href="https://linktechbd.com/">Link-up Technology</a></span> 
      </footer>
    </main>
    <!-- BEGIN BASE JS -->
    <script src="{{ asset('Backend/assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('Backend/assets/vendor/popper.js/umd/popper.min.js') }}"></script>
    <script src="{{ asset('Backend/assets/vendor/bootstrap/js/bootstrap.min.js') }}"></script> <!-- END BASE JS -->
    <!-- BEGIN PLUGINS JS -->
    <script src="{{ asset('Backend/assets/vendor/flatpickr/flatpickr.min.js') }}"></script>
    {{-- data table  --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- END PLUGINS JS -->
    <!-- BEGIN THEME JS -->
    <script src="{{ asset('Backend/assets/javascript/theme.min.js') }}"></script> <!-- END THEME JS -->
    <!-- BEGIN PAGE LEVEL JS -->
    
  </body>
</html>