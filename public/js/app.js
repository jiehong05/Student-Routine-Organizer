document.addEventListener('DOMContentLoaded', () => {
    let weeklyChartInstance = null;

    const getStoredTheme = () => {
        try {
            const savedTheme = localStorage.getItem('fittrack-theme');

            return savedTheme === 'dark' ? 'dark' : 'light';
        } catch (error) {
            return 'light';
        }
    };

    const updateThemeToggleState = (theme) => {
        document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
            const isDark = theme === 'dark';
            toggle.setAttribute('aria-checked', isDark ? 'true' : 'false');
            toggle.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
        });
    };

    const updateChartTheme = (theme) => {
        if (!weeklyChartInstance) {
            return;
        }

        const isDark = theme === 'dark';
        const axisColor = '#CBD5E1';
        const gridColor = 'rgba(255, 255, 255, 0.12)';
        const scales = weeklyChartInstance.options.scales;
        scales.x = scales.x || {};
        scales.y = scales.y || {};
        scales.x.grid = scales.x.grid || {};
        scales.x.ticks = scales.x.ticks || {};
        scales.y.grid = scales.y.grid || {};
        scales.y.ticks = scales.y.ticks || {};
        scales.y.title = scales.y.title || {};

        if (isDark) {
            scales.x.grid.color = gridColor;
            scales.x.ticks.color = axisColor;
            scales.y.grid.color = gridColor;
            scales.y.ticks.color = axisColor;
            scales.y.title.color = axisColor;
            weeklyChartInstance.options.plugins.tooltip.backgroundColor = '#1E293B';
            weeklyChartInstance.options.plugins.tooltip.titleColor = '#FFFFFF';
            weeklyChartInstance.options.plugins.tooltip.bodyColor = axisColor;
            weeklyChartInstance.options.plugins.tooltip.borderColor = '#334155';
        } else {
            delete scales.x.grid.color;
            delete scales.x.ticks.color;
            delete scales.y.grid.color;
            delete scales.y.ticks.color;
            delete scales.y.title.color;
            delete weeklyChartInstance.options.plugins.tooltip.backgroundColor;
            delete weeklyChartInstance.options.plugins.tooltip.titleColor;
            delete weeklyChartInstance.options.plugins.tooltip.bodyColor;
            delete weeklyChartInstance.options.plugins.tooltip.borderColor;
        }

        weeklyChartInstance.update();
    };

    const setTheme = (theme, persist = true) => {
        const nextTheme = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.dataset.theme = nextTheme;

        if (persist) {
            try {
                localStorage.setItem('fittrack-theme', nextTheme);
            } catch (error) {
                // Theme remains active for this page when storage is unavailable.
            }
        }

        updateThemeToggleState(nextTheme);
        updateChartTheme(nextTheme);
    };

    setTheme(getStoredTheme(), false);

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.dataset.theme || 'light';
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    });

    window.addEventListener('storage', (event) => {
        if (event.key === 'fittrack-theme') {
            setTheme(event.newValue === 'dark' ? 'dark' : 'light', false);
        }
    });

    const navigation = document.querySelector('#mainNavigation');
    const navigationLinks = [...document.querySelectorAll('[data-section]')];
    const sections = navigationLinks
        .map((link) => document.getElementById(link.dataset.section))
        .filter(Boolean);

    const setActiveLink = (sectionId) => {
        navigationLinks.forEach((link) => {
            const isActive = link.dataset.section === sectionId;
            link.classList.toggle('active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    navigationLinks.forEach((link) => {
        link.addEventListener('click', () => {
            const targetId = link.dataset.section;
            setActiveLink(targetId);

            if (navigation?.classList.contains('show') && window.bootstrap) {
                window.bootstrap.Collapse.getOrCreateInstance(navigation).hide();
            }
        });
    });

    document.querySelectorAll('[data-dashboard-link]').forEach((link) => {
        link.addEventListener('click', () => {
            if (navigation?.classList.contains('show') && window.bootstrap) {
                window.bootstrap.Collapse.getOrCreateInstance(navigation).hide();
            }
        });
    });

    if ('IntersectionObserver' in window && sections.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            const visibleSection = entries
                .filter((entry) => entry.isIntersecting)
                .sort((first, second) => second.intersectionRatio - first.intersectionRatio)[0];

            if (visibleSection) {
                setActiveLink(visibleSection.target.id);
            }
        }, { rootMargin: '-25% 0px -55% 0px', threshold: [0.1, 0.25, 0.5] });

        sections.forEach((section) => observer.observe(section));
    }

    const loginForm = document.querySelector('#loginForm');
    const loginUiButton = document.querySelector('#loginUiButton');
    const loginFields = loginForm ? [...loginForm.querySelectorAll('input[type="email"], input[type="password"]')] : [];
    const registerForm = document.querySelector('#registerForm');
    const registerUiButton = document.querySelector('#registerUiButton');
    const registerFields = registerForm ? [...registerForm.querySelectorAll('input[required], select[required]')] : [];

    const updatePasswordConfirmationValidity = () => {
        const password = document.querySelector('#registerPassword');
        const confirmation = document.querySelector('#registerPasswordConfirmation');

        if (!password || !confirmation) {
            return;
        }

        confirmation.setCustomValidity(
            confirmation.value && confirmation.value !== password.value ? 'Passwords do not match.' : '',
        );
    };

    const updateFieldValidation = (field) => {
        const isEmpty = field.value.trim() === '';
        const isValid = field.checkValidity() && !isEmpty;
        const feedback = field.closest('.input-group')?.querySelector('.invalid-feedback');

        if (feedback && field.type === 'email') {
            feedback.textContent = isEmpty
                ? 'Please enter your email address.'
                : 'Please enter a valid email address.';
        }

        field.classList.toggle('is-valid', isValid);
        field.classList.toggle('is-invalid', !isValid);
    };

    loginFields.forEach((field) => {
        field.addEventListener('blur', () => updateFieldValidation(field));
        field.addEventListener('input', () => {
            if (field.classList.contains('is-invalid') || field.value.trim() !== '') {
                updateFieldValidation(field);
            }
        });
    });

    loginUiButton?.addEventListener('click', () => {
        loginFields.forEach((field) => updateFieldValidation(field));
    });

    const validateRegisterFields = () => {
        updatePasswordConfirmationValidity();
        registerFields.forEach((field) => updateFieldValidation(field));
    };

    registerFields.forEach((field) => {
        field.addEventListener('blur', () => {
            updatePasswordConfirmationValidity();
            updateFieldValidation(field);
        });
        field.addEventListener('input', () => {
            updatePasswordConfirmationValidity();
            if (field.classList.contains('is-invalid') || field.value.trim() !== '') {
                updateFieldValidation(field);
            }
        });
    });

    registerUiButton?.addEventListener('click', validateRegisterFields);

    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const field = document.getElementById(toggle.dataset.passwordToggle);
            const icon = toggle.querySelector('i');

            if (!field || !icon) {
                return;
            }

            const shouldShowPassword = field.type === 'password';
            field.type = shouldShowPassword ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !shouldShowPassword);
            icon.classList.toggle('bi-eye-slash', shouldShowPassword);
            toggle.setAttribute('aria-label', shouldShowPassword ? 'Hide password' : 'Show password');
        });
    });

    document.querySelectorAll('[data-modal-switch-target]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            const currentModal = link.closest('.modal');
            const targetSelector = link.dataset.modalSwitchTarget;
            const targetModal = document.querySelector(targetSelector);

            if (!targetModal || !window.bootstrap) {
                return;
            }

            const showTargetModal = () => window.bootstrap.Modal.getOrCreateInstance(targetModal).show();

            if (currentModal) {
                currentModal.addEventListener('hidden.bs.modal', showTargetModal, { once: true });
                window.bootstrap.Modal.getOrCreateInstance(currentModal).hide();
            } else {
                showTargetModal();
            }
        });
    });

    const exerciseForm = document.querySelector('#exerciseForm');
    const addExerciseModal = document.querySelector('#addExerciseModal');
    const exerciseStartTime = document.querySelector('#exerciseStartTime');
    const exerciseEndTime = document.querySelector('#exerciseEndTime');
    const exerciseDurationPreview = document.querySelector('#exerciseDurationPreview');

    const updateExerciseDurationPreview = () => {
        if (!exerciseStartTime || !exerciseEndTime || !exerciseDurationPreview) {
            return;
        }

        if (!exerciseStartTime.value || !exerciseEndTime.value) {
            exerciseDurationPreview.textContent = 'Duration will be calculated automatically.';
            return;
        }

        const [startHour, startMinute] = exerciseStartTime.value.split(':').map(Number);
        const [endHour, endMinute] = exerciseEndTime.value.split(':').map(Number);
        const duration = ((endHour * 60) + endMinute) - ((startHour * 60) + startMinute);

        exerciseDurationPreview.textContent = duration > 0
            ? `Estimated duration: ${duration} minute${duration === 1 ? '' : 's'}`
            : 'End time must be later than start time.';
    };

    [exerciseStartTime, exerciseEndTime].forEach((field) => {
        field?.addEventListener('input', updateExerciseDurationPreview);
        field?.addEventListener('change', updateExerciseDurationPreview);
    });

    addExerciseModal?.addEventListener('shown.bs.modal', updateExerciseDurationPreview);
    updateExerciseDurationPreview();

    const initializeWeeklyProgressChart = () => {
        const weeklyProgressChart = document.querySelector('#weeklyProgressChart');

        if (!weeklyProgressChart || !window.Chart
            || weeklyProgressChart.dataset.chartInitialized === 'true'
        ) {
            return;
        }

        const chartLabels = JSON.parse(weeklyProgressChart.dataset.chartLabels || '[]');
        const chartValues = JSON.parse(weeklyProgressChart.dataset.chartValues || '[]');

        weeklyChartInstance = new window.Chart(weeklyProgressChart, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Distance (km)',
                    data: chartValues,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#2563eb',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Distance (km)',
                        },
                    },
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            title: (items) => items[0]?.label || '',
                            label: (context) => 'Distance: ' + context.parsed.y + ' km',
                        },
                    },
                },
            },
        });

        weeklyProgressChart.dataset.chartInitialized = 'true';
        updateChartTheme(document.documentElement.dataset.theme || 'light');
    };

    initializeWeeklyProgressChart();
    window.addEventListener('load', initializeWeeklyProgressChart, { once: true });

    const deleteUserModal = document.querySelector('#deleteUserModal');
    deleteUserModal?.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        const userId = trigger?.dataset.userId ?? '';
        const userName = trigger?.dataset.userName ?? 'this user';
        const userIdField = deleteUserModal.querySelector('#deleteUserId');
        const userNameField = deleteUserModal.querySelector('#deleteUserName');

        if (userIdField) {
            userIdField.value = userId;
        }

        if (userNameField) {
            userNameField.textContent = userName;
        }
    });

    const openModalId = document.body.dataset.openModal;
    const openModal = openModalId ? document.getElementById(openModalId) : null;

    if (openModal && window.bootstrap) {
        window.bootstrap.Modal.getOrCreateInstance(openModal).show();
    }
});
