# WCCF — West Nile Christian Community Fellowship

Official website for **West Nile Christian Community Fellowship (WCCF)**, a faith-based not-for-profit umbrella organization uniting over 70 member churches across Buganda, Busoga, and Bunyoro regions in Uganda.

## Tech Stack

- **Laravel 13** — PHP framework
- **Livewire 4** — Reactive UI components
- **Tailwind CSS 4** — Utility-first styling
- **Alpine.js** — Frontend interactivity
- **Flux UI** — Component library
- **Vite** — Build tool

## Features

- 14+ pages: Home, About, Programs, Impact, Stories, News, Events, Volunteer, Donate, Partner, Gallery, Annual Reports, Contact
- Brand identity with primary color `#4b012c`
- Typography: Cormorant Garamond (headings) + Lato (body)
- Responsive design with mobile off-canvas navigation
- Hero slider with auto-rotation (3s)
- Scroll-triggered fade-in animations
- Donation form with one-time/monthly options
- Masonry gallery with category filters
- Announcement bar with countdown/dismiss

## Development

```bash
# Install dependencies
composer install
npm install

# Build assets
npm run dev    # development
npm run build  # production

# Serve locally
php artisan serve
```

## License

The Laravel + Livewire starter kit is open-sourced software licensed under the MIT license.
