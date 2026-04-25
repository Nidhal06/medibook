async function cancelAppointment(id) {
    const response = await envoyerDonnees("/api/appointments/cancel.php", {
        id,
    });
    if (response.success) {
        afficherAlerte(response.message || "Rendez-vous annulé", "success");
        window.location.reload();
    } else {
        afficherAlerte(response.error || "Impossible d’annuler", "error");
    }
}

async function changeAppointmentStatus(endpoint, id) {
    const response = await envoyerDonnees(endpoint, { id });
    if (response.success) {
        afficherAlerte(response.message || "Opération réussie", "success");
        window.location.reload();
    } else {
        afficherAlerte(response.error || "Erreur", "error");
    }
}

function renderPatientAppointments(items) {
    const body = qs("#appointmentsTableBody");
    if (!body) return;

    body.innerHTML =
        items
            .map((item) => {
                const canCancel =
                    ["PENDING", "CONFIRMED"].includes(item.status) &&
                    new Date(`${item.date}T${item.time}`) > new Date();
                return `
            <tr>
                <td>${formatDateFr(item.date)}</td>
                <td>${formatHeure(item.time)}</td>
                <td>${item.doctor?.full_name || ""}</td>
                <td>${item.doctor?.specialty || ""}</td>
                <td><span class="badge ${classeStatut(item.status)}">${labelStatut(item.status)}</span></td>
                <td>${canCancel ? `<button class="btn btn-danger btn-sm" data-cancel="${item.id}">Annuler</button>` : "-"}</td>
            </tr>
        `;
            })
            .join("") || '<tr><td colspan="6">Aucun rendez-vous.</td></tr>';

    qsa("[data-cancel]", body).forEach((button) =>
        button.addEventListener("click", () => {
            if (confirm("Annuler ce rendez-vous ?")) {
                cancelAppointment(button.dataset.cancel);
            }
        }),
    );
}

function renderDoctorAppointments(items) {
    const body = qs("#doctorAppointmentsTableBody");
    if (!body) return;

    body.innerHTML =
        items
            .map(
                (item) => `
        <tr>
            <td>${formatDateFr(item.date)}</td>
            <td>${formatHeure(item.time)}</td>
            <td>${item.patient?.full_name || ""}</td>
            <td>${item.reason || ""}</td>
            <td><span class="badge ${classeStatut(item.status)}">${labelStatut(item.status)}</span></td>
            <td>
                ${
                    item.status === "PENDING"
                        ? `
                    <button class="btn btn-success btn-sm js-confirm" data-id="${item.id}">Confirmer</button>
                    <button class="btn btn-danger btn-sm js-refuse" data-id="${item.id}">Refuser</button>
                `
                        : "-"
                }
            </td>
        </tr>
    `,
            )
            .join("") || '<tr><td colspan="6">Aucun rendez-vous.</td></tr>';

    qsa(".js-confirm", body).forEach((button) =>
        button.addEventListener("click", () => {
            changeAppointmentStatus(
                "/api/appointments/confirm.php",
                button.dataset.id,
            );
        }),
    );

    qsa(".js-refuse", body).forEach((button) =>
        button.addEventListener("click", () => {
            if (confirm("Refuser ce rendez-vous ?")) {
                changeAppointmentStatus(
                    "/api/appointments/refuse.php",
                    button.dataset.id,
                );
            }
        }),
    );
}

const PLANNING_DAY_LABELS = [
    "Lundi",
    "Mardi",
    "Mercredi",
    "Jeudi",
    "Vendredi",
    "Samedi",
];

const planningState = {
    weekOffset: 0,
    items: [],
    selectedDateKey: null,
};

function toDateKey(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, "0");
    const d = String(date.getDate()).padStart(2, "0");
    return `${y}-${m}-${d}`;
}

function startOfMonday(baseDate) {
    const date = new Date(baseDate);
    const day = date.getDay();
    const diff = day === 0 ? -6 : 1 - day;
    date.setDate(date.getDate() + diff);
    date.setHours(0, 0, 0, 0);
    return date;
}

function getDisplayedWeekDates(offset = 0) {
    const monday = startOfMonday(new Date());
    monday.setDate(monday.getDate() + offset * 7);
    return Array.from({ length: 6 }, (_, index) => {
        const date = new Date(monday);
        date.setDate(monday.getDate() + index);
        return date;
    });
}

function getWeekOffsetFromDate(targetDate) {
    const mondayNow = startOfMonday(new Date());
    const mondayTarget = startOfMonday(targetDate);
    const diffMs = mondayTarget.getTime() - mondayNow.getTime();
    return Math.round(diffMs / (7 * 24 * 60 * 60 * 1000));
}

function formatCalendarDayDate(date) {
    return date.toLocaleDateString("fr-FR", {
        day: "2-digit",
        month: "short",
    });
}

