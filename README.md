# Patchwork (`/patchwork/`) — Real-Time Emotional Resonance Tracking

**Patchwork** is an open-source, real-time audience sentiment tracking tool (&ldquo;the Worm&rdquo;) built by [TheScovells](https://scovell.xyz/). Using a no-look mobile thumb lever, rehearsal audiences score a live pitch second-by-second while hosts watch the live engagement curve, drop slide markers, and review post-pitch analytics.

> **The Unscrapable Insight:** After a pitch rehearsal, people only remember the opening and the ending—and polite feedback hides the exact 90 seconds where you lost the room. A no-look thumb lever captures honest, second-by-second resonance without taking anyone's eyes off the presenter.

- **Live App:** [scovell.xyz/patchwork](https://scovell.xyz/patchwork/)
- **All Tools:** [scovell.xyz/tools-database](https://scovell.xyz/tools-database/)
- **Source Code License:** GPL 3.0
- **Written & Visual Content License:** CC BY-SA 4.0

---

## Key Features

- **No-Look Mobile Lever (`lever.php`):** Full-screen vertical gesture area logging 0–100 sentiment at 1Hz with peripheral background color feedback.
- **Live Admin Worm Dashboard (`pitch_admin.php`):** Real-time Chart.js engagement curve, active viewer counter, kill-threshold indicator, and live Slide/Moment Markers.
- **Reflective 1–5 Star Verdict (`rate.php`):** Automatic post-pitch rating screen when the host concludes the session.
- **Post-Pitch Analysis (`analysis.php`):** Review concluded pitches with overlaid markers and peak/trough breakdowns.
- **Passwordless Magic Links & Strict Isolation:** `patchwork_session` cookie strictly scoped to `/patchwork/`.

---

## Self-Hosting & Deployment

- **Requirements:** PHP 8.1+ (`pdo_mysql`) and MySQL 8.0+ / MariaDB 10.4+.
- **Database Setup:** Execute `table_definitions.sql` to create the 5 `pitcher_*` tables.
- **Configuration:**
  - Inside `scovell.xyz`, `includes/db_connect.php` automatically loads `../../api/db-config.php`.
  - For standalone hosting, copy `config.example.php` to `config.local.php` and define `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
