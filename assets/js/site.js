function initNavigation() {
  const toggle = document.querySelector("[data-menu-toggle]");
  const links = document.querySelector("[data-nav-links]");
  if (!toggle || !links) return;

  toggle.addEventListener("click", () => {
    const isOpen = links.classList.toggle("open");
    toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
  });
}

function eventCardMarkup(event) {
  const img = event.image || "assets/images/event-placeholder.jpg";
  const title = event.title || "Event details coming soon";
  const ticketUrl = event.ticketUrl || "https://www.eventbrite.com.au/o/defence-in-business-28209412233";
  return `
    <article class="card event-card">
      <img src="${img}" alt="${title}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='assets/images/event-placeholder.jpg';">
      <div class="card-body">
        <p class="eyebrow">${event.state || ""}</p>
        <h3>${title}</h3>
        <div class="event-meta">
          <span class="pill">${event.city || "City TBC"}</span>
          <span class="pill">${event.date || "Date TBC"}</span>
          <span class="pill">${event.venue || "Venue TBC"}</span>
        </div>
        <p>${event.summary || ""}</p>
        <div class="button-row">
          <a class="button primary" href="${ticketUrl}">Get tickets</a>
        </div>
      </div>
    </article>
  `;
}

function defaultEvent(stateKey) {
  const state = stateKey === "queensland" ? "Queensland" : "Victoria";
  const city = stateKey === "queensland" ? "Brisbane" : "Melbourne";
  const title = stateKey === "queensland"
    ? "Next Queensland event announced soon"
    : "Next Victoria event announced soon";
  return {
    state,
    city,
    title,
    date: "Date to be confirmed",
    venue: "Venue to be confirmed",
    summary: "Join Defence in Business for professional development and practical networking.",
    ticketUrl: "https://www.eventbrite.com.au/o/defence-in-business-28209412233",
    published: true,
  };
}

function fallbackEventImage(stateKey) {
  return stateKey === "queensland"
    ? "assets/uploads/events/qld-event.jpg"
    : "assets/uploads/events/vic-event.jpg";
}

async function fetchJsonWithTimeout(url, timeoutMs = 3500) {
  const controller = new AbortController();
  const timeoutId = setTimeout(() => controller.abort(), timeoutMs);
  try {
    const response = await fetch(url, { cache: "no-store", signal: controller.signal });
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }
    return await response.json();
  } finally {
    clearTimeout(timeoutId);
  }
}

async function loadEvents() {
  const root = document.querySelector("[data-events]");
  if (!root) return;

  const fallbackEvents = {
    queensland: defaultEvent("queensland"),
    victoria: defaultEvent("victoria"),
  };

  try {
    const events = await fetchJsonWithTimeout("data/events.json");
    const merged = {
      queensland: { ...fallbackEvents.queensland, ...(events.queensland || {}) },
      victoria: { ...fallbackEvents.victoria, ...(events.victoria || {}) },
    };

    merged.queensland.image = merged.queensland.image || fallbackEventImage("queensland");
    merged.victoria.image = merged.victoria.image || fallbackEventImage("victoria");

    root.innerHTML = [merged.queensland, merged.victoria]
      .filter((event) => event.published !== false)
      .map(eventCardMarkup)
      .join("");
  } catch (error) {
    fallbackEvents.queensland.image = fallbackEventImage("queensland");
    fallbackEvents.victoria.image = fallbackEventImage("victoria");
    root.innerHTML = [fallbackEvents.queensland, fallbackEvents.victoria]
      .map(eventCardMarkup)
      .join("");
  }
}

async function loadTestimonials() {
  const root = document.querySelector("[data-testimonials]");
  if (!root) return;

  try {
    const response = await fetch("data/testimonials.json", { cache: "no-store" });
    const testimonials = await response.json();
    root.innerHTML = testimonials
      .filter((item) => item.published !== false)
      .map((item) => `
        <article class="card quote">
          <div class="card-body">
            <blockquote>"${item.quote}"</blockquote>
            <cite>${item.name}${item.role ? `, ${item.role}` : ""}</cite>
          </div>
        </article>
      `)
      .join("");
  } catch (error) {
    root.innerHTML = "";
  }
}

initNavigation();
loadEvents();
loadTestimonials();
