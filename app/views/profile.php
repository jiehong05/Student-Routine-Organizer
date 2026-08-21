<?php
/** @var array<string, mixed> $profileUser */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $formData */
/** @var array{type: string, message: string}|null $flash */
/** @var bool $editModalOpen */
/** @var array<string, string> $changePasswordErrors */
/** @var bool $changePasswordModalOpen */
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);

$fullName = trim($profileUser['first_name'] . ' ' . $profileUser['last_name']);
$nameParts = preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
$initials = '';

foreach ($nameParts as $namePart) {
    $initials .= strtoupper(substr($namePart, 0, 1));
}

$initials = $initials !== '' ? $initials : 'U';
$dateOfBirth = (string) $profileUser['date_of_birth'];
$age = 'Not available';
$formattedDateOfBirth = 'Not available';

try {
    $birthDate = new DateTimeImmutable($dateOfBirth);
    $age = (string) $birthDate->diff(new DateTimeImmutable('today'))->y;
    $formattedDateOfBirth = $birthDate->format('d M Y');
} catch (Exception) {
    // Keep the profile readable if a legacy record has no valid birth date.
}

$height = $profileUser['height'];
$weight = $profileUser['weight'];
$bmi = 'Not available';

if (is_numeric($height) && is_numeric($weight) && (float) $height > 0 && (float) $weight > 0) {
    $heightInMetres = (float) $height / 100;
    $bmi = number_format((float) $weight / ($heightInMetres ** 2), 1);
}

$targetWeight = $profileUser['target_weight'] === null
    || $profileUser['target_weight'] === ''
    ? 'Not set'
    : (string) $profileUser['target_weight'];
$phoneNumber = $profileUser['phone_number'] === null
    || $profileUser['phone_number'] === ''
    ? 'Not provided'
    : (string) $profileUser['phone_number'];
$roleLabel = $profileUser['role'] === 'admin' ? 'Administrator' : 'Member';
$fieldClass = static fn (string $field): string => isset($errors[$field])
    ? 'form-control is-invalid'
    : 'form-control';
$selectClass = static fn (string $field): string => isset($errors[$field])
    ? 'form-select is-invalid'
    : 'form-select';
?>

