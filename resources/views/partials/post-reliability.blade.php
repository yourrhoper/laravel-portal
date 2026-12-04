@if ($reliability)
    <span class="badge post-badge" style="background-color: {{ $reliability->color() }}; color: {{ $reliability->textColor() }};">
        {{ $reliability->emoji() }} {{ $reliability->label() }}
    </span>
@endif
