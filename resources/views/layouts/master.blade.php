<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
  <div id="wrapper" class="d-flex">
    @include('layouts.sidebar')

    <div id="page-content-wrapper" class="flex-grow-1">
      

      <main class="container-fluid">
        @yield('content')
      </main>
    </div>
  </div>

  <script src="{{ asset('js/script.js') }}"></script>
  @yield('scripts')
</body>
</html>