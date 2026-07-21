document.addEventListener('DOMContentLoaded', () => {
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

    const updateFieldValidation = (field) => {
        const isValid = field.checkValidity() && field.value.trim() !== '';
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

    document.querySelectorAll('[data-placeholder-link]').forEach((link) => {
        link.addEventListener('click', (event) => event.preventDefault());
    });
});
