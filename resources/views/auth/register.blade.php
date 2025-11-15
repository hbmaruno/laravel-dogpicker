@extends('layouts.app')
@section('content')
<h2>Register</h2>
<form method="POST" action="/register">
  @csrf
  <label>Name</label>
  <input name="name" value="{{ old('name') }}">
  <label>Email</label>
  <input name="email" value="{{ old('email') }}">
  <label>Password</label>
  <input type="password" name="password">
  <label>Confirm</label>
  <input type="password" name="password_confirmation">
  <button>Register</button>
  @if($errors->any())<div class="errors">{{ implode(',', $errors->all()) }}</div>@endif
</form>
@endsection
