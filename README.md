# Smart Travel Planner (LINGO) — Technical Architecture & File Reference Guide 🌍✈️

Welcome to the comprehensive technical documentation for the **Smart Travel Planner (LINGO)**. This guide provides a detailed analysis of every file, model, controller, middleware, route, migration, database seeder, and API integration within the application. 

LINGO is a premium, modern, and interactive travel planning platform built on **Laravel 12**, utilizing **SQLite** for data persistence, **Tailwind CSS** for layout, **AlpineJS** for frontend micro-interactions, and **Vite** for asset bundling. It features multi-language capabilities (including full RTL Arabic support), customizable day-by-day itineraries, weather simulation, and interactive maps.

---

## 🏛️ System Architecture Overview

The application follows the classic Model-View-Controller (MVC) architecture standard to Laravel. Below is a conceptual view of how the key layers interact:

```mermaid
graph TD
    User([User Browser]) -->|HTTP Requests| Router[Laravel Router: routes/web.php & auth.php]
    Router -->|Middleware: SetLocale, Auth, Admin| Controllers[Controllers: App/Http/Controllers]
    Controllers -->|Queries & Updates| Models[Eloquent Models: App/Models]
    Models -->|SQLite Data| Database[(Database: database.sqlite)]
    Controllers -->|Passes Data| Views[Blade Views: resources/views]
    Views -->|AlpineJS / Leaflet / Google Maps API| User
```

---

## 🔗 External Integrations & APIs

The platform leverages several APIs and integration schemas to deliver a premium user experience:

1. **Mapping APIs (Google Maps & Leaflet)**:
   - Used to display dynamic interactive maps. In `voyage/show.blade.php` and `community/show.blade.php`, coordinates (latitude & longitude) of selected places (`lieux`) are plotted dynamically on a map.
   - Markers are connected with a routing polyline to guide the traveler visually through their day.
   - **Google Maps API Key**: Configured in `.env` under `GOOGLE_MAPS_API_KEY`.
2. **Dynamic Imagery (Unsplash API)**:
   - If a place or activity has no custom database-stored `image_url`, the system uses `images.unsplash.com` fallback URLs or queries categorized images dynamically to guarantee a rich visual UI.
3. **Reservation & Deep-Linking Integrations**:
   - **Hotels**: Dynamically deep-linked to **Booking.com** search routes targeting the specific destination and budget class.
   - **Restaurants & Cafés**: Deep-linked to **TripAdvisor** search parameters for quick reservations.
4. **Simulated Weather API**:
   - Implemented within `ProgrammeController.php` (simulated via an algorithmic cycle based on the travel dates and length). It outputs tailored weather alerts, icons (☀️, ⛅, 🌦️, 🌤️), and temperatures mapped precisely per day.
5. **Internationalization & Translation Columns**:
   - Supports French (LTR) and Arabic (RTL). Columns like `nom_ar`, `description_ar`, and `destination_ar` in `lieux` and `activites` tables act as translation backups. When the locale is Arabic, model accessors dynamically switch out text contents.

---

## 📁 Detailed Directory & File Reference

Here is a file-by-file breakdown of the core directories in LINGO:

### 1. Eloquent Models (`app/Models/`)

Models define the structure, properties, and relationships of the business logic entities:

* **[User.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/User.php)**:
  - **Purpose**: Manages authenticated accounts, passwords, and Role-Based Access Control (RBAC).
  - **Columns**: `name`, `email`, `password`, `role` (can be `admin`, `user`, or `blocked`).
  - **Relationships**:
    - `voyages()`: One-to-many relationship with `Voyage`.
    - `comments()`: One-to-many relationship with `Comment`.
    - `notifications_custom()`: One-to-many relationship with custom user alerts.
  - **Helpers**: `isAdmin()` returns true if the user's role is `admin`.
* **[Voyage.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/Voyage.php)**:
  - **Purpose**: Represents a user's planned trip.
  - **Columns**: `user_id`, `destination`, `budget`, `nombre_jours`, `type_voyage` (loisir, aventure, etc.), `date_debut`, `date_fin`, `is_shared` (community public toggle), `share_note`.
  - **Relationships**:
    - `user()`: Belongs to `User`.
    - `programmeVisite()`: One-to-one relationship with `ProgrammeVisite`.
    - `comments()`: One-to-many relationship with `Comment`.
  - **Helpers**:
    - `getDateJour(int $numeroJour)`: Dynamically calculates the exact calendar date of any given day of the trip.
    - `scopePartage()`: Filters trips that are shared publicly in the community feed.
