<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FitTrack helps you build a consistent exercise routine.">
    <title>FitTrack | Exercise Tracker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
    <header class="site-header" id="home">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top" aria-label="Main navigation">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                    <span class="brand-mark"><i class="bi bi-activity" aria-hidden="true"></i></span>
                    <span>FitTrack</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavigation">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0" data-nav-links>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="#home" data-section="home">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about" data-section="about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="#features" data-section="features">Features</a></li>
                    </ul>

                    <div class="d-flex flex-column flex-lg-row gap-2">
                        <button class="btn btn-link nav-action" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                        <button class="btn btn-primary px-4" type="button" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
                    </div>
                </div>
            </div>
        </nav>
    </header>
