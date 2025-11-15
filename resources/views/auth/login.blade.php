@extends('layouts.app')
@section('content')
<h2>Login</h2>
<form method="POST" action="/login">
  @csrf
  <label>Email</label>
  <input name="email" value="{{ old('email') }}">
  <label>Password</label>
  <input type="password" name="password">
  <button>Login</button>
  @if($errors->any())<div class="errors">{{ implode(',', $errors->all()) }}</div>@endif
</form>
@endsection
