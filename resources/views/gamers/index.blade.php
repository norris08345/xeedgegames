<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamers List</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap');

    .header-bar {
        display: flex;
        justify-content: space-between; /* heading on left, button on right */
        align-items: center;
        width: 90%;
        margin: 30px auto 0 auto;
    }

    .register-btn {
        background-color: #00ffea;
        color: #0f0f0f;
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        box-shadow: 0 0 10px #00ffc3;
        transition: 0.3s ease;
    }

    .register-btn:hover {
        background-color: #00bfa5;    /* darker teal on hover */
        color: #ffffff;               /* bright white text */
        box-shadow: 0 0 20px #00ffea; /* stronger glow */
        text-decoration: none; 
    }


        body {
            margin: 0;
            padding: 0;
            font-family: 'Orbitron', sans-serif;
            background: #0f0f0f url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            color: #fff;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            color: #00ffea;
            margin-top: 30px;
            text-shadow: 0 0 10px #00ffc3;
        }

        table {
            width: 90%;
            margin: 40px auto;
            border-collapse: collapse;
            background-color: rgba(20, 20, 20, 0.95);
            border: 2px solid #00ffea;
            box-shadow: 0 0 20px #00ffc3;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #222;
        }

        th {
            background-color: #00ffea;
            color: #0f0f0f;
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #1a1a1a;
        }

    a {
        color: #00eaff;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s ease;
    }

    a:hover {
        color: #00ffae;
        text-shadow: 0 0 5px #00ffea;
    }

    form {
        display: inline;
    }

    button {
        background-color: #ff1744;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s ease;
        box-shadow: 0 0 5px #ff1744;
    }

    button:hover {
        background-color: #ff4569;
        box-shadow: 0 0 10px #ff1744;
    }

    .actions a, .actions form {
        margin-right: 10px;
    }

        /* Scrollbar styling for dark theme */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #1f1f1f;
    }

    ::-webkit-scrollbar-thumb {
        background: #00ffea;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #00ffc3;
    }

    tbody tr {
        transition: 0.3s ease;
    }

    tbody tr:hover {
        background-color: #0d2f2f;       /* teal glow background */
        box-shadow: 0 0 15px #00ffea;    /* neon glow */
        transform: scale(1.01);
    }

    </style>
</head>
<body>
    <div class="header-bar">
        <h1>👾 Gamer Control Panel</h1>
        <a href="{{ route('gamers.create') }}" class="register-btn">➕ Register New Gamer</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($gamers as $gamer)
            <tr>
                <td>{{ $gamer->id }}</td>
                <td>{{ $gamer->username }}</td>
                <td>{{ $gamer->password }}</td>
                <td>
                    <a href="{{ route('gamers.edit', $gamer->id) }}">✏ Edit</a> |
                    <form action="{{ route('gamers.destroy', $gamer->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this User?')">🗑 Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>


</body>
</html>