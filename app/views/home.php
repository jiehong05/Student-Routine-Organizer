<?php
$openModal = $openModal ?? null;
$flashMessage = $flash['message'] ?? '';
$flashType = $flash['type'] ?? 'danger';
$loginEmail = $oldInput['email'] ?? $rememberedEmail ?? '';
$rememberEmailChecked = ($rememberedEmail ?? '') !== '';
$registerFirstName = $oldInput['first_name'] ?? '';
$registerLastName = $oldInput['last_name'] ?? '';
$registerEmail = $oldInput['email'] ?? '';
$registerPhoneNumber = $oldInput['phone_number'] ?? '';
$registerGender = $oldInput['gender'] ?? '';
$registerDateOfBirth = $oldInput['date_of_birth'] ?? '';
$registerHeight = $oldInput['height'] ?? '';
$registerWeight = $oldInput['weight'] ?? '';
$registerTargetWeight = $oldInput['target_weight'] ?? '';

?>
<main>
    <?php if ($flashMessage !== '' && !in_array($openModal, ['loginModal', 'registerModal', 'forgotPasswordModal'], true)): ?>
        <div class="container pt-4">
            <div class="alert alert-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?> mb-0" role="alert">
                <?= nl2br(htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8')) ?>
            </div>
        </div>
    <?php endif; ?>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <p class="hero-kicker">Your complete student routine companion</p>
                    <h1 class="display-3 fw-bold mb-4">Organize your student life, one routine at a time.</h1>
                    <p class="hero-copy mb-4">Track exercise, write diary reflections, manage money, and build better habits in one organized space.</p>
                    <a class="btn btn-light btn-lg hero-cta" href="#features">Explore Modules <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a>
                </div>
                <div class="col-lg-5">
                <div class="hero-card" aria-label="Student Routine Organizer system preview">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-uppercase small fw-semibold opacity-75">
                            System preview
                        </span>

                        <span class="hero-card-icon">
                            <i class="bi bi-grid" aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="hero-stat mb-4">
                        4
                        <span>available modules</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="mini-stat">
                                <strong><i class="bi bi-person-check" aria-hidden="true"></i></strong>
                                <span>One shared account</span>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mini-stat">
                                <strong><i class="bi bi-shield-lock" aria-hidden="true"></i></strong>
                                <span>Private records</span>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
        
    </section>

    <section class="py-5 bg-white" id="about" aria-labelledby="aboutTitle">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <p class="section-kicker mb-2">About the system</p>
                    <h2 class="display-6 fw-bold mb-3" id="aboutTitle">One account for your complete student routine</h2>
                    <p class="text-secondary">Student Routine Organizer helps students manage important daily activities in one place.</p>
                    <p class="text-secondary mb-0">Students can privately record exercises, diary reflections, financial transactions and habits using one shared account.</p>
                </div>
                <div class="col-lg-5">
                    <div class="feature-card">
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex gap-3 mb-3"><i class="bi bi-person-check text-primary" aria-hidden="true"></i><span>One shared student account</span></li>
                            <li class="d-flex gap-3 mb-3"><i class="bi bi-shield-check text-primary" aria-hidden="true"></i><span>Private, user-owned records</span></li>
                            <li class="d-flex gap-3"><i class="bi bi-grid text-primary" aria-hidden="true"></i><span>Four connected routine modules</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-section py-5" id="features">
        <div class="container py-4">
            <div class="section-heading text-center mx-auto mb-5">
                <p class="section-kicker">Everything in one place</p>
                <h2 class="fw-bold">Build a balanced student routine</h2>
                <p class="text-secondary mb-0">Manage four important parts of daily student life from one clear dashboard.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-activity" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">Exercise Tracker</h3>
                        <p class="text-secondary mb-0">Record activities, time, distance and calories to understand your physical routine.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-journal-text" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">Diary Journal</h3>
                        <p class="text-secondary mb-0">Write private reflections with a title, date and mood to capture everyday experiences.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-wallet2" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">Money Manager</h3>
                        <p class="text-secondary mb-0">Record income and expenses, organize categories and understand daily spending.</p>
                    </article>
                </div>
                <div class="col-md-6 col-xl-3">
                    <article class="feature-card h-100">
                        <div class="feature-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold">Habit Tracker</h3>
                        <p class="text-secondary mb-0">Create positive habits, record daily progress and stay consistent over time.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>

<?php if ($showCookieBanner ?? false): ?>
    <aside class="cookie-consent-banner" role="dialog" aria-labelledby="cookieConsentTitle" aria-describedby="cookieConsentText">
        <div>
            <h2 class="h5 fw-bold mb-1" id="cookieConsentTitle">Cookie preferences</h2>
            <p class="text-secondary mb-0" id="cookieConsentText">We use cookies to keep you signed in and optionally remember your email and Diary sort preference.</p>
        </div>
        <form class="d-flex flex-wrap gap-2" action="index.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="cookie_consent">
            <button class="btn btn-primary" type="submit" name="consent" value="accepted">Accept Cookies</button>
            <button class="btn btn-outline-secondary" type="submit" name="consent" value="rejected">Reject Cookies</button>
        </form>
    </aside>
<?php endif; ?>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content login-modal-content">
            <div class="modal-header border-0 px-4 px-sm-5 pt-4 pt-sm-5">
                <div>
                    <span class="login-modal-icon"><i class="bi bi-person-lock" aria-hidden="true"></i></span>
                    <h2 class="modal-title h3 fw-bold mt-3 mb-1" id="loginModalLabel">Welcome back</h2>
                    <p class="text-secondary mb-0">Sign in to continue organizing your daily routine.</p>
                </div>
                <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Close login modal"></button>
            </div>
            <div class="modal-body px-4 px-sm-5 pb-4 pb-sm-5">
                <?php if ($openModal === 'loginModal' && $flashMessage !== ''): ?>
                    <div class="alert alert-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?>" role="alert">
                        <?= nl2br(htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8')) ?>
                    </div>
                <?php endif; ?>

                <form id="loginForm" action="index.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label" for="loginEmail">Email address</label>
                        <div class="input-group login-input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                            <input class="form-control <?= isset($validationErrors['email']) && $openModal === 'loginModal' ? 'is-invalid' : '' ?>" type="email" id="loginEmail" name="email" value="<?= htmlspecialchars($loginEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="you@example.com" autocomplete="email" required>
                            <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['email'] ?? 'Please enter your email address.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="loginPassword">Password</label>
                        <div class="input-group login-input-group password-input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                            <input class="form-control <?= isset($validationErrors['password']) && $openModal === 'loginModal' ? 'is-invalid' : '' ?>" type="password" id="loginPassword" name="password" placeholder="Enter your password" autocomplete="current-password" required minlength="8">
                            <button class="btn password-toggle" type="button" data-password-toggle="loginPassword" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                            <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['password'] ?? 'Please enter your password.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="rememberMe" <?= $rememberEmailChecked ? 'checked' : '' ?>>
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <a class="login-placeholder-link small" href="#forgotPasswordModal" data-modal-switch-target="#forgotPasswordModal">Forgot Password?</a>
                    </div>

                    <button class="btn btn-primary btn-lg w-100 login-submit-button" type="submit" id="loginUiButton">Login <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
                </form>

                <p class="text-center text-secondary small mt-4 mb-0">New to Student Routine Organizer? <a class="login-placeholder-link fw-semibold" href="#registerModal" data-modal-switch-target="#registerModal">Register now</a></p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content login-modal-content">
            <div class="modal-header border-0 px-4 px-sm-5 pt-4 pt-sm-5">
                <div>
                    <span class="login-modal-icon"><i class="bi bi-key" aria-hidden="true"></i></span>
                    <h2 class="modal-title h3 fw-bold mt-3 mb-1" id="forgotPasswordModalLabel">Forgot Password</h2>
                    <p class="text-secondary mb-0">Reset your password and return to your routine organizer.</p>
                </div>
                <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Close forgot password modal"></button>
            </div>
            <div class="modal-body px-4 px-sm-5 pb-4 pb-sm-5">
                <?php if ($openModal === 'forgotPasswordModal' && $flashMessage !== ''): ?>
                    <div class="alert alert-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?>" role="alert">
                        <?= nl2br(htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8')) ?>
                    </div>
                <?php endif; ?>

                <form id="forgotPasswordForm" action="index.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="forgot_password">
                    <div class="mb-3">
                        <label class="form-label" for="forgotPasswordEmail">Email address</label>
                        <div class="input-group login-input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                            <input class="form-control <?= isset($validationErrors['email']) && $openModal === 'forgotPasswordModal' ? 'is-invalid' : '' ?>" type="email" id="forgotPasswordEmail" name="email" value="<?= htmlspecialchars($loginEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="you@example.com" autocomplete="email" required>
                            <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['email'] ?? 'Email is required.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="forgotPasswordNew">New password</label>
                        <div class="input-group login-input-group password-input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                            <input class="form-control <?= isset($validationErrors['new_password']) && $openModal === 'forgotPasswordModal' ? 'is-invalid' : '' ?>" type="password" id="forgotPasswordNew" name="new_password" placeholder="Create a new password" autocomplete="new-password" required minlength="8">
                            <button class="btn password-toggle" type="button" data-password-toggle="forgotPasswordNew" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                            <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['new_password'] ?? 'New password is required.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="forgotPasswordConfirmation">Confirm password</label>
                        <div class="input-group login-input-group password-input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
                            <input class="form-control <?= isset($validationErrors['password_confirmation']) && $openModal === 'forgotPasswordModal' ? 'is-invalid' : '' ?>" type="password" id="forgotPasswordConfirmation" name="password_confirmation" placeholder="Repeat your new password" autocomplete="new-password" required minlength="8">
                            <button class="btn password-toggle" type="button" data-password-toggle="forgotPasswordConfirmation" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                            <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['password_confirmation'] ?? 'Confirm password is required.', ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-outline-secondary" type="button" data-modal-switch-target="#loginModal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Reset Password</button>
                    </div>
                </form>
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
                    <h2 class="modal-title h3 fw-bold mt-3 mb-1" id="registerModalLabel">Create your organizer account</h2>
                    <p class="text-secondary mb-0">Set up your student profile and manage every routine in one place.</p>
                </div>
                <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Close register modal"></button>
            </div>
            <div class="modal-body px-4 px-sm-5 pb-4 pb-sm-5">
                <?php if ($openModal === 'registerModal' && $flashMessage !== ''): ?>
                    <div class="alert alert-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?>" role="alert">
                        <?= nl2br(htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8')) ?>
                    </div>
                <?php endif; ?>

                <form id="registerForm" action="index.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="register">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="registerFirstName">First name</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
                                <input class="form-control <?= isset($validationErrors['first_name']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="text" id="registerFirstName" name="first_name" value="<?= htmlspecialchars($registerFirstName, ENT_QUOTES, 'UTF-8') ?>" placeholder="Your first name" autocomplete="given-name" required>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['first_name'] ?? 'Please enter your first name.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerLastName">Last name</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
                                <input class="form-control <?= isset($validationErrors['last_name']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="text" id="registerLastName" name="last_name" value="<?= htmlspecialchars($registerLastName, ENT_QUOTES, 'UTF-8') ?>" placeholder="Your last name" autocomplete="family-name" required>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['last_name'] ?? 'Please enter your last name.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="registerEmail">Email address</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                                <input class="form-control <?= isset($validationErrors['email']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="email" id="registerEmail" name="email" value="<?= htmlspecialchars($registerEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="you@example.com" autocomplete="email" required>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['email'] ?? 'Please enter your email address.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="registerPhoneNumber">Phone number</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                <input class="form-control <?= isset($validationErrors['phone_number']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="tel" id="registerPhoneNumber" name="phone_number" value="<?= htmlspecialchars($registerPhoneNumber, ENT_QUOTES, 'UTF-8') ?>" placeholder="8 to 15 digits" inputmode="numeric" autocomplete="tel" required>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['phone_number'] ?? 'Phone number must contain 8 to 15 digits.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerPassword">Password</label>
                            <div class="input-group login-input-group password-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                                <input class="form-control <?= isset($validationErrors['password']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="password" id="registerPassword" name="password" placeholder="Create a password" autocomplete="new-password" required minlength="8">
                                <button class="btn password-toggle" type="button" data-password-toggle="registerPassword" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['password'] ?? 'Password must be at least 8 characters.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerPasswordConfirmation">Confirm password</label>
                            <div class="input-group login-input-group password-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
                                <input class="form-control <?= isset($validationErrors['password_confirmation']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="password" id="registerPasswordConfirmation" name="password_confirmation" placeholder="Repeat your password" autocomplete="new-password" required minlength="8">
                                <button class="btn password-toggle" type="button" data-password-toggle="registerPasswordConfirmation" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['password_confirmation'] ?? 'Passwords must match.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerGender">Gender</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-gender-ambiguous"></i></span>
                                <select class="form-select <?= isset($validationErrors['gender']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" id="registerGender" name="gender" required>
                                    <option value="" <?= $registerGender === '' ? 'selected' : '' ?>>Select your gender</option>
                                    <option value="Female" <?= $registerGender === 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Male" <?= $registerGender === 'Male' ? 'selected' : '' ?>>Male</option>
                                </select>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['gender'] ?? 'Please select your gender.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registerDateOfBirth">Date of birth</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-calendar3"></i></span>
                                <input class="form-control <?= isset($validationErrors['date_of_birth']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="date" id="registerDateOfBirth" name="date_of_birth" value="<?= htmlspecialchars($registerDateOfBirth, ENT_QUOTES, 'UTF-8') ?>" required>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['date_of_birth'] ?? 'Please enter your date of birth.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="registerHeight">Height (cm)</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-rulers"></i></span>
                                <input class="form-control <?= isset($validationErrors['height']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="number" id="registerHeight" name="height" value="<?= htmlspecialchars($registerHeight, ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g. 175" min="1" step="0.1" required>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['height'] ?? 'Please enter a positive height.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="registerWeight">Weight (kg)</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-speedometer2"></i></span>
                                <input class="form-control <?= isset($validationErrors['weight']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="number" id="registerWeight" name="weight" value="<?= htmlspecialchars($registerWeight, ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g. 70" min="1" step="0.1" required>
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['weight'] ?? 'Please enter a positive weight.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="registerTargetWeight">Target weight (kg)</label>
                            <div class="input-group login-input-group">
                                <span class="input-group-text" aria-hidden="true"><i class="bi bi-bullseye"></i></span>
                                <input class="form-control <?= isset($validationErrors['target_weight']) && $openModal === 'registerModal' ? 'is-invalid' : '' ?>" type="number" id="registerTargetWeight" name="target_weight" value="<?= htmlspecialchars($registerTargetWeight, ENT_QUOTES, 'UTF-8') ?>" placeholder="Optional" min="1" step="0.1">
                                <div class="invalid-feedback"><?= htmlspecialchars($validationErrors['target_weight'] ?? 'Please enter a positive target weight.', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-lg w-100 login-submit-button mt-4" type="submit" id="registerUiButton">Register <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
                </form>

                <p class="text-center text-secondary small mt-4 mb-0">Already have an account? <a class="login-placeholder-link fw-semibold" href="#loginModal" data-modal-switch-target="#loginModal">Login</a></p>
            </div>
        </div>
    </div>
</div>
