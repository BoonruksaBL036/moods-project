<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #f8f9fa;
        }
        .card {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <div class="card p-4 shadow-sm">
        <h1 class="text-center mb-4">Register</h1>
        <form id="registerForm">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <div id="errorMessage" class="text-danger mt-3 text-center"></div>
        <div class="mt-3 text-center">
            <p>Already have an account? <a href="/login">Login</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const password_confirmation = document.getElementById('password_confirmation').value;
            const errorMessage = document.getElementById('errorMessage');

            if (password !== password_confirmation) {
                errorMessage.textContent = 'Passwords do not match.';
                return;
            }

            axios.post('/api/register', {
                name: name,
                email: email,
                password: password,
            })
            .then(function (response) {
                console.log(response.data);
                localStorage.setItem('accessToken', response.data.access_token);
                window.location.href = '/dashboard';
            })
            .catch(function (error) {
                console.error(error);
                let errorMsg = 'An error occurred during registration.';
                if (error.response && error.response.data && error.response.data.errors) {
                    errorMsg = Object.values(error.response.data.errors).flat().join(' ');
                }
                errorMessage.textContent = errorMsg;
            });
        });
    </script>
</body>
</html>