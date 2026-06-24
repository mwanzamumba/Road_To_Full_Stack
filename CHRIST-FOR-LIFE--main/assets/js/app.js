const CFL = (() => {
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));

    const status = (form, message, type = 'info') => {
        const target = form.querySelector('.form-status');
        if (!target) return;
        target.className = `form-status mt-3 alert alert-${type}`;
        target.textContent = message;
    };

    const onFirebaseReady = (callback) => {
        if (window.firebaseAuth && window.firestore) {
            callback();
            return;
        }
        window.addEventListener('firebase-ready', callback, { once: true });
        window.addEventListener('firebase-error', () => {
            document.querySelectorAll('[data-collection-list], [data-admin-table]').forEach((el) => {
                el.innerHTML = '<div class="alert alert-warning">Firebase is not configured yet.</div>';
            });
        }, { once: true });
    };

    const normalizeDate = (value) => {
        if (!value) return '';
        if (typeof value.toDate === 'function') return value.toDate().toLocaleDateString();
        if (value.seconds) return new Date(value.seconds * 1000).toLocaleDateString();
        return String(value);
    };

    const cardFor = (collection, id, data, compact = false) => {
        const title = data.title || data.firstName || data.name || data.email || 'Untitled';
        const description = data.description || data.content || data.message || data.venue || '';
        const date = normalizeDate(data.date || data.startDate || data.createdAt);

        if (compact) {
            return `
                <div class="compact-item">
                    <strong>${escapeHtml(title)}</strong>
                    ${date ? `<span>${escapeHtml(date)}</span>` : ''}
                    ${description ? `<p>${escapeHtml(description)}</p>` : ''}
                </div>
            `;
        }

        const media = collection === 'Gallery' && data.imageUrl
            ? `<img class="card-img-top media-thumb" src="${escapeHtml(data.imageUrl)}" alt="${escapeHtml(title)}">`
            : collection === 'Gallery' && data.videoUrl
                ? `<video class="card-img-top media-thumb" controls preload="metadata"><source src="${escapeHtml(data.videoUrl)}"></video>`
            : '';

        const sermonLinks = collection === 'Sermons'
            ? `<div class="d-flex flex-wrap gap-2 mt-3">
                ${data.videoUrl ? `<a class="btn btn-sm btn-outline-primary" href="${escapeHtml(data.videoUrl)}" target="_blank" rel="noopener">Video</a>` : ''}
                ${data.audioUrl ? `<a class="btn btn-sm btn-outline-primary" href="${escapeHtml(data.audioUrl)}" target="_blank" rel="noopener">Audio</a>` : ''}
                ${data.audioUrl || data.videoUrl ? `<a class="btn btn-sm btn-primary" href="${escapeHtml(data.audioUrl || data.videoUrl)}" download>Download</a>` : ''}
              </div>`
            : '';

        const eventAction = collection === 'Events'
            ? `<button class="btn btn-sm btn-cfl mt-3" data-event-register="${escapeHtml(id)}">Register</button>`
            : '';

        return `
            <div class="col-md-6 col-xl-4">
                <article class="feature-card h-100">
                    ${media}
                    <h2 class="h4">${escapeHtml(title)}</h2>
                    ${date ? `<p class="text-muted small mb-2">${escapeHtml(date)}</p>` : ''}
                    ${description ? `<p>${escapeHtml(description)}</p>` : ''}
                    ${sermonLinks}
                    ${eventAction}
                </article>
            </div>
        `;
    };

    const loadCollectionLists = () => {
        document.querySelectorAll('[data-collection-list]').forEach(async (target) => {
            const collection = target.dataset.collectionList;
            const limit = Number(target.dataset.limit || 20);
            const compact = target.dataset.compact === 'true';

            try {
                const snapshot = await window.firestore.collection(collection).limit(limit).get();
                if (snapshot.empty) {
                    target.innerHTML = '<div class="placeholder-card">No records found yet.</div>';
                    return;
                }

                target.innerHTML = '';
                snapshot.forEach((doc) => {
                    target.insertAdjacentHTML('beforeend', cardFor(collection, doc.id, doc.data(), compact));
                });
            } catch (error) {
                target.innerHTML = `<div class="alert alert-warning">${escapeHtml(error.message)}</div>`;
            }
        });
    };

    const bindFirestoreForms = () => {
        document.querySelectorAll('[data-firestore-form]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const collection = form.dataset.firestoreForm;
                const data = Object.fromEntries(new FormData(form).entries());
                delete data.csrf_token;
                data.status = data.status || 'pending';
                data.createdAt = firebase.firestore.FieldValue.serverTimestamp();

                try {
                    const user = window.firebaseAuth.currentUser;
                    if (user) data.userId = user.uid;
                    await window.firestore.collection(collection).add(data);
                    form.reset();
                    status(form, 'Submitted successfully.', 'success');
                } catch (error) {
                    status(form, error.message, 'danger');
                }
            });
        });
    };

    const bindAuth = () => {
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const email = loginForm.email.value.trim();
                const password = loginForm.password.value;
                try {
                    const credential = await window.firebaseAuth.signInWithEmailAndPassword(email, password);
                    if (loginForm.dataset.adminLogin !== undefined) {
                        const doc = await window.firestore.collection('Users').doc(credential.user.uid).get();
                        if (!doc.exists || String(doc.data().role).toLowerCase() !== 'admin') {
                            await window.firebaseAuth.signOut();
                            throw new Error('Admin role required.');
                        }
                    }
                    location.href = loginForm.dataset.redirect || '?p=member/profile';
                } catch (error) {
                    status(loginForm, error.message, 'danger');
                }
            });
        }

        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const formData = new FormData(registerForm);
                const email = String(formData.get('email')).trim();
                const password = String(formData.get('password'));
                try {
                    const credential = await window.firebaseAuth.createUserWithEmailAndPassword(email, password);
                    await window.firestore.collection('Users').doc(credential.user.uid).set({
                        firstName: String(formData.get('firstName')).trim(),
                        lastName: String(formData.get('lastName')).trim(),
                        phone: String(formData.get('phone') || '').trim(),
                        email,
                        role: 'member',
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    });
                    location.href = '?p=member/profile';
                } catch (error) {
                    status(registerForm, error.message, 'danger');
                }
            });
        }

        document.querySelector('[data-password-reset]')?.addEventListener('click', async () => {
            const email = loginForm?.email.value.trim();
            if (!email) {
                status(loginForm, 'Enter your email address first.', 'warning');
                return;
            }
            await window.firebaseAuth.sendPasswordResetEmail(email);
            status(loginForm, 'Password reset email sent.', 'success');
        });

        document.querySelectorAll('[data-logout]').forEach((button) => {
            button.addEventListener('click', async () => {
                await window.firebaseAuth.signOut();
                location.href = '?p=member/login';
            });
        });
    };

    const protectPages = () => {
        const memberPage = document.querySelector('[data-member-page]');
        const adminPage = document.querySelector('[data-admin-page]');
        if (!memberPage && !adminPage) return;

        window.firebaseAuth.onAuthStateChanged(async (user) => {
            if (!user) {
                location.href = adminPage ? '?p=admin/login' : '?p=member/login';
                return;
            }

            const doc = await window.firestore.collection('Users').doc(user.uid).get();
            const profile = doc.data() || {};

            if (adminPage && String(profile.role).toLowerCase() !== 'admin') {
                await window.firebaseAuth.signOut();
                location.href = '?p=admin/login';
                return;
            }

            const profileTarget = document.getElementById('profile');
            if (profileTarget) {
                profileTarget.innerHTML = `
                    <p><strong>${escapeHtml(profile.firstName || '')} ${escapeHtml(profile.lastName || '')}</strong></p>
                    <p>${escapeHtml(profile.email || user.email)}</p>
                    <p>${escapeHtml(profile.phone || '')}</p>
                `;
            }

            revealAdminGalleryTools(profile);
            loadAdmin();
        });
    };

    const revealAdminGalleryTools = (profile) => {
        const panel = document.querySelector('[data-gallery-admin-panel]');
        if (!panel || String(profile.role).toLowerCase() !== 'admin') return;
        panel.classList.remove('d-none');
    };

    const bindOptionalAdminPanels = () => {
        if (!document.querySelector('[data-gallery-admin-panel]')) return;
        window.firebaseAuth.onAuthStateChanged(async (user) => {
            if (!user) return;
            const profile = await window.firestore.collection('Users').doc(user.uid).get();
            revealAdminGalleryTools(profile.data() || {});
        });
    };

    const refreshAdminCollection = async (collection) => {
        if (!document.querySelector('[data-admin-page]')) return;
        const snapshot = await window.firestore.collection(collection).limit(50).get();
        document.querySelectorAll(`[data-stat="${collection}"]`).forEach((el) => { el.textContent = snapshot.size; });
        document.querySelectorAll(`[data-admin-table="${collection}"]`).forEach((target) => {
            target.innerHTML = adminTable(collection, snapshot);
        });

        const summaryItem = window.cflAdminSummary?.find((item) => item.collection === collection);
        if (summaryItem) summaryItem.count = snapshot.size;
    };

    const bindGalleryUpload = () => {
        document.querySelectorAll('[data-gallery-upload]').forEach((form) => {
            if (form.dataset.galleryUploadBound === 'true') return;
            form.dataset.galleryUploadBound = 'true';

            const fileInput = form.querySelector('[data-media-file-input]');
            const fileName = form.querySelector('[data-selected-file-name]');
            fileInput?.addEventListener('change', () => {
                fileName.textContent = fileInput.files[0]?.name || 'No file selected';
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const file = form.media.files[0];
                const title = form.title.value.trim();
                if (!file) {
                    status(form, 'Choose a picture or video first.', 'warning');
                    return;
                }

                const user = window.firebaseAuth.currentUser;
                if (!user) {
                    status(form, 'Admin login required.', 'danger');
                    return;
                }

                const profile = await window.firestore.collection('Users').doc(user.uid).get();
                if (!profile.exists || String(profile.data().role).toLowerCase() !== 'admin') {
                    status(form, 'Only admins can upload gallery media.', 'danger');
                    return;
                }

                try {
                    status(form, 'Uploading media...', 'info');
                    const safeName = file.name.replace(/[^a-z0-9._-]/gi, '-').toLowerCase();
                    const path = `public/gallery/${Date.now()}-${safeName}`;
                    const ref = window.firebaseStorage.ref(path);
                    await ref.put(file, { contentType: file.type });
                    const url = await ref.getDownloadURL();
                    const isVideo = file.type.startsWith('video/');

                    await window.firestore.collection('Gallery').add({
                        title,
                        mediaType: isVideo ? 'video' : 'image',
                        imageUrl: isVideo ? '' : url,
                        videoUrl: isVideo ? url : '',
                        storagePath: path,
                        uploadedBy: user.uid,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp()
                    });

                    form.reset();
                    if (fileName) fileName.textContent = 'No file selected';
                    status(form, 'Gallery media uploaded successfully.', 'success');
                    loadCollectionLists();
                    refreshAdminCollection('Gallery');
                } catch (error) {
                    status(form, error.message, 'danger');
                }
            });
        });
    };

    const loadAdmin = async () => {
        if (!document.querySelector('[data-admin-page]')) return;
        const collections = ['Users', 'Events', 'Donations', 'PrayerRequests', 'Announcements', 'Sermons', 'Ministries', 'Gallery'];
        window.cflAdminSummary = [];

        for (const collection of collections) {
            const snapshot = await window.firestore.collection(collection).limit(50).get();
            document.querySelectorAll(`[data-stat="${collection}"]`).forEach((el) => { el.textContent = snapshot.size; });
            document.querySelectorAll(`[data-admin-table="${collection}"]`).forEach((target) => {
                target.innerHTML = adminTable(collection, snapshot);
            });
            window.cflAdminSummary.push({ collection, count: snapshot.size });
        }

        document.querySelectorAll('[data-admin-create]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const collection = form.dataset.adminCreate;
                const data = Object.fromEntries(new FormData(form).entries());
                data.createdAt = firebase.firestore.FieldValue.serverTimestamp();
                await window.firestore.collection(collection).add(data);
                form.reset();
                location.reload();
            });
        });

        bindGalleryUpload();

        document.querySelector('[data-export-report]')?.addEventListener('click', () => {
            const rows = [['Collection', 'Count'], ...(window.cflAdminSummary || []).map((item) => [item.collection, item.count])];
            const csv = rows.map((row) => row.map((cell) => `"${String(cell).replace(/"/g, '""')}"`).join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'cfl-report-summary.csv';
            link.click();
            URL.revokeObjectURL(url);
        });
    };

    const adminTable = (collection, snapshot) => {
        if (snapshot.empty) return '<div class="placeholder-card">No records yet.</div>';
        const rows = [];
        snapshot.forEach((doc) => {
            const data = doc.data();
            rows.push(`
                <tr>
                    <td>${escapeHtml(data.title || data.name || `${data.firstName || ''} ${data.lastName || ''}` || doc.id)}</td>
                    <td>${escapeHtml(data.email || data.method || data.venue || data.status || '')}</td>
                    <td>${escapeHtml(normalizeDate(data.createdAt || data.date || data.startDate))}</td>
                    <td><code>${escapeHtml(doc.id)}</code></td>
                </tr>
            `);
        });
        return `
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Name/Title</th><th>Detail</th><th>Date</th><th>ID</th></tr></thead>
                    <tbody>${rows.join('')}</tbody>
                </table>
            </div>
        `;
    };

    const bindTheme = () => {
        const saved = localStorage.getItem('cfl-theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', saved);
        document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
            const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('cfl-theme', next);
        });
    };

    const bindEventRegistration = () => {
        document.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-event-register]');
            if (!button) return;
            const user = window.firebaseAuth.currentUser;
            if (!user) {
                location.href = '?p=member/login';
                return;
            }
            await window.firestore.collection('EventRegistrations').add({
                eventId: button.dataset.eventRegister,
                userId: user.uid,
                createdAt: firebase.firestore.FieldValue.serverTimestamp()
            });
            button.textContent = 'Registered';
            button.disabled = true;
        });
    };

    const init = () => {
        bindTheme();
        onFirebaseReady(() => {
            bindAuth();
            bindFirestoreForms();
            protectPages();
            bindOptionalAdminPanels();
            loadCollectionLists();
            bindEventRegistration();
            bindGalleryUpload();
        });
    };

    return { init };
})();

document.addEventListener('DOMContentLoaded', CFL.init);
