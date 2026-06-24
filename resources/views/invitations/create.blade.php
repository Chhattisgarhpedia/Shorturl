<h2>
Invite Admin For {{ $company->name }}
</h2>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="POST">

    @csrf

    <input
        type="email"
        name="email"
        placeholder="Admin Email"
    >

    <button type="submit">
        Send Invitation
    </button>

</form>