<main>
    <section class="hero-section" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <p class="hero-kicker">Your daily movement companion</p>
                    <h1 class="display-3 fw-bold mb-4">Build a stronger routine, one workout at a time.</h1>
                    <p class="hero-copy mb-4">Track your exercise, understand your progress, and stay motivated with a focused fitness space built for everyday movement.</p>
                    <a class="btn btn-light btn-lg hero-cta" href="#features">Explore Features <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="hero-card" aria-label="Exercise progress preview">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-uppercase small fw-semibold opacity-75">Weekly movement</span>
                            <span class="hero-card-icon"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
                        </div>
                        <div class="hero-stat">4 <span>sessions completed</span></div>
                        <div class="progress hero-progress mb-4" role="progressbar" aria-label="Weekly movement progress" aria-valuenow="68" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 68%"></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-6"><div class="mini-stat"><strong>320</strong><span>Calories</span></div></div>
                            <div class="col-6"><div class="mini-stat"><strong>12.4</strong><span>Km covered</span></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-section py-5" id="features">
        <div class="container py-4">
            <div class="section-heading text-center mx-auto mb-5">
                <p class="section-kicker">Everything in one place</p>
                <h2 class="fw-bold">Make every movement count</h2>
                <p class="text-secondary mb-0">A clear, focused way to keep your exercise routine moving forward.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-activity" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">Exercise Tracker</h3>
                        <p class="text-secondary mb-0">Keep activities, duration, distance, and notes organized in one clear routine.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">Progress Dashboard</h3>
                        <p class="text-secondary mb-0">Understand your routine with simple summaries that make progress easy to follow.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-share" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">Activity Sharing</h3>
                        <p class="text-secondary mb-0">Keep your fitness circle connected by making your activity progress easy to share.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-person-circle" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">User Profile</h3>
                        <p class="text-secondary mb-0">Keep your personal fitness details ready to support a more consistent routine.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content login-modal-content">
            <div class="modal-header border-0 px-4 px-sm-5 pt-4 pt-sm-5">
                <div>
                    <span class="login-modal-icon"><i class="bi bi-person-lock" aria-hidden="true"></i></span>
                    <h2 class="modal-title h3 fw-bold mt-3 mb-1" id="loginModalLabel">Welcome back</h2>
                    <p class="text-secondary mb-0">Sign in to keep your routine moving.</p>
                </div>
                <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Close login modal"></button>
            </div>
            <div class="modal-body px-4 px-sm-5 pb-4 pb-sm-5">
                <form id="loginForm" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="loginEmail">Email address</label>
                        <div class="input-group login-input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                            <input class="form-control" type="email" id="loginEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="loginPassword">Password</label>
                        <div class="input-group login-input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                            <input class="form-control" type="password" id="loginPassword" name="password" placeholder="Enter your password" autocomplete="current-password" required minlength="8">
                            <div class="invalid-feedback">Please enter your password.</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <a class="login-placeholder-link" href="#forgot-password" data-placeholder-link>Forgot password?</a>
                    </div>

                    <button class="btn btn-primary btn-lg w-100 login-submit-button" type="button" id="loginUiButton" data-bs-dismiss="modal">Login <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
                </form>

                <p class="text-center text-secondary small mt-4 mb-0">New to FitTrack? <a class="login-placeholder-link fw-semibold" href="#registerModal" data-modal-switch-target="#registerModal">Register now</a></p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content login-modal-content register-modal-content">
            <div class="modal-header border-0 px-4 px-sm-5 pt-4 pt-sm-5">
                <div>
                    <span class="login-modal-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
                    <h2 class="modal-title h3 fw-bold mt-3 mb-1" id="registerModalLabel">Create your FitTrack account</h2>
                    <p class="text-secondary mb-0">Set up your profile and make every movement count.</p>
                </div>
                <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Close register modal"></button>
            </div>
            <div class="modal-body px-4 px-sm-5 pb-4 pb-sm-5">
                <form id="registerForm" novalidate>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="registerFullName">Full name</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
                                <input class="form-control" type="text" id="registerFullName" name="fullName" placeholder="Your full name" autocomplete="name" required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="registerEmail">Email address</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                                <input class="form-control" type="email" id="registerEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerPassword">Password</label>
                            <div class="input-group login-input-group password-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                                <input class="form-control" type="password" id="registerPassword" name="password" placeholder="Create a password" autocomplete="new-password" required minlength="8">
                                <button class="btn password-toggle" type="button" data-password-toggle="registerPassword" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                <div class="invalid-feedback">Use at least 8 characters.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerPasswordConfirmation">Confirm password</label>
                            <div class="input-group login-input-group password-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
                                <input class="form-control" type="password" id="registerPasswordConfirmation" name="passwordConfirmation" placeholder="Repeat your password" autocomplete="new-password" required minlength="8">
                                <button class="btn password-toggle" type="button" data-password-toggle="registerPasswordConfirmation" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                <div class="invalid-feedback">Passwords must match.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerHeight">Height (cm)</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-rulers"></i></span>
                                <input class="form-control" type="number" id="registerHeight" name="height" placeholder="e.g. 175" min="1" step="0.1" required>
                                <div class="invalid-feedback">Please enter your height.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerWeight">Weight (kg)</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-speedometer2"></i></span>
                                <input class="form-control" type="number" id="registerWeight" name="weight" placeholder="e.g. 70" min="1" step="0.1" required>
                                <div class="invalid-feedback">Please enter your weight.</div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-lg w-100 login-submit-button mt-4" type="button" id="registerUiButton" data-bs-dismiss="modal">Register <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
                </form>

                <p class="text-center text-secondary small mt-4 mb-0">Already have an account? <a class="login-placeholder-link fw-semibold" href="#loginModal" data-modal-switch-target="#loginModal">Login</a></p>
            </div>
        </div>
    </div>
</div>
