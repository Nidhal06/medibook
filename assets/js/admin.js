async function loadUsers() {
    const body = qs("#usersTableBody");
    if (!body) return;
    const response = await chargerJSON("/api/admin/users.php");
    const users = response.data || [];

    body.innerHTML = users
        .map(
            (user) => `
        <tr>
            <td>${user.full_name || ""}</td>
            <td>${user.email || ""}</td>
            <td>
                <select class="form-select" data-user-role="${user.id}">
                    ${["PATIENT", "DOCTOR", "ADMIN"].map((role) => `<option value="${role}" ${user.role === role ? "selected" : ""}>${role}</option>`).join("")}
                </select>
            </td>
            <td>${user.created_at ? formatDateFr(user.created_at.slice(0, 10)) : ""}</td>
            <td>${user.is_active !== false ? "Oui" : "Non"}</td>
            <td>
                <button class="btn btn-primary btn-sm" data-user-save="${user.id}">Enregistrer</button>
                <button class="btn btn-outline btn-sm" data-user-toggle="${user.id}" data-user-active="${user.is_active !== false ? "true" : "false"}">${user.is_active !== false ? "Désactiver" : "Activer"}</button>
            </td>
        </tr>
    `,
        )
        .join("");

    qsa("[data-user-save]", body).forEach((button) =>
        button.addEventListener("click", async () => {
            const row = button.closest("tr");
            const role = qs(
                `[data-user-role="${button.dataset.userSave}"]`,
                row,
            ).value;
            const response = await envoyerDonnees("/api/admin/users.php", {
                id: button.dataset.userSave,
                role,
            });
            if (response.success) {
                afficherAlerte(
                    response.message || "Utilisateur mis à jour",
                    "success",
                );
                loadUsers();
            } else {
                afficherAlerte(response.error || "Erreur", "error");
            }
        }),
    );

    qsa("[data-user-toggle]", body).forEach((button) =>
        button.addEventListener("click", async () => {
            const active = button.dataset.userActive === "true";
            const response = await envoyerDonnees("/api/admin/users.php", {
                id: button.dataset.userToggle,
                is_active: !active,
            });
            if (response.success) {
                afficherAlerte(
                    response.message || "Utilisateur mis à jour",
                    "success",
                );
                loadUsers();
            } else {
                afficherAlerte(response.error || "Erreur", "error");
            }
        }),
    );
}

async function loadDoctors() {
    const body = qs("#doctorsTableBody");
    if (!body) return;
    const response = await chargerJSON("/api/admin/doctors.php");
    const doctors = response.data || [];

    body.innerHTML = doctors
        .map(
            (doctor) => `
        <tr>
            <td>${doctor.full_name || ""}</td>
            <td>${doctor.specialty || ""}</td>
            <td>${doctor.email || ""}</td>
            <td>${doctor.phone || ""}</td>
            <td>${doctor.is_active !== false ? "Actif" : "Inactif"}</td>
            <td>
                <button class="btn btn-outline btn-sm" data-edit-doctor='${JSON.stringify(doctor).replace(/'/g, "&apos;")}'>Modifier</button>
                <button class="btn btn-primary btn-sm" data-toggle-doctor="${doctor.id}" data-doctor-active="${doctor.is_active !== false ? "true" : "false"}">${doctor.is_active !== false ? "Désactiver" : "Activer"}</button>
            </td>
        </tr>
    `,
        )
        .join("");

    qsa("[data-edit-doctor]", body).forEach((button) =>
        button.addEventListener("click", () => {
            const doctor = JSON.parse(button.dataset.editDoctor);
            openDoctorModal(doctor);
        }),
    );

    qsa("[data-toggle-doctor]", body).forEach((button) =>
        button.addEventListener("click", async () => {
            const active = button.dataset.doctorActive === "true";
            const doctorRow = JSON.parse(
                button.closest("tr").querySelector("[data-edit-doctor]").dataset
                    .editDoctor,
            );
            const response = await envoyerDonnees("/api/admin/doctors.php", {
                id: button.dataset.toggleDoctor,
                full_name: doctorRow.full_name || "",
                specialty: doctorRow.specialty || "",
                is_active: !active,
            });
            if (response.success) {
                afficherAlerte(
                    response.message || "Médecin mis à jour",
                    "success",
                );
                loadDoctors();
            } else {
                afficherAlerte(response.error || "Erreur", "error");
            }
        }),
    );
}

