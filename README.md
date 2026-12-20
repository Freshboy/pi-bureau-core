 # PI Bureau Core — WordPress Plugin

Custom WordPress functionality for **Property Investors Bureau / Property Investors Awards**, built locally with MAMP, VS Code and Git.

## Features

### 1. Events Custom Post Type (`pi-events.php`)
- Registers a `pib_event` custom post type
- Admin meta box for **Date**, **City** and **Ticket Price (£)** with nonce verification and sanitisation
- `[pib_events]` shortcode renders a responsive navy/gold card grid (`#0B132B` / `#1C1F26` / `#D4AF37`) with Date, City, Price and a "Reserve Seat" button

### 2. Awards Nomination Form (`pi-awards.php`)
- Registers a non-public `pib_nomination` custom post type with an admin **Nominations** menu for review/judging
- `[pib_nomination_form]` shortcode renders a front-end nomination form (Nominee, Category, Company, Email, Reason)
- On submit: validates with nonce, sanitises input and creates a **Pending** nomination via `wp_insert_post()` with meta fields
- Admin meta box displays all nomination details for review

## Installation
1. Copy the `pi-bureau-core` folder to `wp-content/plugins/`
2. In WordPress admin → **Plugins** → activate **PI Bureau Core**
3. Add `[pib_events]` or `[pib_nomination_form]` to any page

## Development Workflow
- Local environment: MAMP (Apache + MySQL + PHP 7.4)
- Editor: VS Code
- Git + GitHub with feature branches and Pull Requests

## Roadmap
- Member / directory custom post type + search
- Judging / scoring workflow for nominations
- Ticketing pages and third-party API integrations
