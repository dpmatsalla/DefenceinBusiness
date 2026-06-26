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
      <img src="${img}" alt="${title}">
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

function imageExists(url) {
  return new Promise((resolve) => {
    const image = new Image();
    image.onload = () => resolve(true);
    image.onerror = () => resolve(false);
    image.src = `${url}?v=${Date.now()}`;
  });
}

async function resolveUploadedEventImage(stateKey, configuredImage) {
  const baseName = stateKey === "queensland" ? "qld-event" : "vic-event";
  const candidates = [];

  if (configuredImage) {
    candidates.push(configuredImage);
  }

  for (const ext of ["jpg", "jpeg", "png", "webp", "gif", "jfif"]) {
    candidates.push(`assets/uploads/events/${baseName}.${ext}`);
  }

  const seen = new Set();
  for (const candidate of candidates) {
    if (seen.has(candidate)) continue;
    seen.add(candidate);
    // Probe known filenames in uploads/events so homepage reflects uploaded images.
    if (await imageExists(candidate)) return candidate;
  }
  return "assets/images/event-placeholder.jpg";
}

async function loadEvents() {
  const root = document.querySelector("[data-events]");
  if (!root) return;

  const fallbackEvents = {
    queensland: defaultEvent("queensland"),
    victoria: defaultEvent("victoria"),
  };

  try {
    const response = await fetch("data/events.json", { cache: "no-store" });
    const events = response.ok ? await response.json() : fallbackEvents;
    const merged = {
      queensland: { ...fallbackEvents.queensland, ...(events.queensland || {}) },
      victoria: { ...fallbackEvents.victoria, ...(events.victoria || {}) },
    };

    merged.queensland.image = await resolveUploadedEventImage("queensland", merged.queensland.image);
    merged.victoria.image = await resolveUploadedEventImage("victoria", merged.victoria.image);

    root.innerHTML = [merged.queensland, merged.victoria]
      .filter((event) => event.published !== false)
      .map(eventCardMarkup)
      .join("");
  } catch (error) {
    fallbackEvents.queensland.image = await resolveUploadedEventImage("queensland");
    fallbackEvents.victoria.image = await resolveUploadedEventImage("victoria");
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
