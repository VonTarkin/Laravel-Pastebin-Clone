@props([
    'type' => 'info',
    'message' => null,
])

@if ($message)
    <div style="
        margin-bottom: 15px;
        padding: 12px;
        border: 1px solid;
        border-radius: 6px;

        @if($type === 'error')
            background: #ffe5e5;
            color: #b00020;
            border-color: #ffb3b3;
        @elseif($type === 'success')
            background: #e6ffed;
            color: #1b5e20;
            border-color: #b7ebc6;
        @else
                background: #eaf4ff;
                color: #0b5394;
            border-color: #b6d7ff;
        @endif
    ">
        {{ $message }}
    </div>
@endif