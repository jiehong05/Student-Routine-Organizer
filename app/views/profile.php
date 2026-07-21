<main>
    <section class="profile-welcome-section py-5" aria-labelledby="profilePageTitle">
        <div class="container py-3 py-lg-4">
            <p class="section-kicker mb-2">Your personal space</p>
            <h1 class="display-5 fw-bold mb-3" id="profilePageTitle">User profile</h1>
            <p class="dashboard-welcome-copy mb-0">Keep your details and fitness preferences ready for the routine you are building.</p>
        </div>
    </section>

    <section class="profile-content-section py-5" aria-label="Profile information">
        <div class="container">
            <form id="profileForm" novalidate>
                <div class="row g-4">
                    <div class="col-lg-5">
                        <section class="dashboard-panel h-100" aria-labelledby="userInformationTitle">
                            <div class="profile-avatar-wrapper mb-4">
                                <div class="profile-avatar" aria-label="Profile avatar placeholder">U</div>
                                <span class="profile-avatar-badge"><i class="bi bi-camera" aria-hidden="true"></i></span>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                                <div>
                                    <p class="section-kicker mb-2">About you</p>
                                    <h2 class="h3 fw-bold mb-0" id="userInformationTitle">User information</h2>
                                </div>
                                <button class="btn btn-outline-primary btn-sm" type="button"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit profile</button>
                            </div>

                            <div class="profile-detail-list">
                                <div class="profile-detail-item">
                                    <i class="bi bi-person" aria-hidden="true"></i>
                                    <div><span class="profile-detail-label">Full name</span><strong>User Example</strong></div>
                                </div>
                                <div class="profile-detail-item">
                                    <i class="bi bi-envelope" aria-hidden="true"></i>
                                    <div><span class="profile-detail-label">Email address</span><strong>user@example.com</strong></div>
                                </div>
                                <div class="profile-detail-item">
                                    <i class="bi bi-telephone" aria-hidden="true"></i>
                                    <div><span class="profile-detail-label">Phone number</span><strong>+65 0000 0000 <span class="text-secondary fw-normal">(placeholder)</span></strong></div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-lg-7">
                        <section class="dashboard-panel h-100" aria-labelledby="physicalInformationTitle">
                            <p class="section-kicker mb-2">Your baseline</p>
                            <h2 class="h3 fw-bold mb-4" id="physicalInformationTitle">Physical information</h2>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label" for="profileHeight">Height (cm)</label>
                                    <div class="input-group profile-input-group">
                                        <span class="input-group-text"><i class="bi bi-rulers" aria-hidden="true"></i></span>
                                        <input class="form-control" type="number" id="profileHeight" value="175" min="1" step="0.1" aria-label="Height in centimeters">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="profileWeight">Weight (kg)</label>
                                    <div class="input-group profile-input-group">
                                        <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                                        <input class="form-control" type="number" id="profileWeight" value="70" min="1" step="0.1" aria-label="Weight in kilograms">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="profileAge">Age</label>
                                    <div class="input-group profile-input-group">
                                        <span class="input-group-text"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
                                        <input class="form-control" type="number" id="profileAge" value="28" min="1" aria-label="Age">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="profileGender">Gender</label>
                                    <div class="input-group profile-input-group">
                                        <span class="input-group-text"><i class="bi bi-gender-ambiguous" aria-hidden="true"></i></span>
                                        <select class="form-select" id="profileGender" aria-label="Gender">
                                            <option selected>Prefer not to say</option>
                                            <option>Female</option>
                                            <option>Male</option>
                                            <option>Non-binary</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-lg-7">
                        <section class="dashboard-panel h-100" aria-labelledby="fitnessInformationTitle">
                            <p class="section-kicker mb-2">Your direction</p>
                            <h2 class="h3 fw-bold mb-4" id="fitnessInformationTitle">Fitness information</h2>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label" for="profileBmi">BMI</label>
                                    <div class="input-group profile-input-group">
                                        <span class="input-group-text"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
                                        <input class="form-control" type="text" id="profileBmi" value="22.9 (placeholder)" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="profileTargetWeight">Target weight (kg)</label>
                                    <div class="input-group profile-input-group">
                                        <span class="input-group-text"><i class="bi bi-bullseye" aria-hidden="true"></i></span>
                                        <input class="form-control" type="number" id="profileTargetWeight" value="68" min="1" step="0.1">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="profileFitnessGoal">Fitness goal</label>
                                    <div class="input-group profile-input-group">
                                        <span class="input-group-text"><i class="bi bi-trophy" aria-hidden="true"></i></span>
                                        <select class="form-select" id="profileFitnessGoal">
                                            <option selected>Select a fitness goal (placeholder)</option>
                                            <option>Build consistency</option>
                                            <option>Improve endurance</option>
                                            <option>Build strength</option>
                                            <option>Manage weight</option>
                                        </select>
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
                                <div class="profile-account-item"><i class="bi bi-envelope" aria-hidden="true"></i><div><span class="profile-detail-label">Email</span><strong>user@example.com</strong></div></div>
                                <div class="profile-account-item"><i class="bi bi-lock" aria-hidden="true"></i><div><span class="profile-detail-label">Password</span><strong>••••••••••</strong></div><button class="btn btn-link profile-inline-button" type="button">Change password</button></div>
                                <div class="profile-account-item"><i class="bi bi-shield-check" aria-hidden="true"></i><div><span class="profile-detail-label">User role</span><strong>Member</strong></div></div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                    <button class="btn btn-outline-primary" type="button"><i class="bi bi-key me-2" aria-hidden="true"></i>Change password</button>
                    <button class="btn btn-primary" type="button"><i class="bi bi-check2 me-2" aria-hidden="true"></i>Save changes</button>
                </div>
            </form>
        </div>
    </section>
</main>
