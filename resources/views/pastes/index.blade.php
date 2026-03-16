@extends('layouts.app')

@section('title')
    All Pastes
@endsection

@section('content')
    <h2>Recent pastes</h2>

    @if ($pastes->count() === 0)
        <p>No pastes found.</p>
    @else
        <div style="margin-bottom: 20px;">
            @foreach ($pastes as $paste)
                <div style="padding: 12px 0; border-bottom: 1px solid #ccc;">
                    <h3 style="margin: 0 0 8px 0;">
                        <a href="/{{ $paste->slug }}">
                            {{ $paste->title }}
                        </a>
                    </h3>

                    <div style="font-size: 14px; color: #666;">
                        Slug: {{ $paste->slug }}
                    </div>

                    <div style="font-size: 14px; color: #666;">
                        Created: {{ $paste->created_at }}
                    </div>
                </div>
            @endforeach
        </div>

        <x-pagination :paginator="$pastes" />
    @endif
@endsection