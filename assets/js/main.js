// Utilitaires JavaScript partagés par MediBook.
function qs(selector, root = document) {
    return root.querySelector(selector);
}

function qsa(selector, root = document) {
    return [...root.querySelectorAll(selector)];
}

// Envoie des données au backend et retourne la réponse JSON.
async function envoyerDonnees(url, donnees, method = "POST") {
    const reponse = await fetch(url, {
        method,
        headers: { "Content-Type": "application/json" },
        body: method === "GET" ? undefined : JSON.stringify(donnees),
    });

    return await reponse.json();
}

// Charge une réponse JSON depuis une URL.
async function chargerJSON(url) {
    const reponse = await fetch(url);
    return await reponse.json();
}

// Affiche une alerte temporaire dans l'interface.
function afficherAlerte(message, type = "success") {
    const alerte = document.createElement("div");
    alerte.className = `alert ${type}`;
    alerte.textContent = message;
    document.body.appendChild(alerte);
    setTimeout(() => alerte.classList.add("fade-out"), 3400);
    setTimeout(() => alerte.remove(), 3900);
}

// Convertit un statut technique en libellé français.
function labelStatut(statut) {
    const labels = {
        PENDING: "En attente",
        CONFIRMED: "Confirmé",
        CANCELLED: "Annulé",
        COMPLETED: "Terminé",
    };

    return labels[statut] || statut;
}

// Convertit un statut en classe CSS.
function classeStatut(statut) {
    return (statut || "").toLowerCase();
}

// Formate une date AAAA-MM-JJ pour l'interface.
function formatDateFr(dateTexte) {
    if (!dateTexte) return "";
    const date = new Date(`${dateTexte}T00:00:00`);
    return date.toLocaleDateString("fr-FR");
}

// Formate une heure HH:MM.
function formatHeure(heureTexte) {
    if (!heureTexte) return "";
    return heureTexte.slice(0, 5);
}

// Retourne un session_id persistant pour le chatbot.
function getChatSessionId() {
    let sessionId = localStorage.getItem("medibook_chat_session_id");
    if (!sessionId) {
        sessionId = `session_${Date.now()}`;
        localStorage.setItem("medibook_chat_session_id", sessionId);
    }

    return sessionId;
}

function normaliserPayloadForm(form) {
    const payload = Object.fromEntries(new FormData(form).entries());

    ["email", "full_name", "phone"].forEach((field) => {
        if (typeof payload[field] === "string") {
            payload[field] = payload[field].trim();
        }
    });

    if (typeof payload.role === "string") {
        payload.role = payload.role.trim().toUpperCase();
    }

    return payload;
}

function setFieldError(form, fieldName, message = "") {
    const errorNode = qs(`[data-field-error="${fieldName}"]`, form);
    if (errorNode) {
        errorNode.textContent = message;
    }

    qsa(`[name="${fieldName}"]`, form).forEach((input) => {
        if (message) {
            input.classList.add("is-invalid");
            input.setAttribute("aria-invalid", "true");
        } else {
            input.classList.remove("is-invalid");
            input.removeAttribute("aria-invalid");
        }
    });
}

function clearFieldErrors(form) {
    qsa("[data-field-error]", form).forEach((node) => {
        node.textContent = "";
    });

    qsa(".is-invalid", form).forEach((input) => {
        input.classList.remove("is-invalid");
        input.removeAttribute("aria-invalid");
    });
}

function applyFieldErrors(form, fieldErrors = {}) {
    Object.entries(fieldErrors).forEach(([field, message]) => {
        setFieldError(form, field, String(message || ""));
    });
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
    return /^\+?[0-9\s-]{8,20}$/.test(phone);
}

function validateAuthForm(form, payload) {
    const errors = {};
    const authType = form.dataset.authForm;

    if (authType === "login") {
        if (!payload.email) {
            errors.email = "Veuillez saisir votre email.";
        } else if (!isValidEmail(payload.email)) {
            errors.email = "Format d'email invalide.";
        }

        if (!payload.password) {
            errors.password = "Veuillez saisir votre mot de passe.";
        }

        return errors;
    }

    if (authType === "register") {
        if (!payload.role || !["PATIENT", "MEDECIN"].includes(payload.role)) {
            errors.role = "Veuillez sélectionner un rôle valide.";
        }

        if (!payload.full_name) {
            errors.full_name = "Veuillez saisir votre nom complet.";
        } else if (payload.full_name.length < 3) {
            errors.full_name =
                "Le nom complet doit contenir au moins 3 caractères.";
        } else if (payload.full_name.length > 100) {
            errors.full_name =
                "Le nom complet ne doit pas dépasser 100 caractères.";
        }

        if (!payload.email) {
            errors.email = "Veuillez saisir votre email.";
        } else if (!isValidEmail(payload.email)) {
            errors.email = "Format d'email invalide.";
        }

        if (payload.phone && !isValidPhone(payload.phone)) {
            errors.phone =
                "Numéro invalide (8 à 20 chiffres, espaces ou tirets).";
        }

        if (!payload.password) {
            errors.password = "Veuillez saisir un mot de passe.";
        } else if (payload.password.length < 6) {
            errors.password =
                "Le mot de passe doit contenir au moins 6 caractères.";
        }

        if (!payload.confirm_password) {
            errors.confirm_password = "Veuillez confirmer votre mot de passe.";
        } else if (payload.confirm_password !== payload.password) {
            errors.confirm_password = "Les mots de passe ne correspondent pas.";
        }

        return errors;
    }

    return errors;
}