function updatePlanningRange(weekDates) {
    const rangeEl = qs("[data-planning-range]");
    if (!rangeEl || !weekDates.length) return;

    const start = weekDates[0].toLocaleDateString("fr-FR", {
        day: "2-digit",
        month: "short",
    });
    const end = weekDates[weekDates.length - 1].toLocaleDateString("fr-FR", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
    rangeEl.textContent = `${start} - ${end}`;
}

function renderPlanningDayDetails(items, dateObj) {
    const panel = qs("[data-planning-day-panel]");
    if (!panel || !dateObj) return;

    const dateKey = toDateKey(dateObj);
    const dayLabel = dateObj.toLocaleDateString("fr-FR", {
        weekday: "long",
        day: "2-digit",
        month: "long",
        year: "numeric",
    });

    const dayItems = items
        .filter((item) => item.date === dateKey)
        .sort((a, b) =>
            String(a.time || "").localeCompare(String(b.time || "")),
        );

    panel.innerHTML = `
        <h3 style="margin:0 0 10px;">${dayLabel.charAt(0).toUpperCase() + dayLabel.slice(1)}</h3>
        ${
            dayItems.length
                ? dayItems
                      .map(
                          (item) => `
                <div class="planning-day-item">
                    <strong>${formatHeure(item.time)}</strong>
                    <span>${item.patient?.full_name || "Patient"}</span>
                    <span class="badge ${classeStatut(item.status)}">${labelStatut(item.status)}</span>
                </div>
            `,
                      )
                      .join("")
                : '<div class="form-help">Aucun rendez-vous pour ce jour.</div>'
        }
    `;
}

function renderPlanning(items, weekOffset = 0) {
    const container = qs("#weeklyPlanning");
    if (!container) return;

    const weekDates = getDisplayedWeekDates(weekOffset);
    const weekDateKeys = weekDates.map((date) => toDateKey(date));
    if (
        !planningState.selectedDateKey ||
        !weekDateKeys.includes(planningState.selectedDateKey)
    ) {
        planningState.selectedDateKey = weekDateKeys[0] || null;
    }

    updatePlanningRange(weekDates);

    const dateInput = qs("[data-planning-date]");
    if (dateInput && planningState.selectedDateKey) {
        dateInput.value = planningState.selectedDateKey;
    }

    container.innerHTML = weekDates
        .map((date, index) => {
            const dateKey = toDateKey(date);
            const dayItems = items
                .filter((item) => item.date === dateKey)
                .sort((a, b) =>
                    String(a.time || "").localeCompare(String(b.time || "")),
                );
            const isSelected = planningState.selectedDateKey === dateKey;
            const isToday = toDateKey(new Date()) === dateKey;

            return `
            <button type="button" class="calendar-slot${isSelected ? " selected" : ""}${isToday ? " today" : ""}" data-date-key="${dateKey}">
                <h4>${PLANNING_DAY_LABELS[index]}</h4>
                <div class="calendar-day-date">${formatCalendarDayDate(date)}</div>
                ${dayItems.length ? dayItems.map((item) => `<div class="calendar-event">${formatHeure(item.time)} - ${item.patient?.full_name || ""}</div>`).join("") : '<div class="form-help">Aucun rendez-vous</div>'}
            </button>
        `;
        })
        .join("");

    qsa("[data-date-key]", container).forEach((slot) => {
        slot.addEventListener("click", () => {
            planningState.selectedDateKey = slot.dataset.dateKey || null;
            renderPlanning(planningState.items, planningState.weekOffset);
        });
    });

    const selectedDateObj = planningState.selectedDateKey
        ? new Date(`${planningState.selectedDateKey}T00:00:00`)
        : null;
    renderPlanningDayDetails(items, selectedDateObj);
}

function setupPlanningNavigation() {
    const prevBtn = qs("[data-planning-prev]");
    const nextBtn = qs("[data-planning-next]");
    const todayBtn = qs("[data-planning-today]");
    const dateInput = qs("[data-planning-date]");

    if (prevBtn) {
        prevBtn.addEventListener("click", () => {
            planningState.weekOffset -= 1;
            planningState.selectedDateKey = getDisplayedWeekDates(
                planningState.weekOffset,
            ).map((date) => toDateKey(date))[0];
            renderPlanning(planningState.items, planningState.weekOffset);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", () => {
            planningState.weekOffset += 1;
            planningState.selectedDateKey = getDisplayedWeekDates(
                planningState.weekOffset,
            ).map((date) => toDateKey(date))[0];
            renderPlanning(planningState.items, planningState.weekOffset);
        });
    }

    if (todayBtn) {
        todayBtn.addEventListener("click", () => {
            planningState.weekOffset = 0;
            planningState.selectedDateKey = toDateKey(new Date());
            renderPlanning(planningState.items, planningState.weekOffset);
        });
    }

    if (dateInput) {
        dateInput.addEventListener("change", () => {
            const value = dateInput.value;
            if (!value) return;
            const pickedDate = new Date(`${value}T00:00:00`);
            if (Number.isNaN(pickedDate.getTime())) return;

            planningState.weekOffset = getWeekOffsetFromDate(pickedDate);
            planningState.selectedDateKey = toDateKey(pickedDate);
            renderPlanning(planningState.items, planningState.weekOffset);
        });
    }
}

async function initAppointmentsPage() {
    if (qs("#appointmentsTableBody")) {
        const response = await chargerJSON(
            "/api/appointments/patient-list.php",
        );
        renderPatientAppointments(response.data || []);
    }

    if (qs("#doctorAppointmentsTableBody")) {
        const response = await chargerJSON("/api/appointments/doctor-list.php");
        renderDoctorAppointments(response.data || []);
    }

    if (qs("#weeklyPlanning")) {
        const response = await chargerJSON("/api/appointments/doctor-list.php");
        planningState.items = (response.data || []).filter(
            (item) => item.status !== "CANCELLED",
        );
        planningState.weekOffset = 0;
        planningState.selectedDateKey = toDateKey(new Date());
        setupPlanningNavigation();
        renderPlanning(planningState.items, planningState.weekOffset);
    }
}

document.addEventListener("DOMContentLoaded", initAppointmentsPage);
