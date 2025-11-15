@extends('layouts.app')
@section('content')
<h2>Users & their liked dogs</h2>
@foreach($users as $u)
  <div class="user-card">
    <h3>{{ $u->name }}</h3>
    <div class="liked">
      @foreach($u->likedDogs as $d)
        <div class="dog">
          <img src="{{ $d->image_url }}" width="100">
          <div>{{ $d->breed }}</div>
        </div>
      @endforeach
    </div>
  </div>
@endforeach
@endsection
