<h2>Companies</h2>

<a href="{{ route('companies.create') }}">
    Create Company
</a>

<hr>

@foreach($companies as $company)

    <p>
        {{ $company->name }}

        <a href="{{ route('invitations.create',$company) }}">
            Invite Admin
        </a>
    </p>

@endforeach