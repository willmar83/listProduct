@extends('layouts.app')

@section('content')
<div class="container">
    <div>

                     @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in11!') }}
    </div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">

 @foreach ($products as $product)
  <div class="col">
    <div class="card">
      <img src="img/{{ $product->image }}" class="card-img-top" alt="Hollywood Sign on The Hill">
      <div class="card-body">
        <h5 class="card-title">{{ $product->name }}{{ $product->image }}</h5>
        <p class="card-text">
          {{ $product->description }}
        </p>{{ $product->price }}
      </div>
    </div>
  </div>
@endforeach

</div>
@endsection
