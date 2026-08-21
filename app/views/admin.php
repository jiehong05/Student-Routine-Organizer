<?php
/** @var AdminController $adminController */
/** @var string $action */
/** @var array<string, mixed>|null $selectedUser */
/** @var array<string, mixed> $formData */
/** @var array<string, string> $errors */
/** @var array{type: string, message: string}|null $flash */
/** @var array<string, int> $statistics */
/** @var array<int, array<string, mixed>> $users */
$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$fullName = static fn (array $user): string => trim($user['first_name'] . ' ' . $user['last_name']);
?>

<main>
    <section class="admin-hero-section py-5" aria-labelledby="adminPageTitle">
        <div class="container py-3 py-lg-4">
            <p class="section-kicker mb-2">Internal management</p>
            <h1 class="display-5 fw-bold mb-3" id="adminPageTitle">Admin Panel</h1>
            <p class="admin-intro mb-0">Manage registered users and review essential platform activity.</p>
        </div>
    </section>

    <section class="admin-content-section py-5" aria-label="Admin management">
        <div class="container">
            <?php if ($flash !== null): ?>
                <div class="alert alert-<?= $escape($flash['type']) ?>" role="alert">
                    <?= nl2br($escape($flash['message'])) ?>
                </div>
            <?php endif; ?>

            <?php if ($action === 'view' && $selectedUser !== null): ?>
                <div class="admin-panel-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <p class="section-kicker mb-2">Read-only profile</p>
                            <h2 class="h3 fw-bold mb-0">View User</h2>
                        </div>
                        <a class="btn btn-outline-primary" href="admin">Back to users</a>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6"><span class="admin-field-label">Full Name</span><strong><?= $escape($fullName($selectedUser)) ?></strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Email</span><strong><?= $escape($selectedUser['email']) ?></strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Phone Number</span><strong><?= $selectedUser['phone_number'] === null || $selectedUser['phone_number'] === '' ? 'Not provided' : $escape($selectedUser['phone_number']) ?></strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Gender</span><strong><?= $escape($selectedUser['gender']) ?></strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Age</span><strong><?= $adminController->age($selectedUser['date_of_birth']) ?> years</strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Height</span><strong><?= $escape($selectedUser['height']) ?> cm</strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Weight</span><strong><?= $escape($selectedUser['weight']) ?> kg</strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Target Weight</span><strong><?= $selectedUser['target_weight'] === null ? '—' : $escape($selectedUser['target_weight']) . ' kg' ?></strong></div>
                        <div class="col-md-6"><span class="admin-field-label">Total Exercise Records</span><strong><?= $adminController->exerciseCount((int) $selectedUser['id']) ?></strong></div>
                    </div>
                </div>
            <?php elseif ($action === 'edit' && $selectedUser !== null): ?>
                <div class="admin-panel-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <p class="section-kicker mb-2">Account details</p>
                            <h2 class="h3 fw-bold mb-0">Edit User</h2>
                        </div>
                        <a class="btn btn-outline-primary" href="admin">Back to users</a>
                    </div>
                    <?php if (isset($errors['general'])): ?>
                        <div class="alert alert-danger" role="alert"><?= $escape($errors['general']) ?></div>
                    <?php endif; ?>
        <form action="admin?action=edit&amp;id=<?= (int) $selectedUser['id'] ?>" method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="update_user">
                        <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="adminFirstName">First Name</label><input class="form-control <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>" id="adminFirstName" name="first_name" value="<?= $escape($formData['first_name']) ?>" required><div class="invalid-feedback"><?= $escape($errors['first_name'] ?? 'Please enter the first name.') ?></div></div>
                            <div class="col-md-6"><label class="form-label" for="adminLastName">Last Name</label><input class="form-control <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>" id="adminLastName" name="last_name" value="<?= $escape($formData['last_name']) ?>" required><div class="invalid-feedback"><?= $escape($errors['last_name'] ?? 'Please enter the last name.') ?></div></div>
                        </div>
                        <div class="row g-3 mt-0">
                            <div class="col-md-6"><label class="form-label" for="adminEmail">Email</label><input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="adminEmail" name="email" type="email" value="<?= $escape($formData['email']) ?>" required><div class="invalid-feedback"><?= $escape($errors['email'] ?? 'Please enter a valid email address.') ?></div></div>
                            <div class="col-md-6"><label class="form-label" for="adminPhoneNumber">Phone Number</label><input class="form-control <?= isset($errors['phone_number']) ? 'is-invalid' : '' ?>" id="adminPhoneNumber" name="phone_number" type="tel" value="<?= $escape($formData['phone_number']) ?>" inputmode="numeric" required><div class="invalid-feedback"><?= $escape($errors['phone_number'] ?? 'Phone number must contain 8 to 15 digits.') ?></div></div>
                            <div class="col-md-6"><label class="form-label" for="adminGender">Gender</label><select class="form-select <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" id="adminGender" name="gender" required><option value="">Select gender</option><option value="Male" <?= $formData['gender'] === 'Male' ? 'selected' : '' ?>>Male</option><option value="Female" <?= $formData['gender'] === 'Female' ? 'selected' : '' ?>>Female</option></select><div class="invalid-feedback"><?= $escape($errors['gender'] ?? 'Please select a valid gender.') ?></div></div>
                        </div>
                        <div class="row g-3 mt-0">
                            <div class="col-md-6"><label class="form-label" for="adminDateOfBirth">Date of Birth <span class="text-secondary fw-normal">(age is calculated)</span></label><input class="form-control <?= isset($errors['date_of_birth']) ? 'is-invalid' : '' ?>" id="adminDateOfBirth" name="date_of_birth" type="date" value="<?= $escape($formData['date_of_birth']) ?>" required><div class="invalid-feedback"><?= $escape($errors['date_of_birth'] ?? 'Please enter a valid date of birth.') ?></div></div>
                            <div class="col-md-6"><label class="form-label" for="adminHeight">Height (cm)</label><input class="form-control <?= isset($errors['height']) ? 'is-invalid' : '' ?>" id="adminHeight" name="height" type="number" min="0.01" step="0.01" value="<?= $escape($formData['height']) ?>" required><div class="invalid-feedback"><?= $escape($errors['height'] ?? 'Height must be a positive number.') ?></div></div>
                        </div>
                        <div class="row g-3 mt-0">
                            <div class="col-md-6"><label class="form-label" for="adminWeight">Weight (kg)</label><input class="form-control <?= isset($errors['weight']) ? 'is-invalid' : '' ?>" id="adminWeight" name="weight" type="number" min="0.01" step="0.01" value="<?= $escape($formData['weight']) ?>" required><div class="invalid-feedback"><?= $escape($errors['weight'] ?? 'Weight must be a positive number.') ?></div></div>
                            <div class="col-md-6"><label class="form-label" for="adminTargetWeight">Target Weight (kg)</label><input class="form-control <?= isset($errors['target_weight']) ? 'is-invalid' : '' ?>" id="adminTargetWeight" name="target_weight" type="number" min="0.01" step="0.01" value="<?= $escape($formData['target_weight']) ?>"><div class="invalid-feedback"><?= $escape($errors['target_weight'] ?? 'Target weight must be a positive number.') ?></div></div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-outline-secondary" href="admin">Cancel</a><button class="btn btn-primary" type="submit">Save Changes</button></div>
                    </form>
                </div>
            <?php else: ?>
                <div class="row g-4 mb-5">
                    <div class="col-md-4"><article class="admin-stat-card h-100"><i class="bi bi-people admin-stat-icon" aria-hidden="true"></i><span class="admin-stat-label">Total Users</span><strong><?= (int) $statistics['users'] ?></strong></article></div>
                    <div class="col-md-4"><article class="admin-stat-card h-100"><i class="bi bi-activity admin-stat-icon" aria-hidden="true"></i><span class="admin-stat-label">Total Exercises</span><strong><?= (int) $statistics['exercises'] ?></strong></article></div>
                    <div class="col-md-4"><article class="admin-stat-card h-100"><i class="bi bi-share admin-stat-icon" aria-hidden="true"></i><span class="admin-stat-label">Shared Exercises</span><strong><?= (int) $statistics['shared_exercises'] ?></strong></article></div>
                </div>
                <div class="admin-panel-card">
                    <div class="mb-4"><p class="section-kicker mb-2">Registered accounts</p><h2 class="h3 fw-bold mb-0">Manage Users</h2></div>
                    <div class="table-responsive">
                        <table class="table admin-users-table align-middle mb-0"><caption class="visually-hidden">Registered users</caption><thead><tr><th scope="col">Full Name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Action</th></tr></thead><tbody>
                            <?php foreach ($users as $user): ?>
                                <tr><th scope="row"><?= $escape($fullName($user)) ?></th><td><?= $escape($user['email']) ?></td><td><span class="badge text-bg-<?= $user['role'] === 'admin' ? 'primary' : 'light' ?>"><?= $escape($user['role']) ?></span></td><td><div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-primary" href="admin?action=view&amp;id=<?= (int) $user['id'] ?>">View</a><a class="btn btn-sm btn-warning" href="admin?action=edit&amp;id=<?= (int) $user['id'] ?>">Edit</a><button class="btn btn-sm btn-danger" type="button" data-bs-toggle="modal" data-bs-target="#deleteUserModal" data-user-id="<?= (int) $user['id'] ?>" data-user-name="<?= $escape($fullName($user)) ?>">Delete</button></div></td></tr>
                            <?php endforeach; ?>
                        </tbody></table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php if ($action === '' || !in_array($action, ['view', 'edit'], true)): ?>
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content auth-modal-content"><div class="modal-header border-0"><h2 class="modal-title h4 fw-bold" id="deleteUserModalLabel">Delete User</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close delete user modal"></button></div><div class="modal-body pt-0"><p>Delete <strong id="deleteUserName">this user</strong>?</p><p class="text-secondary">This action cannot be undone.</p><form action="admin" method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="action" value="delete_user"><input type="hidden" id="deleteUserId" name="user_id" value=""><div class="d-flex justify-content-end gap-2 mt-4"><button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger" type="submit">Delete</button></div></form></div></div></div></div>
<?php endif; ?>
