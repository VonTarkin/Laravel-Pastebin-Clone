@extends('layouts.app')

@section('title')
    Create Paste
@endsection

@section('content')
    <h2>Create a new paste</h2>

    <form action="/paste" method="POST">
        @csrf

        <div style="margin-bottom: 10px;">
            <label for="title">Paste title:</label>
        </div>

        <div style="margin-bottom: 15px;">
            <input type="text" name="title" id="title" value="{{ old('title') }}" style="width: 400px;">
        </div>

        <div>
            <label for="content">Paste content:</label>
        </div>

        <div>
            <textarea name="content" id="content" rows="12" cols="80">{{ old('content') }}</textarea>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Save paste</button>
        </div>
    </form>
@endsection