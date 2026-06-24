<h2>Create Company</h2>

<form method="POST" action="{{ route('companies.store') }}">
    @csrf

    <input
        type="text"
        name="name"
        placeholder="Company Name"
    >

    <button type="submit">
        Save
    </button>
</form>