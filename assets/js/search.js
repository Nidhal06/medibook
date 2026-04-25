let medibookDoctors = [];
let selectedDoctor = null;
let selectedDoctorSlots = [];
let selectedDoctorBusyTimes = [];

function escapeHtml(value) {
    return String(value || "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#39;");
}

function renderAvatarMarkup(name, avatarUrl) {
    const initial = (name || "D").slice(0, 1).toUpperCase();
    const safeName = escapeHtml(name || "Médecin");
    if (avatarUrl) {
        return `
            <div class="doctor-avatar">
                <img src="${escapeHtml(avatarUrl)}" alt="${safeName}" onerror="this.remove();this.parentElement.classList.add('has-fallback');this.parentElement.textContent='${initial}'">
            </div>
        `;
    }

    return `<div class="doctor-avatar has-fallback">${initial}</div>`;
}

function renderRatingStars(rating) {
    const value = Math.max(0, Math.min(5, Number(rating) || 0));
    const rounded = Math.round(value * 2) / 2;
    const fullStars = Math.floor(rounded);
    const hasHalfStar = rounded - fullStars === 0.5;
    const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);

    return `
        <div class="rating-stars" aria-label="Note ${value.toFixed(1)} sur 5">
            <span class="rating-stars__icons">
                ${"★".repeat(fullStars)}
                ${hasHalfStar ? '<span class="rating-stars__star rating-stars__star--half">★</span>' : ""}
                ${"☆".repeat(emptyStars)}
            </span>
        </div>
    `;
}

function dayEnumFromDate(dateStr) {
    const date = new Date(`${dateStr}T00:00:00`);
    const day = date.getDay();
    const map = {
        1: "MONDAY",
        2: "TUESDAY",
        3: "WEDNESDAY",
        4: "THURSDAY",
        5: "FRIDAY",
        6: "SATURDAY",
    };
    return map[day] || "SUNDAY";
}

function generateTimeSlots(slots) {
    const values = [];
    slots.forEach((slot) => {
        const start = slot.start_time?.slice(0, 5);
        const end = slot.end_time?.slice(0, 5);
        if (!start || !end) return;

        const startDate = new Date(`1970-01-01T${start}:00`);
        const endDate = new Date(`1970-01-01T${end}:00`);
        while (startDate < endDate) {
            const hour = startDate.toTimeString().slice(0, 5);
            values.push(hour);
            startDate.setMinutes(startDate.getMinutes() + 30);
        }
    });
    return [...new Set(values)];
}

function generateDayTimeSlots(startHour = 8, endHour = 18) {
    const values = [];
    const cursor = new Date(
        `1970-01-01T${String(startHour).padStart(2, "0")}:00:00`,
    );
    const limit = new Date(
        `1970-01-01T${String(endHour).padStart(2, "0")}:00:00`,
    );

    while (cursor < limit) {
        values.push(cursor.toTimeString().slice(0, 5));
        cursor.setMinutes(cursor.getMinutes() + 30);
    }

    return values;
}

function isTimeInsideSlots(time, slots) {
    return slots.some((slot) => {
        const start = slot.start_time?.slice(0, 5);
        const end = slot.end_time?.slice(0, 5);
        if (!start || !end) return false;

        return time >= start && time < end;
    });
}

async function loadBusyTimes(doctorId, date) {
    const response = await chargerJSON(
        `/api/appointments/doctor-day-slots.php?doctor_id=${encodeURIComponent(doctorId)}&date=${encodeURIComponent(date)}`,
    );
    return (response.data || []).map((item) =>
        String(item.time || "").slice(0, 5),
    );
}

function renderBookingTimeOptions(selectedDate) {
    const timeSelect = qs("#bookingTime");
    if (!timeSelect) return;

    if (!selectedDate) {
        timeSelect.innerHTML =
            '<option value="">Sélectionnez d\'abord une date</option>';
        return;
    }

    const dayEnum = dayEnumFromDate(selectedDate);
    if (dayEnum === "SUNDAY") {
        timeSelect.innerHTML =
            '<option value="">Aucune disponibilité le dimanche</option>';
        return;
    }

    const daySlots = selectedDoctorSlots.filter(
        (slot) => slot.is_active !== false && slot.day_of_week === dayEnum,
    );
    const availableTimes = generateTimeSlots(daySlots);
    const allDayTimes = generateDayTimeSlots(8, 18);

    if (!daySlots.length) {
        timeSelect.innerHTML = [
            '<option value="">Aucun créneau disponible pour ce jour</option>',
            ...allDayTimes.map(
                (time) =>
                    `<option value="${time}" disabled>${time} - indisponible</option>`,
            ),
        ].join("");
        return;
    }

    const options = allDayTimes.map((time) => {
        const isAvailable = availableTimes.includes(time);
        const isBusy = selectedDoctorBusyTimes.includes(time);
        const disabled = !isAvailable || isBusy;
        const label = isBusy
            ? `${time} - déjà réservé`
            : `${time}${isAvailable ? "" : " - indisponible"}`;
        return `<option value="${time}" ${disabled ? "disabled" : ""}>${label}</option>`;
    });

    const hasEnabled = options.some((option) => !option.includes("disabled"));
    timeSelect.innerHTML = [
        '<option value="">Sélectionnez une heure</option>',
        ...options,
    ].join("");
    if (!hasEnabled) {
        timeSelect.insertAdjacentHTML(
            "afterbegin",
            '<option value="" disabled selected>Aucun créneau disponible pour ce jour</option>',
        );
    }
}

