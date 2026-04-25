// Carousel des médecins pour la page d'accueil.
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

async function loadHomeDoctorsCarousel() {
    const track = qs("[data-doctor-carousel-track]");
    const prevButton = qs("[data-carousel-prev]");
    const nextButton = qs("[data-carousel-next]");

    if (!track || !prevButton || !nextButton) return;

    const response = await chargerJSON("/api/doctors/list.php");
    const doctors = response.data || [];

    if (!doctors.length) {
        track.innerHTML =
            '<div class="card">Aucun médecin actif pour le moment.</div>';
        return;
    }

    track.innerHTML = doctors
        .map((doctor) => {
            const fullName = escapeHtml(doctor.full_name || "");
            const specialty = escapeHtml(
                doctor.specialty || "Médecin généraliste",
            );
            const ratingValue = Number(doctor.rating) || 0;
            const experience = Number(doctor.experience) || 0;

            return `
        <article class="card doctor-home-card">
            <div class="doctor-card-top">
                ${renderAvatarMarkup(doctor.full_name, doctor.avatar_url)}
                <div class="doctor-card-copy">
                    <h3 class="doctor-card-title">${fullName}</h3>
                    <div class="badge primary doctor-spec-badge">${specialty}</div>
                </div>
            </div>

            <div class="doctor-meta-row">
                <span class="doctor-exp">Expérience: ${experience} ans</span>
                <span class="doctor-rating-badge">⭐ ${ratingValue.toFixed(1)}</span>
            </div>

            <div class="doctor-home-rating">${renderRatingStars(doctor.rating)}</div>
            <div class="doctor-home-actions">
                <a class="btn btn-primary btn-sm" href="/login.php">Réserver</a>
                <a class="btn btn-outline btn-sm" href="/doctor-details.php?id=${encodeURIComponent(doctor.id || "")}">Voir le profil</a>
            </div>
        </article>
    `;
        })
        .join("");

    const scrollAmount = () => Math.max(track.clientWidth * 0.9, 320);

    prevButton.addEventListener("click", () => {
        track.scrollBy({ left: -scrollAmount(), behavior: "smooth" });
    });

    nextButton.addEventListener("click", () => {
        track.scrollBy({ left: scrollAmount(), behavior: "smooth" });
    });
}

document.addEventListener("DOMContentLoaded", () => {
    loadHomeDoctorsCarousel();
});