async function loadAdminAppointments() {
    const body = qs("#adminAppointmentsTableBody");
    if (!body) return;
    const params = new URLSearchParams({
        doctor_id: qs("#filterDoctor")?.value || "",
        status: qs("#filterStatus")?.value || "",
        date_from: qs("#filterDateFrom")?.value || "",
        date_to: qs("#filterDateTo")?.value || "",
    });
    const response = await chargerJSON(
        `/api/admin/appointments.php?${params.toString()}`,
    );
    const appointments = response.data || [];

    body.innerHTML =
        appointments
            .map(
                (item) => `
        <tr>
            <td>${formatDateFr(item.date)}</td>
            <td>${formatHeure(item.time)}</td>
            <td>${item.patient?.full_name || ""}</td>
            <td>${item.doctor?.full_name || ""}</td>
            <td><span class="badge ${classeStatut(item.status)}">${labelStatut(item.status)}</span></td>
        </tr>
    `,
            )
            .join("") || '<tr><td colspan="5">Aucun rendez-vous.</td></tr>';
}

function openDoctorModal(doctor = {}) {
    const modal = qs("#doctorModal");
    if (!modal) return;
    qs("#doctorId").value = doctor.id || "";
    qs("#doctorFullName").value = doctor.full_name || "";
    qs("#doctorSpecialty").value = doctor.specialty || "";
    qs("#doctorEmail").value = doctor.email || "";
    qs("#doctorPhone").value = doctor.phone || "";
    qs("#doctorBio").value = doctor.bio || "";
    qs("#doctorExperience").value = doctor.experience || 0;
    qs("#doctorRating").value = doctor.rating || 0;
    qs("#doctorAvatar").value = doctor.avatar_url || "";
    qs("#doctorActive").value = doctor.is_active === false ? "false" : "true";
    modal.classList.add("show");
}

async function saveDoctor() {
    const form = qs("#doctorForm");
    const payload = Object.fromEntries(new FormData(form).entries());
    const response = await envoyerDonnees("/api/admin/doctors.php", payload);
    if (response.success) {
        afficherAlerte(response.message || "Médecin enregistré", "success");
        qs("#doctorModal").classList.remove("show");
        loadDoctors();
    } else {
        afficherAlerte(response.error || "Erreur", "error");
    }
}

document.addEventListener("DOMContentLoaded", () => {
    loadUsers();
    loadDoctors();
    loadAdminAppointments();

    const openDoctorModalButton = qs("#openDoctorModal");
    if (openDoctorModalButton) {
        openDoctorModalButton.addEventListener("click", () =>
            openDoctorModal({}),
        );
    }

    const closeDoctorModalButton = qs("#closeDoctorModal");
    if (closeDoctorModalButton) {
        closeDoctorModalButton.addEventListener("click", () =>
            qs("#doctorModal").classList.remove("show"),
        );
    }

    const saveDoctorButton = qs("#saveDoctor");
    if (saveDoctorButton) {
        saveDoctorButton.addEventListener("click", saveDoctor);
    }

    const applyFilters = qs("#applyAppointmentFilters");
    if (applyFilters) {
        applyFilters.addEventListener("click", loadAdminAppointments);
    }

    [
        "#filterDoctor",
        "#filterStatus",
        "#filterDateFrom",
        "#filterDateTo",
    ].forEach((selector) => {
        const input = qs(selector);
        if (input) input.addEventListener("change", loadAdminAppointments);
    });
});
