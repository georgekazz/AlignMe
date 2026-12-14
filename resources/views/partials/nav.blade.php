{{-- Top navigation of every signed-in page. --}}
@php
    $navItems = [
        ['dashboard', 'Dashboard'],
        ['uploadfile', 'Upload'],
        ['createproject', 'New project'],
        ['vote', 'Vote'],
        ['force-tree', 'Graph Explorer'],
    ];
@endphp
<header class="am-nav" id="amNav">
    <div class="am-nav-inner">
        <a href="{{ url('/dashboard') }}" class="am-brand" aria-label="Alignment home">
            <span class="am-logo"><img src="{{ asset('img/favicon.png') }}" alt=""></span>
            <span>Alignment</span>
        </a>
        <nav class="am-links" aria-label="Main">
            @foreach ($navItems as [$path, $label])
                <a href="{{ url('/' . $path) }}" @if (request()->is($path)) class="active" aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="am-user">
            <span class="am-avatar" id="amAvatar" aria-hidden="true"></span>
            <span class="am-user-name" id="amUserName"></span>
            <button type="button" class="am-signout" id="amSignOut">Sign out</button>
        </div>
    </div>
</header>
