<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add / Edit Users</title>
</head>
<body>
    <h1>{{ isset($editUser) ? 'Edit User' : 'Add New User' }}</h1>

    <form action="{{ isset($editUser) ? route('update_user', $editUser->id) : route('store_user') }}" method="POST">
        @csrf

        <input type="text" name="first_name" placeholder="First Name" value="{{ $editUser->first_name ?? '' }}" required>
        <input type="text" name="last_name" placeholder="Last Name" value="{{ $editUser->last_name ?? '' }}" required>
        <input type="number" name="age" placeholder="Age" value="{{ $editUser->age ?? '' }}" required>
        <input type="email" name="email" placeholder="Email" value="{{ $editUser->email ?? '' }}" required>
        <input type="password" name="password" placeholder="Password" {{ isset($editUser) ? '' : 'required' }}>

        <button type="submit">{{ isset($editUser) ? 'Update User' : 'Add User' }}</button>
    </form>

    <h1>All Users</h1>
    <ul>
        @foreach($users as $user)
            <li>
                {{ $user->first_name }} {{ $user->last_name }} {{ $user->age }} - {{ $user->email }}

                <a href="{{ route('edit_user', $user->id) }}">Edit</a>

                <form action="{{ route('delete_user', $user->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
