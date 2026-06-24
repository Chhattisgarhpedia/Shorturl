<h2>Create Account</h2>

<p>Email: {{ $invitation->email }}</p>

<form method="POST">

    @csrf

    <input
        type="text"
        name="name"
        placeholder="Name"
    >

    <br><br>

    <input
        type="password"
        name="password"
        placeholder="Password"
    >

    <br><br>

    <input
        type="password"
        name="password_confirmation"
        placeholder="Confirm Password"
    >

    <br><br>

    <button type="submit">
        Create Account
    </button>

</form>