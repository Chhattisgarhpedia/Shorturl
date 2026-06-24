<h2>Invite User</h2>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="POST">

    @csrf

    <input
        type="email"
        name="email"
        placeholder="Email">

    <br><br>

    <select name="role">
        <option value="admin">Admin</option>
        <option value="member">Member</option>
    </select>

    <br><br>

    <button type="submit">
        Invite
    </button>

</form>