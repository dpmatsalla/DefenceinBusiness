# Defence in Business new website

## Local preview

Most public pages can be opened directly in a browser:

- `index.html`
- `about.html`
- `committee.html`
- `privacy.html`

The gallery page and admin/form handlers require PHP:

- `events.php`
- `contact.php`
- `signup.php`
- `unsubscribe.php`
- `admin/`

## Admin

- URL: `admin/login.php`

Use Admin to replace event titles, dates, venues, Eventbrite links, event images and testimonials.

## Gallery

The previous-events page scans:

`assets/uploads/gallery/`

Any uploaded `.jpg`, `.jpeg`, `.png`, `.gif`, `.webp` or `.jfif` images appear automatically.

## Event images

The homepage upcoming event cards read event images from:

`assets/uploads/events/`

Admin uploads are stored as `qld-event.*` and `vic-event.*`.

## Deployment note

If production admins update content through `admin/`, keep these server folders/files as source of truth:

- `data/`
- `assets/uploads/`

Avoid overwriting them during deploys unless you intentionally want to replace live CMS content.
