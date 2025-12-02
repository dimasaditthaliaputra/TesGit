<?php
require_once __DIR__ . '/../../../includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Bro</title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/app.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/app-light.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/app.css">
    <style>
        body {
            overflow: hidden;
        }
    </style>

</head>
<body>
    <section class="vh-100 d-flex flex-column align-items-center justify-content-center bg-primary">
        <div class="container-fluid">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-md-9 col-lg-6 col-xl-5">
                    
                </div>
                <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                    <form id="formData">
                        <div class="mb-3 text-center">
                            <h2 class="fw-bold fs-1">Sign In</h2>
                        </div>
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="text"
                                id="form3Example3"
                                class="form-control form-control-lg"
                                placeholder="Enter Username"
                                name="username" />
                        </div>

                        <div data-mdb-input-init class="form-outline mb-3">
                            <input type="password"
                                id="form3Example4"
                                class="form-control form-control-lg"
                                placeholder="Enter password"
                                name="password" />
                        </div>

                        <div class="d-flex column align-items-start mb-4">
                            <span class="error-message text-danger small">
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="form-check mb-0">
                                <input class="form-check-input me-2"
                                    type="checkbox"
                                    value="true"
                                    id="form2Example3"
                                    name="remember_me" />
                                <label class="form-check-label" for="form2Example3">
                                    Remember me
                                </label>
                            </div>
                            <a href="#!" class="text-body">Forgot password?</a>
                        </div>

                        <div class="text-center text-lg-start mt-4 pt-2">
                            <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg" id="btnLogin"
                                style="padding-left: 2.5rem; padding-right: 2.5rem;">
                                <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                                Login
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <script src="<?php echo BASE_URL; ?>assets/mazer/compiled/js/app.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/static/js/initTheme.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/static/js/components/dark.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/jquery/jquery.min.js"></script>
</body>
</html>