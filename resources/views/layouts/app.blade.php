<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>DogPicker</title>
  <link rel="stylesheet" href="/css/app.css">
</head>
<body>
  <nav class="nav">
    <div class="nav-inner">
      <a href="/dashboard">DogPicker</a>
      @auth
        <a href="/users">Users</a>
        <a href="/profile/edit">Profile</a>
        <form method="POST" action="/logout" style="display:inline">@csrf<button class="btn-link">Logout</button></form>
      @endauth
      @guest
        <a href="/login">Login</a>
        <a href="/register">Register</a>
      @endguest
    </div>
  </nav>

  <main class="container">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @yield('content')
  </main>

  <script src="/js/app.js"></script>
  @stack('scripts')
</body>
</html>