* **[Lieu.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/Lieu.php)**:
  - **Purpose**: Holds tourist locations, hotels, and restaurants.
  - **Columns**: `nom`, `categorie` (touristique, restaurant, musee, loisir), `description`, `prix`, `latitude`, `longitude`, `horaire_ouverture`, `horaire_fermeture`, `destination`, `est_actif`, `image_url`, `site_web`, `phone`, `adresse` + Arabic translation columns (`nom_ar`, `description_ar`, `destination_ar`).
  - **Accessors (Multilingual Switches)**:
    - `getNomAttribute()`, `getDescriptionAttribute()`, `getDestinationAttribute()` automatically return the Arabic text if the current application locale is `ar` and the Arabic content column is populated.
  - **Relationships**:
    - `jours()`: Belongs-to-many relationship with `Jour` through pivot table `jour_lieu`.
  - **Scopes**: `scopeActif()`, `scopeDestination()`, `scopeBudget()`, `scopeCategorie()`.
* **[Activite.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/Activite.php)**:
  - **Purpose**: Defines curated leisure activities, sports, and experiences separate from physical sites.
  - **Columns**: `nom`, `type` (culturel, sport, detente), `prix`, `horaire`, `description`, `destination`, `latitude`, `longitude`, `est_actif` + Arabic translation columns.
  - **Accessors**: Handles translation dynamic swaps identical to `Lieu`.
  - **Scopes**: `scopeActif()`, `scopeDestination()`, `scopeBudget()`, `scopeType()`.
* **[Jour.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/Jour.php)**:
  - **Purpose**: Represents a specific day inside a trip itinerary.
  - **Columns**: `programme_visite_id`, `numero_jour`.
  - **Relationships**:
    - `programmeVisite()`: Belongs to `ProgrammeVisite`.
    - `lieux()`: Belongs-to-many relationship with `Lieu` ordered by pivot `ordre`.
  - **Helpers**:
    - `addLieu(Lieu $lieu)`: Attaches a place to this day, automatically calculating the sequential `ordre` index.
    - `removeLieu(Lieu $lieu)`: Detaches a place from this day.
    - `getPrixTotal()`: Returns the cumulative price of all scheduled items on this day.
* **[ProgrammeVisite.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/ProgrammeVisite.php)**:
  - **Purpose**: Binds a generated itinerary (days and scheduled places) to a `Voyage`.
  - **Columns**: `voyage_id`, `est_modifie` (flagged true if the user customized it).
  - **Relationships**:
    - `voyage()`: Belongs to `Voyage`.
    - `jours()`: One-to-many with `Jour` ordered chronologically.
  - **Helpers**:
    - `getTousLesLieux()`: Flattens all days to return a collection of all unique places included in the trip.
* **[NotificationCustom.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/NotificationCustom.php)**:
  - **Purpose**: Lightweight custom in-app notifications. Used to alert users if an administrator deletes a location that was scheduled inside their active trips.
  - **Columns**: `user_id`, `message`, `est_lue`.
  - **Helpers**:
    - `scopeNonLue()`: Queries unread alerts.
    - `envoyerA(int $userId, string $message)`: Static shortcut creator.
* **[Comment.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Models/Comment.php)**:
  - **Purpose**: Handles user comments on shared community plans. Supports threaded comments (hierarchical replies).
  - **Columns**: `user_id`, `voyage_id`, `content`, `parent_id` (points back to parent comment for sub-replies).
  - **Relationships**:
    - `user()`, `voyage()`, `parent()`: Standard belongsTo relations.
    - `replies()`: One-to-many referencing sub-comments ordered oldest to newest.

---

### 2. HTTP Controllers (`app/Http/Controllers/`)

Controllers process incoming requests, fetch appropriate Eloquent models, and render the user interface.

#### Standard User Space:
* **[VoyageController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/VoyageController.php)**:
  - `create()`: Displays the premium step-by-step trip configuration wizard.
  - `store()`: Validates inputs, parses the start/end date, assigns to `auth()->id()`, creates a `Voyage` record, and redirects.
  - `show()`: Displays the trip interface. If an itinerary has been generated, it loads the programme, weather simulator data, and maps. If not, it exposes a place selection form where users can construct their plans.
  - `index()`: Lists all trips created by the logged-in user.
  - `destroy()`: Safeguards user permission (aborting 403 on non-owners) and deletes the voyage.
* **[ProgrammeController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/ProgrammeController.php)**:
  - `generer()`: Automates the itinerary creation. It deletes any old schedules, constructs a new `ProgrammeVisite`, slices the selected array of places (`lieux_ids`), distributes them evenly across the trip's duration, and categorizes their schedules chronologically (`matin`, `midi`, `apres-midi`, `soir`) to prevent clashes.
  - `ajouterLieu()` / `supprimerLieu()`: AJAX-ready API endpoints that dynamically add or drop location records from specific days.
  - `modifierLieu()`: Swaps out one place for another on a particular day.
  - `getMeteoData()`: Algorithmic generator outputting temperature arrays mapped by calendar day indexes.
