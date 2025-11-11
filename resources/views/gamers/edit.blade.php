<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap');

        body {
            margin: 0;
            padding: 0;
            font-family: 'Orbitron', sans-serif;
            background: #0b0b0b url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        h1 {
            color: #00ffea;
            text-shadow: 0 0 10px #00ffc3;
            margin-bottom: 30px;
        }

        form {
            background-color: rgba(25, 25, 25, 0.95);
            padding: 40px;
            border-radius: 10px;
            border: 2px solid #00ffea;
            box-shadow: 0 0 20px #00ffc3;
            width: 320px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #00ffea;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 2px solid #00ffea;
            border-radius: 5px;
            background-color: #1a1a1a;
            color: #ffffff;
            font-size: 1rem;
        }

        input::placeholder {
            color: #888;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #00ffea;
            color: #000;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 0 10px #00ffea;
        }

        button:hover {
            background-color: #00ffc3;
            box-shadow: 0 0 15px #00ffc3;
        }

        a {
            margin-top: 20px;
            display: inline-block;
            color: #00eaff;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease;
        }

        a:hover {
            color: #00ffae;
            text-shadow: 0 0 5px #00ffea;
        }
    </style>
</head>
<body>
    <h1>🎯 Edit Gamer</h1>

    <form action="{{ route('gamers.update', $gamer->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Username:</label>
        <input type="text" name="username" value="{{ $gamer->username }}" required><br><br>
        <label>Password:</label>
        <input type="password" name="password" value="{{ $gamer->password }}" required><br><br>
        <button type="submit">💾 Update</button>
    </form>
    <br>
    <a href="{{ route('gamers.index') }}">⬅ Back to List</a>

</body>
</html>