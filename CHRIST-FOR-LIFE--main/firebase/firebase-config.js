/*
  Replace these values with the web app settings from:
  Firebase Console -> Project settings -> General -> Your apps.
  Keep Firestore and Storage rules strict; API keys are identifiers, not secrets.
*/
const firebaseConfig = {
    apiKey: "AIza...REPLACE_ME",
    authDomain: "cfl-project-123.firebaseapp.com",
    projectId: "cfl-project-123",
    storageBucket: "cfl-project-123.appspot.com",
    messagingSenderId: "1234567890",
    appId: "1:1234567890:web:abcdef123456",
};

const isFirebaseConfigInvalid = (config) => {
    const placeholderValues = [
        'AIza...REPLACE_ME',
        'cfl-project-123.firebaseapp.com',
        'cfl-project-123',
        'cfl-project-123.appspot.com',
        '1234567890',
        '1:1234567890:web:abcdef123456',
    ];

    return Object.values(config).some((value) => !value || placeholderValues.includes(value) || String(value).includes('REPLACE_ME'));
};

const notifyFirebaseConfigError = (message) => {
    const error = new Error(message);
    console.error(error);
    window.dispatchEvent(new CustomEvent('firebase-error', { detail: error }));
};

(function () {
    if (typeof window.firebase !== 'undefined') {
        return;
    }

    if (isFirebaseConfigInvalid(firebaseConfig)) {
        notifyFirebaseConfigError(
            'Firebase configuration contains placeholder values. Replace the values in /firebase/firebase-config.js with the settings from your Firebase console.'
        );
        return;
    }

    const load = (src) => new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = src;
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
    });

    (async function () {
        try {
            await load('https://www.gstatic.com/firebasejs/10.12.5/firebase-app-compat.js');
            await Promise.all([
                load('https://www.gstatic.com/firebasejs/10.12.5/firebase-auth-compat.js'),
                load('https://www.gstatic.com/firebasejs/10.12.5/firebase-firestore-compat.js'),
                load('https://www.gstatic.com/firebasejs/10.12.5/firebase-storage-compat.js'),
                load('https://www.gstatic.com/firebasejs/10.12.5/firebase-messaging-compat.js')
            ]);

            firebase.initializeApp(firebaseConfig);
            window.firebaseAuth = firebase.auth();
            window.firestore = firebase.firestore();
            window.firebaseStorage = firebase.storage();

            try {
                window.messaging = firebase.messaging();
            } catch (e) {
                window.messaging = null;
            }

            window.dispatchEvent(new CustomEvent('firebase-ready'));
        } catch (e) {
            console.error('Failed to load Firebase SDKs', e);
            window.dispatchEvent(new CustomEvent('firebase-error', { detail: e }));
        }
    })();
})();
