@extends('layout')

@section('title', 'Login')

@section('content')
  <h1>Login</h1>

  @if(!empty($errors))
    <ul>
      @foreach($errors as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="post" action="login.php">
    <input type="text" name="username" value="{{ $username }}" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
  </form>
@endsection