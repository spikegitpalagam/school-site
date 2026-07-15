<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'St. Bernadette Montessori Academy')</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans">

  @include('partials.navbar')

  @yield('content')

  @include('partials.footer')

  {{-- Page-specific <script> blocks (carousel logic, gallery logic, etc.)
       get pushed here from each individual page using @push('scripts') --}}
  @stack('scripts')

</body>
</html>
