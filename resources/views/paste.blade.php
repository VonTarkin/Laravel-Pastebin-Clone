@extends('layouts.app')

@section('title')
    {{ $paste->title }}
@endsection

@section('content')
    <h2>{{ $paste->title }}</h2>

    <p>
        <strong>Slug:</strong> {{ $paste->slug }}
    </p>

    <pre>{{ $paste->content }}</pre>
@endsection