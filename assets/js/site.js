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

async function loadEvents() {
  const root = document.querySelector("[data-events]");
  if (!root) return;

  try {
    const response = await fetch("data/events.json", { cache: "no-store" });
    const events = await response.json();
    root.innerHTML = [events.queensland, events.victoria]
      .filter((event) => event && event.published !== false)
      .map(eventCardMarkup)
      .join("");
  } catch (error) {
    root.innerHTML = `<div class="notice">Event details are being updated. Please check Eventbrite for the latest DiB events.</div>`;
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