async function loadDoctorSlots(doctorId) {
    const response = await chargerJSON(
        `/api/availability/get.php?doctor_id=${encodeURIComponent(doctorId)}`,
    );
    return response.data || [];
}

function renderDoctorCards(items) {
    const grid = qs("#doctorsGrid");
    if (!grid) return;

    grid.innerHTML = items
        .map(
            (doctor) => `
        <article class="card">
            <div style="display:flex; gap:14px; align-items:flex-start;">
                ${renderAvatarMarkup(doctor.full_name, doctor.avatar_url)}
                <div style="flex:1;">
                    <h3 style="margin-bottom:6px;">${doctor.full_name || ""}</h3>
                    <span class="badge primary">${doctor.specialty || ""}</span>
                    <p style="margin:10px 0 0; color:var(--gris);">Expérience: ${doctor.experience || 0} ans</p>
                    ${renderRatingStars(doctor.rating)}
                </div>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;">
                <button class="btn btn-primary" type="button" data-reserve="${doctor.id}">Réserver</button>
                <a class="btn btn-outline" href="/doctor-details.php?id=${encodeURIComponent(doctor.id || "")}">Voir le profil</a>
            </div>
        </article>
    `,
        )
        .join("");

    qsa("[data-reserve]", grid).forEach((button) => {
        button.addEventListener("click", async () => {
            const doctor = items.find(
                (item) => item.id === button.dataset.reserve,
            );
            selectedDoctor = doctor;
            await openBookingModal(doctor);
        });
    });
}

async function openBookingModal(doctor) {
    const modal = qs("#bookingModal");
    const doctorIdInput = qs("#bookingDoctorId");
    const dateInput = qs("#bookingDate");
    const timeSelect = qs("#bookingTime");
    selectedDoctor = doctor;

    doctorIdInput.value = doctor.id;
    dateInput.min = new Date(Date.now() + 86400000).toISOString().slice(0, 10);
    dateInput.value = "";
    timeSelect.innerHTML =
        '<option value="">Sélectionnez d\'abord une date</option>';
    modal.classList.add("show");

    selectedDoctorSlots = await loadDoctorSlots(doctor.id);
    selectedDoctorBusyTimes = [];
    const hasActiveSlots = selectedDoctorSlots.some(
        (slot) => slot.is_active !== false,
    );

    if (!hasActiveSlots) {
        timeSelect.innerHTML =
            '<option value="">Ce médecin n\'a pas encore défini ses disponibilités</option>';
    }
}

async function submitBooking() {
    const form = qs("#bookingForm");
    const payload = Object.fromEntries(new FormData(form).entries());
    if (!payload.time) {
        afficherAlerte("Veuillez sélectionner une date et un créneau", "error");
        return;
    }

    const response = await envoyerDonnees(
        "/api/appointments/create.php",
        payload,
    );
    if (response.success) {
        afficherAlerte(response.message || "Rendez-vous créé", "success");
        qs("#bookingModal").classList.remove("show");
        form.reset();
    } else {
        afficherAlerte(response.error || "Impossible de réserver", "error");
    }
}

async function initSearchPage() {
    const grid = qs("#doctorsGrid");
    if (!grid) return;

    const response = await chargerJSON("/api/doctors/list.php");
    medibookDoctors = response.data || [];
    renderDoctorCards(medibookDoctors);

    const searchInput = qs("#doctorSearch");
    searchInput.addEventListener("input", () => {
        const query = searchInput.value.trim().toLowerCase();
        renderDoctorCards(
            medibookDoctors.filter((doctor) => {
                return `${doctor.full_name || ""} ${doctor.specialty || ""}`
                    .toLowerCase()
                    .includes(query);
            }),
        );
    });

    qs("#closeBookingModal").addEventListener("click", () =>
        qs("#bookingModal").classList.remove("show"),
    );
    qs("#submitBooking").addEventListener("click", submitBooking);
    qs("#bookingDate").addEventListener("change", async () => {
        if (!selectedDoctor) return;
        const selectedDate = qs("#bookingDate").value;
        selectedDoctorBusyTimes = selectedDate
            ? await loadBusyTimes(selectedDoctor.id, selectedDate)
            : [];
        renderBookingTimeOptions(selectedDate);
    });

    qs("#bookingModal").addEventListener("click", (event) => {
        if (event.target.id === "bookingModal") {
            qs("#bookingModal").classList.remove("show");
        }
    });
}

document.addEventListener("DOMContentLoaded", initSearchPage);