* **[CommunityController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/CommunityController.php)**:
  - `index()`: Queries public, shared trips using the `partage` scope and paginates them for the "Inspirations" community feed.
  - `share()`: Toggles a voyage's privacy settings. Attaches a custom note and the timestamp if toggled public.
  - `show()`: Generates a read-only viewer for public inspiration trips so non-owners can explore, read comments, and review user itineraries.
* **[CommentController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/CommentController.php)**:
  - `store()`: Validates and saves comment entries and threaded replies (`parent_id`) for public community pages.
* **[NotificationController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/NotificationController.php)**:
  - `index()`: Displays custom notifications feed for the active user.
  - `marquerLue()`: Marks alerts as read and redirects back.
* **[UserDashboardController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/UserDashboardController.php)**:
  - `index()`: Renders the central user dashboard. Calculates analytical stats (total trips, days traveled, unique destinations, shared count), collects recent user activity logs, and serves unread notification badges.
* **[ProfileController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/ProfileController.php)**:
  - Handles profile editing, updating email (resetting validation if changed), and secure account deletion.
* **[LieuController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/LieuController.php)**:
  - Filters active, searchable places by region, budget ceiling, and category with paginated results.
* **[ActiviteController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/ActiviteController.php)**:
  - Lists and shows detailed pages for activities with active scope filtering.

#### Admin Control Space (`app/Http/Controllers/Admin/`):
* **[AdminController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/Admin/AdminController.php)**:
  - Renders the global admin dashboard displaying stats (users, destinations, trips, and flagged inactive places) and highlights recent sign-ups and newly generated trips.
* **[AdminLieuController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/Admin/AdminLieuController.php)**:
  - Implements complete CRUD management for places.
  - **Special Feature**: On `destroy()`, it uses `notifierUtilisateurs()` to identify every user who has scheduled the location in their active itineraries, triggers a customized `NotificationCustom` database entry alerting them of the drop, and automatically removes the item from all plans.
  - `toggle()`: Instantly activates or deactivates locations from user searches.
* **[AdminActiviteController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/Admin/AdminActiviteController.php)**:
  - Implements standard CRUD operations for curated activities.
* **[AdminUserController.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Controllers/Admin/AdminUserController.php)**:
  - Displays registered standard users.
  - `block()`: Toggles standard user status to `blocked` or returns them back to `user`. Blocked users are instantly logged out and rejected by safety middleware.

#### Authentication Flow (`app/Http/Controllers/Auth/`):
- Features automated Breeze controllers: `AuthenticatedSessionController.php` (sessions), `RegisteredUserController.php` (new users), `VerifyEmailController.php` (validations), `PasswordController.php` (updates), and others handling password recovery workflows.

---

### 3. Safety & Custom Middleware (`app/Http/Middleware/`)

* **[AdminMiddleware.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Middleware/AdminMiddleware.php)**:
  - Blocks unauthenticated traffic.
  - Intercepts requests from users with the `blocked` role, logging them out and rendering a 403 authorization error page.
  - Verifies if the account is an administrator (`isAdmin()`); otherwise blocks access with a 403 error.
* **[SetLocale.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/app/Http/Middleware/SetLocale.php)**:
  - Runs on every incoming web request. Checks the user's active session for a `locale` value and configures Laravel's core translator (`App::setLocale()`) accordingly, switching translation files and text directions.

---

### 4. Routing Architecture (`routes/`)

* **[web.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/routes/web.php)**:
  - Defines public pages (`/`, `/blog`, `/contact`).
  - Sets up the `/lang/{locale}` route, storing locale states inside sessions to enable instant language toggles.
  - Wraps all standard logged-in routes inside an `auth` middleware group. Offers a smart fallback route for `/dashboard` that automatically routes admins to their dashboard and users to their dashboard.
  - Wraps administrative routes under an `/admin` prefix and protects them using `auth` and `admin` middleware.
* **[auth.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/routes/auth.php)**:
  - Sets up register, login, password recovery, and logout endpoints.
* **[console.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/routes/console.php)**:
  - Contains command definitions, including standard helper tasks.

---

### 5. Database Schema & Seeders (`database/`)

