async function loadAvailabilityRows() {
    const container = qs("#availabilityRows");
    if (!container) return;

    const doctorId = qs("#availabilityForm").dataset.doctorId;
    const response = await chargerJSON(
        `/api/availability/get.php?doctor_id=${encodeURIComponent(doctorId)}`,
    );
    const slots = response.data || [];
    const days = [
        ["MONDAY", "Lundi"],
        ["TUESDAY", "Mardi"],
        ["WEDNESDAY", "Mercredi"],
        ["THURSDAY", "Jeudi"],
        ["FRIDAY", "Vendredi"],
        ["SATURDAY", "Samedi"],
    ];

    container.innerHTML = days
        .map(([key, label]) => {
            const slot = slots.find((item) => item.day_of_week === key);
            return `
            <div class="card" style="margin-bottom:12px;">
                <div class="grid grid-4" style="align-items:end;">
                    <div>
                        <label class="form-label">Jour</label>
                        <input class="form-control" value="${label}" disabled>
                        <input type="hidden" name="day_of_week[]" value="${key}">
                        <input type="hidden" name="slot_id[]" value="${slot?.id || ""}">
                    </div>
                    <div>
                        <label class="form-label">Début</label>
                        <input class="form-control" name="start_time[]" type="time" value="${slot?.start_time?.slice(0, 5) || "08:00"}">
                    </div>
                    <div>
                        <label class="form-label">Fin</label>
                        <input class="form-control" name="end_time[]" type="time" value="${slot?.end_time?.slice(0, 5) || "17:00"}">
                    </div>
                    <div>
                        <label class="form-label">Actif</label>
                        <select class="form-select" name="is_active[]">
                            <option value="true" ${slot?.is_active !== false ? "selected" : ""}>Oui</option>
                            <option value="false" ${slot?.is_active === false ? "selected" : ""}>Non</option>
                        </select>
                    </div>
                </div>
            </div>
        `;
        })
        .join("");
}

async function saveAvailability(event) {
    event.preventDefault();
    const form = event.currentTarget;
    const doctorId = form.dataset.doctorId;
    const data = new FormData(form);
    const days = data.getAll("day_of_week[]");
    const slots = days.map((day, index) => ({
        doctor_id: doctorId,
        day_of_week: day,
        start_time: data.getAll("start_time[]")[index],
        end_time: data.getAll("end_time[]")[index],
        is_active: data.getAll("is_active[]")[index],
        id: data.getAll("slot_id[]")[index],
    }));

    for (const slot of slots) {
        const response = await envoyerDonnees(
            "/api/availability/save.php",
            slot,
        );
        if (!response.success) {
            afficherAlerte(
                response.error || "Erreur pendant la sauvegarde",
                "error",
            );
            return;
        }
    }

    afficherAlerte("Disponibilités enregistrées", "success");
}

document.addEventListener("DOMContentLoaded", () => {
    if (qs("#availabilityRows")) {
        loadAvailabilityRows();
        qs("#availabilityForm").addEventListener("submit", saveAvailability);
    }
});
