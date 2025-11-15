@extends('layouts.app')
@section('content')
<h2>Edit Profile</h2>
<form method="POST" action="/profile/update">
  @csrf
  <label>Name</label>
  <input name="name" value="{{ auth()->user()->name }}">
  <label>Email</label>
  <input name="email" value="{{ auth()->user()->email }}">
  <label>Password (leave blank to keep)</label>
  <input type="password" name="password">
  <label>Confirm</label>
  <input type="password" name="password_confirmation">
  <button>Save</button>
</form>
@endsection
