<h2>Create Short URL</h2>

<form method="POST" action="{{ route('short-urls.store') }}">
    @csrf

    <input
        type="url"
        name="original_url"
        placeholder="https://google.com">

    <button type="submit">
        Generate
    </button>
</form>