<main>
    <section class="profile-welcome-section py-5" aria-labelledby="profilePageTitle">
        <div class="container py-3 py-lg-4">
            <p class="section-kicker mb-2">YOUR PERSONAL SPACE</p>
            <h1 class="display-5 fw-bold mb-3" id="profilePageTitle">My Profile</h1>
            <p class="dashboard-welcome-copy mb-0">Keep your details and fitness information up to date.</p>
        </div>
    </section>

    <section class="profile-content-section py-5" aria-label="Profile information">
        <div class="container">
            <?php if ($flash !== null): ?>
                <div class="alert alert-<?= $escape($flash['type']) ?>" role="alert">
                    <?= $escape($flash['message']) ?>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-5">
                    <section class="dashboard-panel h-100" aria-labelledby="userInformationTitle">
                        <div class="profile-avatar-wrapper mb-4">
                            <div class="profile-avatar" aria-label="Profile avatar initials"><?= $escape($initials) ?></div>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <div>
                                <p class="section-kicker mb-2">About you</p>
                                <h2 class="h3 fw-bold mb-0" id="userInformationTitle">Personal information</h2>
                            </div>
                            <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit Profile
                            </button>
                        </div>

                        <div class="profile-detail-list">
                            <div class="profile-detail-item"><i class="bi bi-person" aria-hidden="true"></i><div><span class="profile-detail-label">First name</span><strong><?= $escape($profileUser['first_name']) ?></strong></div></div>
                            <div class="profile-detail-item"><i class="bi bi-person" aria-hidden="true"></i><div><span class="profile-detail-label">Last name</span><strong><?= $escape($profileUser['last_name']) ?></strong></div></div>
                            <div class="profile-detail-item"><i class="bi bi-envelope" aria-hidden="true"></i><div><span class="profile-detail-label">Email</span><strong><?= $escape($profileUser['email']) ?></strong></div></div>
                            <div class="profile-detail-item"><i class="bi bi-telephone" aria-hidden="true"></i><div><span class="profile-detail-label">Phone number</span><strong><?= $escape($phoneNumber) ?></strong></div></div>
                            <div class="profile-detail-item"><i class="bi bi-gender-ambiguous" aria-hidden="true"></i><div><span class="profile-detail-label">Gender</span><strong><?= $escape($profileUser['gender']) ?></strong></div></div>
                            <div class="profile-detail-item"><i class="bi bi-calendar3" aria-hidden="true"></i><div><span class="profile-detail-label">Date of birth</span><strong><?= $escape($formattedDateOfBirth) ?></strong></div></div>
                            <div class="profile-detail-item"><i class="bi bi-hourglass-split" aria-hidden="true"></i><div><span class="profile-detail-label">Age</span><strong><?= $escape($age) ?></strong></div></div>
                        </div>
                    </section>
                </div>

                <div class="col-lg-7">
                    <section class="dashboard-panel h-100" aria-labelledby="physicalInformationTitle">
                        <p class="section-kicker mb-2">Your baseline</p>
                        <h2 class="h3 fw-bold mb-4" id="physicalInformationTitle">Fitness information</h2>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="profileHeight">Height (cm)</label>
                                <div class="input-group profile-input-group">
                                    <span class="input-group-text"><i class="bi bi-rulers" aria-hidden="true"></i></span>
                                    <input class="form-control" type="text" id="profileHeight" value="<?= $escape($height) ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="profileWeight">Weight (kg)</label>
                                <div class="input-group profile-input-group">
                                    <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                                    <input class="form-control" type="text" id="profileWeight" value="<?= $escape($weight) ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="profileTargetWeight">Target weight (kg)</label>
                                <div class="input-group profile-input-group">
                                    <span class="input-group-text"><i class="bi bi-bullseye" aria-hidden="true"></i></span>
                                    <input class="form-control" type="text" id="profileTargetWeight" value="<?= $escape($targetWeight) ?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="profileBmi">BMI</label>
                                <div class="input-group profile-input-group">
                                    <span class="input-group-text"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
                                    <input class="form-control" type="text" id="profileBmi" value="<?= $escape($bmi) ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-lg-5">
                    <section class="dashboard-panel h-100" aria-labelledby="accountInformationTitle">
                        <p class="section-kicker mb-2">Account details</p>
                        <h2 class="h3 fw-bold mb-4" id="accountInformationTitle">Account information</h2>
                        <div class="profile-account-list">
                            <div class="profile-account-item"><i class="bi bi-envelope" aria-hidden="true"></i><div><span class="profile-detail-label">Email</span><strong><?= $escape($profileUser['email']) ?></strong></div></div>
                            <div class="profile-account-item"><i class="bi bi-lock" aria-hidden="true"></i><div><span class="profile-detail-label">Password</span><strong>••••••••••</strong></div><button class="btn btn-link profile-inline-button" type="button" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Change password</button></div>
                            <div class="profile-account-item"><i class="bi bi-shield-check" aria-hidden="true"></i><div><span class="profile-detail-label">Role</span><strong><?= $escape($roleLabel) ?></strong></div></div>
                        </div>
                    </section>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#changePasswordModal"><i class="bi bi-key me-2" aria-hidden="true"></i>Change password</button>
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content login-modal-content">
            <div class="modal-header border-0 px-4 px-sm-5 pt-4 pt-sm-5">
                <div>
                    <span class="login-modal-icon"><i class="bi bi-person-gear" aria-hidden="true"></i></span>
                    <h2 class="modal-title h3 fw-bold mt-3 mb-1" id="editProfileModalLabel">Edit Profile</h2>
                    <p class="text-secondary mb-0">Keep your personal information up to date.</p>
                </div>
                <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Close edit profile modal"></button>
            </div>
            <div class="modal-body px-4 px-sm-5 pb-4 pb-sm-5">
                <?php if ($errors !== []): ?>
                    <div class="alert alert-danger" role="alert">Please correct the highlighted fields.</div>
                <?php endif; ?>

                <form action="profile.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="profileFirstName">First name</label>
                            <input class="<?= $fieldClass('first_name') ?>" id="profileFirstName" name="first_name" value="<?= $escape($formData['first_name']) ?>" maxlength="50" required>
                            <div class="invalid-feedback"><?= $escape($errors['first_name'] ?? 'First name is required.') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="profileLastName">Last name</label>
                            <input class="<?= $fieldClass('last_name') ?>" id="profileLastName" name="last_name" value="<?= $escape($formData['last_name']) ?>" maxlength="50" required>
                            <div class="invalid-feedback"><?= $escape($errors['last_name'] ?? 'Last name is required.') ?></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="profileEmail">Email <span class="text-secondary fw-normal">(read only)</span></label>
                            <input class="form-control" id="profileEmail" value="<?= $escape($formData['email']) ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="profilePhoneNumber">Phone number</label>
                            <input class="<?= $fieldClass('phone_number') ?>" id="profilePhoneNumber" name="phone_number" value="<?= $escape($formData['phone_number']) ?>" inputmode="numeric" required>
                            <div class="invalid-feedback"><?= $escape($errors['phone_number'] ?? 'Phone number must contain 8 to 15 digits.') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="profileGenderEdit">Gender</label>
                            <select class="<?= $selectClass('gender') ?>" id="profileGenderEdit" name="gender" required>
                                <option value="">Select gender</option>
                                <option value="Male" <?= $formData['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= $formData['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            </select>
                            <div class="invalid-feedback"><?= $escape($errors['gender'] ?? 'Please select a valid gender.') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="profileDateOfBirth">Date of birth</label>
                            <input class="<?= $fieldClass('date_of_birth') ?>" id="profileDateOfBirth" name="date_of_birth" type="date" value="<?= $escape($formData['date_of_birth']) ?>" required>
                            <div class="invalid-feedback"><?= $escape($errors['date_of_birth'] ?? 'Date of birth cannot be in the future.') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="profileHeightEdit">Height (cm)</label>
                            <input class="<?= $fieldClass('height') ?>" id="profileHeightEdit" name="height" type="number" min="80" max="250" step="0.1" value="<?= $escape($formData['height']) ?>" required>
                            <div class="invalid-feedback"><?= $escape($errors['height'] ?? 'Height must be between 80 and 250 cm.') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="profileWeightEdit">Weight (kg)</label>
                            <input class="<?= $fieldClass('weight') ?>" id="profileWeightEdit" name="weight" type="number" min="20" max="300" step="0.1" value="<?= $escape($formData['weight']) ?>" required>
                            <div class="invalid-feedback"><?= $escape($errors['weight'] ?? 'Weight must be between 20 and 300 kg.') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="profileTargetWeightEdit">Target weight (kg) <span class="text-secondary fw-normal">(optional)</span></label>
                            <input class="<?= $fieldClass('target_weight') ?>" id="profileTargetWeightEdit" name="target_weight" type="number" min="0.01" step="0.1" value="<?= $escape($formData['target_weight']) ?>">
                            <div class="invalid-feedback"><?= $escape($errors['target_weight'] ?? 'Target weight must be greater than 0.') ?></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content login-modal-content">
            <div class="modal-header border-0 px-4 px-sm-5 pt-4 pt-sm-5">
                <div>
                    <span class="login-modal-icon"><i class="bi bi-key" aria-hidden="true"></i></span>
                    <h2 class="modal-title h3 fw-bold mt-3 mb-1" id="changePasswordModalLabel">Change Password</h2>
                    <p class="text-secondary mb-0">Update your password securely.</p>
                </div>
                <button type="button" class="btn-close align-self-start" data-bs-dismiss="modal" aria-label="Close change password modal"></button>
            </div>
            <div class="modal-body px-4 px-sm-5 pb-4 pb-sm-5">
                <?php if ($changePasswordErrors !== []): ?>
                    <div class="alert alert-danger" role="alert">Please correct the highlighted fields.</div>
                <?php endif; ?>

                <form action="profile.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="change_password">
                    <?php
                    $passwordFields = [
                        'current_password' => ['Current password', 'changePasswordCurrent', 'Current password is required.'],
                        'new_password' => ['New password', 'changePasswordNew', 'New password is required.'],
                        'password_confirmation' => ['Confirm password', 'changePasswordConfirmation', 'Confirm password is required.'],
                    ];
                    foreach ($passwordFields as $field => [$label, $id, $defaultError]):
                        $hasError = isset($changePasswordErrors[$field]);
                    ?>
                        <div class="mb-3">
                            <label class="form-label" for="<?= $id ?>"><?= $label ?></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                                <input class="form-control<?= $hasError ? ' is-invalid' : '' ?>" id="<?= $id ?>" name="<?= $field ?>" type="password" autocomplete="new-password" required>
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle="<?= $id ?>" aria-label="Show password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                                <div class="invalid-feedback"><?= $escape($changePasswordErrors[$field] ?? $defaultError) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if ($editModalOpen): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editProfileModal = document.getElementById('editProfileModal');

            if (editProfileModal) {
                bootstrap.Modal.getOrCreateInstance(editProfileModal).show();
            }
        });
    </script>
<?php endif; ?>

<?php if ($changePasswordModalOpen): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const changePasswordModal = document.getElementById('changePasswordModal');

            if (changePasswordModal) {
                bootstrap.Modal.getOrCreateInstance(changePasswordModal).show();
            }
        });
    </script>
<?php endif; ?>