function bindAuthLiveValidation(form) {
    if (!["login", "register"].includes(form.dataset.authForm || "")) {
        return;
    }

    const validateField = (fieldName) => {
        if (!fieldName) return;

        const payload = normaliserPayloadForm(form);
        const errors = validateAuthForm(form, payload);

        setFieldError(form, fieldName, errors[fieldName] || "");

        if (fieldName === "password" || fieldName === "confirm_password") {
            setFieldError(form, "password", errors.password || "");
            setFieldError(
                form,
                "confirm_password",
                errors.confirm_password || "",
            );
        }
    };

    form.addEventListener("input", (event) => {
        validateField(event.target.name);
    });

    form.addEventListener("change", (event) => {
        validateField(event.target.name);
    });
}

function createEyeIcon(isVisible) {
    if (isVisible) {
        return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 3l18 18"/><path d="M10.58 10.58a2 2 0 1 0 2.83 2.83"/><path d="M16.68 16.68A10.94 10.94 0 0 1 12 18C7 18 3.2 14.8 2 12a11.8 11.8 0 0 1 4.06-4.94"/><path d="M9.88 5.08A11.2 11.2 0 0 1 12 5c5 0 8.8 3.2 10 7a11.8 11.8 0 0 1-2.35 3.68"/></svg>';
    }

    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 12s3.8-7 10-7 10 7 10 7-3.8 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>';
}

function bindPasswordToggles() {
    qsa('input[type="password"]').forEach((input) => {
        if (input.dataset.passwordToggleBound === "1") {
            return;
        }

        const wrapper = document.createElement("div");
        wrapper.className = "password-wrap";

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.className = "password-toggle";
        toggle.setAttribute("aria-label", "Afficher le mot de passe");
        toggle.setAttribute("aria-pressed", "false");
        toggle.innerHTML = createEyeIcon(false);

        toggle.addEventListener("click", () => {
            const isVisible = input.type === "text";
            input.type = isVisible ? "password" : "text";
            toggle.classList.toggle("is-visible", !isVisible);
            toggle.setAttribute("aria-pressed", String(!isVisible));
            toggle.setAttribute(
                "aria-label",
                !isVisible
                    ? "Masquer le mot de passe"
                    : "Afficher le mot de passe",
            );
            toggle.innerHTML = createEyeIcon(!isVisible);
        });

        wrapper.appendChild(toggle);
        input.dataset.passwordToggleBound = "1";
    });
}

// Rend possible la soumission automatique des formulaires API.
function bindApiForms() {
    qsa("[data-api-form]").forEach((form) => {
        bindAuthLiveValidation(form);

        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            const endpoint = form.dataset.apiForm;
            clearFieldErrors(form);
            const payload = normaliserPayloadForm(form);
            const validationErrors = validateAuthForm(form, payload);

            if (Object.keys(validationErrors).length > 0) {
                applyFieldErrors(form, validationErrors);
                afficherAlerte(
                    "Veuillez corriger les champs en erreur.",
                    "error",
                );

                const firstInvalid = qs(".is-invalid", form);
                if (firstInvalid) {
                    firstInvalid.focus();
                }
                return;
            }

            const response = await envoyerDonnees(endpoint, payload);

            if (response.success) {
                afficherAlerte(
                    response.message || "Opération réussie",
                    "success",
                );
                if (response.redirect) {
                    window.location.href = response.redirect;
                }
            } else {
                if (response.field_errors) {
                    applyFieldErrors(form, response.field_errors);
                    const firstInvalid = qs(".is-invalid", form);
                    if (firstInvalid) {
                        firstInvalid.focus();
                    }
                }
                afficherAlerte(
                    response.error || "Une erreur est survenue",
                    "error",
                );
            }
        });
    });
}

document.addEventListener("DOMContentLoaded", () => {
    bindPasswordToggles();
    bindApiForms();
});
