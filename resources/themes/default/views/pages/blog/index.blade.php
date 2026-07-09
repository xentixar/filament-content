@extends('filament-content-themes.default::layouts.app')

@section('title', 'Blog - '.config('app.name'))

@section('content')
    <h1>Blog</h1>

    @include('filament-content-themes.default::components.post-list')
@endsection
