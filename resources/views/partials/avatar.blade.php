@if($u->avatarUrl())
    <img src="{{ $u->avatarUrl() }}" alt="{{ $u->name }}" class="avatar {{ $class ?? '' }}">
@else
    <span class="avatar {{ $class ?? '' }}">{{ $u->initials() }}</span>
@endif
