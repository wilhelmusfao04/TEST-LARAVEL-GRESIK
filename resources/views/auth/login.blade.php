<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <form id="fakeLoginForm">
        <div>
            <label for="email">Email</label><br>
            <input
                id="email"
                name="email"
                type="email"
                required
            >
        </div>

        <div style="margin-top:12px;">
            <label for="password">Password</label><br>
            <input
                id="password"
                name="password"
                type="password"
                required
            >
        </div>

        <div style="margin-top:12px;">
            <label>
                <input type="checkbox" name="remember">
                Remember me
            </label>
        </div>

        <div style="margin-top:12px;">
            <button type="submit">Masuk</button>
        </div>
    </form>

    <script>
        document.getElementById('fakeLoginForm').addEventListener('submit', function (e) {
            e.preventDefault(); // cegah submit ke backend
            window.location.href = "/sppd"; // langsung redirect
        });
    </script>

</body>
</html>
