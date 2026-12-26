@extends('layout')

@section('title', 'All Resources')

@section('content')
  <h1>Resources</h1>

  <form method="get" action="index.php">
    <input type="text" name="q" value="{{ $q }}" placeholder="Search title">
    <input type="text" name="topic" value="{{ $topic }}" placeholder="Topic">
    <button type="submit">Filter</button>
  </form>

  @forelse($resources as $resource)
    @include('partials.resource-card', ['resource' => $resource])
  @empty
    <p>No resources match your search.</p>
  @endforelse
@endsection