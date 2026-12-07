<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · BantayLokal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/bantaylokal.css') }}" rel="stylesheet">
</head>

<body class="login-body" style="--login-bg: url('{{ asset('images/surigao.jpg') }}')">

    <div class="login-topband" aria-hidden="true"></div>
    <img class="login-logo login-logo-left" src="{{ asset('images/cdrrmo-logo.png') }}" alt="City Disaster Risk Reduction and Management Office logo" onerror="this.remove()">
    <img class="login-logo login-logo-right" src="{{ asset('images/surigao-del-norte-seal.png') }}" alt="Official seal of the Province of Surigao del Norte" onerror="this.remove()">

    <main class="container-xxl login-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="login-title">BANTAYLOKAL</h1>
                <p class="login-subtitle">Surigao City Geospatial Disaster Risk and Community Management System</p>

                <div class="login-card">
                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf
                        <h2 class="login-card-title">Console Access Authorization</h2>

                        @error('email')
                        <div class="alert alert-danger py-2" role="alert">{{ $message }}</div>
                        @enderror

                        <div class="mb-3">
                            <label for="email" class="visually-hidden">Email</label>
                            <input id="email" name="email" type="email" class="form-control" placeholder="Email address"
                                value="{{ old('email') }}" autocomplete="email" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="visually-hidden">Password</label>
                            <input id="password" name="password" type="password" class="form-control" placeholder="Password"
                                autocomplete="current-password" required>
                        </div>

                        <button type="submit" class="login-btn">Initialize Operational Login</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <figure class="login-photo">
                    <img src="{{ asset('images/') }}" alt="Aerial view of Surigao City along the coast" onerror="this.remove()">
                    <figcaption>Barangay disaster risk reduction and management console</figcaption>
                </figure>
            </div>
        </div>
    </main>
</body>

</html>