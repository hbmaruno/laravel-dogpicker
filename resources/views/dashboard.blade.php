@extends('layouts.app')
@section('content')
<h2>Choose up to 3 dogs you like</h2>
<div id="breeds" class="breeds-grid"></div>

<h3>Your liked dogs</h3>
<ul id="liked-list">
  @foreach(auth()->user()->likedDogs as $d)
  <li data-id="{{ $d->id }}">{{ $d->breed }} <img src="{{ $d->image_url }}" width="80"> <button class="unlike-btn" data-id="{{ $d->id }}">Remove</button></li>
  @endforeach
</ul>
@endsection
@push('scripts')
<script>
  window.AUTH_USER = {
    liked: @json($liked)
  };
</script>
@endpush