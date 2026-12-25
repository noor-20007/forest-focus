# Forest Focus

Forest Focus is a Laravel web application that turns focus sessions into a growing virtual forest. Each completed session plants a tree, and over time the forest becomes a visual record of consistency and productivity.

## Project Idea

The app pairs a countdown timer with an illustrated tree that grows in stages as the session progresses. Leaving the page during an active session can wilt the tree, while completed sessions are stored and reflected in live statistics, a planted-trees gallery, a 7-day activity chart, and session history.

## Technologies Used

- **Laravel** - Backend framework and REST API
- **MySQL** - Data storage
- **Blade Templates** - Server-rendered view
- **Vite** - Asset bundling
- **Vanilla CSS / JavaScript** - Design system, SVG animations, and timer logic
- **Web Audio API** - Optional forest ambience and completion chime

## Features

- Customizable focus timer with presets (15, 25, 45, 60 minutes) and custom durations (1-180 minutes)
- Animated SVG scene where the tree grows from seed to full bloom in sync with the timer
- Focus guard that detects leaving the page and marks the session as incomplete
- Dark and light themes with persisted user preference
- Live statistics: trees today, current streak, weekly trees, and total focus minutes
- Planted-tree gallery, 7-day activity chart, and history filtered by day, week, month, or year
- Toast notifications, completion celebration, keyboard shortcuts (`Space` to start/pause, `R` to reset), and optional ambient sound
- Responsive layout with accessible SVG icons and reduced-motion support

## Run Locally

```bash
# Clone the repository
git clone https://github.com/noor-20007/forest-focus.git
cd forest-focus

# Install PHP and Node dependencies
composer install
npm install

# Set up the environment
cp .env.example .env
php artisan key:generate

# Configure DB_DATABASE, DB_USERNAME, and DB_PASSWORD in .env, then run migrations
php artisan migrate

# Build CSS and JavaScript assets
npm run build

# Start the development server
php artisan serve
```

Open the URL printed by Artisan (by default `http://127.0.0.1:8000`).

For frontend development with hot reload, run `npm run dev` alongside `php artisan serve`.

## API Endpoints

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/dashboard/stats` | Tree counts, streak, total focus minutes, and last session |
| `GET` | `/sessions?period=day\|week\|month\|year` | Successful sessions and totals for the selected period |
| `POST` | `/sessions` | Store a session (`duration`, `success`) and update the streak |

## Project Structure

- `resources/views/forest-focus.blade.php` - Page markup, SVG icon sprite, and illustrated scene
- `resources/css/forest-focus.css` - Theme tokens, dark/light palettes, and animations
- `resources/js/forest-focus.js` - Timer, growth logic, audio, charts, and API integration
- `app/Http/Controllers/` - `DashboardController` and `FocusSessionController`
- `database/migrations/` - Schema for sessions, streaks, and guest sessions
