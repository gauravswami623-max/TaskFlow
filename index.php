<!DOCTYPE html>
<html>
    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <title>TaskFlow</title>

        

    </head>

    <body class ="bg-light">
    
        <div class="container min-vh-100 d-flex align-items-center py-5">
            <div class="row g-0 shadow-lg rounded-4 overflow-hidden w-100">
                <div class="col-md-6 bg-dark text-white p-5 d-flex flex-column justify-content-center">
                    <h1 class="display-4 fw-bold">TaskFlow</h1>
                    <h5>Plan. Organize. Achieve.</h5>
                    <p >
                        Manage your tasks effortlessly.
                        Stay organised and get more done everyday.
                    </p>
                </div>

                    <div class="col-md-6 bg-white p-5">
                        <h3 class="text-center mb-4">Login to TaskFlow</h3>
                        <form method="POST" action="check.php">

                        <div class ="mb-3">
                            <label class="form-label">Email : </label>
                            <input type="email" name="email" class="form-control" required>
                            <br>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password : </label>
                            <input type="text" name="pass" id ="password" class="form-control" required>

                            <button type="button" class = "btn btn-outline-secondary">
                                show password
                            </button>
                            <br>
                        </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button><br><br>

                        </form>

                

                            <h4>If you have'nt sign up yet sign up first</h4>
                            <a href="registration.php" class="btn btn-outline-primary">Sign up</a>
                    
                </div>
            </div>
        </div>

                    <script>
                            let passwordInput = document.getElementById("password");
                            passwordInput.type = "password";
                    </script>

    </body>
</html>