#### Active Migrations:
- `create_users_table`: Creates standard accounts with `role` default constraints.
- `create_voyages_table`: Stores trip criteria. Includes dates, budgets, and public community shares.
- `create_lieux_table`: Places structure containing geographic latitude, longitude, custom category labels, and details.
- `create_activites_table`: Activities list.
- `create_programme_visites_table` / `create_jours_table`: Itinerary builders mapping scheduled voyages to numeric days.
- `create_jour_lieu_table`: The pivot mapping places to specific days, containing an `ordre` column and a time of day slot (`creneau`).
- `create_notifications_custom_table`: Holds custom user alerts.
- `create_comments_table`: Stores comments and replies.
- `add_arabic_columns_to_content_tables`: Inserts `nom_ar`, `description_ar`, and `destination_ar` columns into `lieux` and `activites` for dynamic RTL translation supports.

#### Core Database Seeders:
* **[DatabaseSeeder.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/database/seeders/DatabaseSeeder.php)**: Calls seeders sequentially.
* **[UserSeeder.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/database/seeders/UserSeeder.php)**:
  - Admin account: `admin@gmail.com` (password: `admin1234`).
  - Standard user account: `user@gmail.com` (password: `user1234`).
* **[LieuSeeder.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/database/seeders/LieuSeeder.php)**:
  - Populates a high-quality global destination catalog targeting **Paris**, **Tokyo**, **Dubai**, and **Marrakech**.
  - Populates geographic coordinates, budget prices, operating hours, and localized French and Arabic translations.
* **[ActiviteSeeder.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/database/seeders/ActiviteSeeder.php)**:
  - Seeds outdoor and cultural activities (e.g. Seine Cruise, Desert Safari, Marrakech Balloon Rides).

---

### 6. Templates & Frontend Assets (`resources/`)

#### Core Layouts (`layouts/`):
* **[app.blade.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/resources/views/layouts/app.blade.php)**:
  - The base HTML shell. Sets the global design token styles, typography, and page headers.
  - Implements the main responsive navbar, notification dropdowns, language switches, and footer.
  - Configures RTL direction changes dynamically: `dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"`.
* **[dashboard.blade.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/resources/views/layouts/dashboard.blade.php)**:
  - The user dashboard layout. Adds a sidebar with links to trips, profile settings, and the community feed.
* **[admin.blade.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/resources/views/layouts/admin.blade.php)**:
  - Admin panel sidebar layout containing links to manage standard accounts, active places, and activities.
* **[guest.blade.php](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/resources/views/layouts/guest.blade.php)**:
  - Base layout for auth pages (login, registration).

#### Views:
- **`welcome.blade.php`**: Premium homepage with landing sections, glassmorphism overlays, call-to-actions, and scroll animations.
- **`dashboard.blade.php`**: The personal dashboard with analytical charts, trip cards, and trip history.
- **`voyage/create.blade.php`**: An interactive multistep trip wizard using AlpineJS.
- **`voyage/show.blade.php`**: The primary planning hub. Houses the interactive map, daily itinerary timeline, weather cards, customization mode (custom place additions/deletions), and Booking/TripAdvisor reservation links.
- **`community/index.blade.php`**: A modern grid of shared community travel inspiration plans.
- **`community/show.blade.php`**: A read-only itinerary detail page for shared plans, complete with a comment system and nesting replies.
- **`pages/blog.blade.php`** / **`pages/contact.blade.php`**: Clean, functional static pages.

---

### 7. Configurations & Build Setups

* **[composer.json](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/composer.json)** / **[composer.lock](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/composer.lock)**: Manages PHP dependencies, specifying PHP 8.2+ and Laravel 12.0 core frameworks.
* **[package.json](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/package.json)**: Bundles node dependencies, setting up `@tailwindcss/vite` and `AlpineJS`.
* **[vite.config.js](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/vite.config.js)**: Configures Laravel's hot-reload server tracking changes across `app.css` and `app.js`.
* **[tailwind.config.js](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/tailwind.config.js)**: Holds layout grid extensions.
* **[lang/ar.json](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/lang/ar.json)** / **[lang/fr.json](file:///c:/Users/hp/Documents/Desktop/smart-travel-planner/lang/fr.json)**: Contains translation keys for buttons, nav labels, dashboard items, and headings.

---

## ⚡ Setup & Launch Instructions

To launch the project locally:

1. **Clone & Install Dependencies**:
   ```bash
   composer install
   npm install
   ```
2. **Configure Environment File**:
   Copy `.env.example` to `.env` and set up database variables and API keys:
   ```env
   DB_CONNECTION=sqlite
   GOOGLE_MAPS_API_KEY=your_key_here
   ```
3. **Run Migrations & Seed Database**:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. **Compile Assets & Run the Development Servers**:
   ```bash
   npm run dev
   # In another terminal window:
   php artisan serve
   ```
5. **Access Credentials**:
   - **Admin Access**: Log in with `admin@gmail.com` / `admin1234`.
   - **User Access**: Log in with `user@gmail.com` / `user1234`.
