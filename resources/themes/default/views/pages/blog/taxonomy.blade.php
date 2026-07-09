@extends('filament-content-themes.default::layouts.app')

@section('title', $term->name.' - '.config('app.name'))

@section('content')
    <h1>{{ $term->name }}</h1>

    @if ($term->description)
        <p class="muted">{{ $term->description }}</p>
    @endif

    @include('filament-content-themes.default::components.post-list', [
        'emptyMessage' => 'No posts in this '.$term->taxonomy.'.',
    ])
@endsection
