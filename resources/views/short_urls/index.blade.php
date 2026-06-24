<h2>Short URLs => Welcome - {{ auth()->user()->role }}, Login as - {{ auth()->user()->name }}</h2>

@if(auth()->user()->role !== 'super_admin')
<a href="{{ route('short-urls.create') }}">
    Create URL
</a>
@endif

<hr>

@foreach($urls as $url)

<p>
    @if(auth()->user()->role === 'super_admin')
        {{ $url->company->name }}     =>
    @endif

    {{ $url->original_url }}
    |
    <a href="{{ url($url->short_code) }}" target="_blank">
    {{ url($url->short_code) }}
    </a> 
    |
    Clicks: {{ $url->clicks }}
</p>


@endforeach


<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit">
        Logout
    </button>
</form>