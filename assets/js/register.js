/* ── Error banner ─────────────────────────────────── */
        (function showError() {
            const messages = {
                invalid_name:      'Please enter a valid first and last name (max 100 characters each).',
                invalid_email:     'Please enter a valid email address.',
                weak_password:     'Password must be at least 8 characters long.',
                password_mismatch: 'Passwords do not match. Please try again.',
                email_exists:      'An account with this email already exists. Try logging in instead.',
                server:            'A server error occurred while creating your account. Please try again or contact support.',
            };

            const params = new URLSearchParams(window.location.search);
            const code   = params.get('error');
            const hint   = params.get('hint');

            if (code) {
                const box = document.getElementById('registerError');
                box.textContent = messages[code] || ('Registration failed: ' + code);
                if (hint && code === 'server') {
                    box.textContent += ' (Details: ' + decodeURIComponent(hint) + ')';
                }
                box.style.display = 'block';
                // Clean URL so refreshing doesn't re-show the error
                history.replaceState(null, '', '/public/register.html');
            }
        }());

        /* ── Role toggle ──────────────────────────────────── */
        const userToggle  = document.getElementById('userToggle');
        const orgToggle   = document.getElementById('orgToggle');
        const roleInput   = document.getElementById('roleInput');
        const registerBtn = document.getElementById('registerBtn');

        function setUserTheme() {
            document.getElementById('visualPanel').className = 'visual-panel user-theme';
            document.getElementById('panelIcon').textContent        = '🫂';
            document.getElementById('panelTitle').textContent       = 'Join as a Donor';
            document.getElementById('panelDescription').textContent =
                'Make a difference today. Support causes you care about and track your impact.';
            userToggle.classList.add('active');
            orgToggle.classList.remove('active', 'org');
            roleInput.value = 'user';
            registerBtn.classList.remove('org-btn');
        }

        function setOrgTheme() {
            document.getElementById('visualPanel').className = 'visual-panel org-theme';
            document.getElementById('panelIcon').textContent        = '🏢';
            document.getElementById('panelTitle').textContent       = 'Join as an Organization';
            document.getElementById('panelDescription').textContent =
                'Create campaigns, receive donations, and amplify your cause with transparency.';
            orgToggle.classList.add('active', 'org');
            userToggle.classList.remove('active');
            roleInput.value = 'organization';
            registerBtn.classList.add('org-btn');
        }

        userToggle.addEventListener('click', setUserTheme);
        orgToggle.addEventListener('click',  setOrgTheme);
