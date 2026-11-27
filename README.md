# Leo AI 🎮🤖

**A game net management system, with a long-term vision of becoming a community for teenagers to learn about AI.**

[فارسی](README.fa.md)

Leo AI is an open-source project built on Laravel. Today it is a complete management system for game nets (gaming cafés): devices, time-based rentals, payments and reports. Its long-term goal is to turn the game net from "a place to play" into a "digital neighborhood" for teenagers, where kids learn about AI alongside gaming, talk about it, and learn to use it consciously and safely.

> **Project status:** the game net management part is **ready to use**. The community and AI-education features in the [roadmap](#roadmap) are **planned** and **not yet implemented**.

---

## Why this project matters

### 1. Teenagers already live with AI
AI is part of teenagers' daily lives through chatbots, image filters, video recommendations and study tools. Most of them use it out of curiosity and by copying friends, without proper guidance. The biggest risk is AI illiteracy: trusting answers blindly, sharing personal information, and not knowing that a language model can be wrong.

### 2. The game net is already a "third place"
Teenagers gather in game nets naturally. Formal education often fails to attract them, but a place they chose themselves, with familiar rules and culture, is a strong setting for informal learning. Instead of bringing teenagers to education, we bring education to where they already are.

### 3. Games are a natural entry point to AI
Games are full of AI concepts: enemy behavior, pathfinding, level generation, game balancing. A teenager who loves games can ask "how does this work?" right there, and that question is the doorway to learning.

### 4. What the ecosystem gains
- **Teenagers:** hands-on, low-cost learning and growing technical confidence.
- **Game net owners:** a distinctive offering, more loyal customers, and a positive image in the neighborhood, especially among families.
- **Families and schools:** a partner that supports a culture of responsible technology use.
- **Developers:** a real, practical open-source project with readable, extensible code to contribute to.

---

## Current features (usable now)

| Feature | Description |
|---|---|
| Categories and devices | Define categories such as PS5 and Xbox with hourly rates and their devices |
| Rentals | Start and stop rentals; cost is calculated automatically per started minute |
| Payments | Full or partial payments, with outstanding balances shown |
| Reports | Date-range reports by category and today's income |
| UI | Persian right-to-left page using Ajax and JSON responses |

**Stack:** PHP 8.2+, Laravel, SQLite (default) or MySQL/MariaDB, plain JavaScript (no front-end dependencies).

---

## Roadmap

> Everything in this section is planned and **not yet built**. Priorities will shift based on feedback from game nets and families.

### Phase 1: A safe foundation
- [ ] Operator and admin login with separate roles
- [ ] Customer profiles with **minimal data** (nicknames instead of real names)
- [ ] Parental consent for users under 18
- [ ] Backups and data export

### Phase 2: AI education in the game net
- [ ] "Learning station": a free or discounted device or time slot for educational activities
- [ ] Short missions (10–20 minutes), e.g. "fact-check this AI answer" or "write a better prompt"
- [ ] Weekly workshops with volunteer mentors
- [ ] Participation badges that reward curiosity, not unhealthy competition

### Phase 3: Community
- [ ] Event and workshop noticeboard
- [ ] Showcase of kids' projects (with their own and their parents' permission)
- [ ] Connections between multiple game nets for joint events
- [ ] Mentor dashboard showing participation without tracking individuals

### Phase 4: Growth
- [ ] Open, translatable educational content pack
- [ ] Public API for plugins
- [ ] Setup guide for other game nets

---

## Design and safety principles

Because the audience is teenagers, every new feature follows these principles:

1. **Minimal data.** Only what is necessary is collected. No photos, addresses or private phone numbers unless truly needed.
2. **Parental consent.** Participation under 18 happens with the family's knowledge and consent.
3. **No public rankings with real names.** Public display uses nicknames only, and only with the user's permission.
4. **Supervised AI.** Any AI tool offered to kids must have content filtering and human oversight.
5. **Learning, not marketing.** Educational content must not contain hidden advertising or push purchases.
6. **Transparency.** Kids and parents should know what data is stored and why.
7. **Not legal advice.** This software does not replace legal or professional advice. Game nets must check their local child-protection and data-protection laws themselves.

---

## Installation

Requirements: PHP 8.2 or later and Composer.

```bash
git clone https://github.com/aminasefi94/leo-Ai.git
cd leo-Ai
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open http://127.0.0.1:8000.

On Windows, the `zip`, `pdo_sqlite` and `sqlite3` extensions must be enabled in `php.ini`.

### Using MySQL/MariaDB
Set `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`, then run `php artisan migrate:fresh --seed`.

---

## API

| Method | Path | Purpose |
|---|---|---|
| GET | `/api/state` | Whole screen state |
| GET | `/api/report?from&to` | Report |
| POST / PATCH / DELETE | `/api/categories[/{id}]` | Categories |
| POST / DELETE | `/api/devices[/{id}]` | Devices |
| POST | `/api/rentals` | Start a rental |
| POST | `/api/rentals/{id}/stop` | Stop a rental |
| POST | `/api/rentals/{id}/payments` | Record a payment |

---

## Contributing

Contributions are welcome: code, design, educational content and translations.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`
3. Commit and push your changes.
4. Open a Pull Request describing what you changed and why.

Open an Issue for ideas and suggestions. If you are a mentor, teacher or game net owner, your experience is especially valuable for setting priorities.

---

## Contact

For questions, partnerships or feedback, email **[aminasefi94@gmail.com](mailto:aminasefi94@gmail.com)** or open an Issue on this repository.

## Acknowledgements

The original idea for a game net management system was inspired by [GameNetSystemPHP](https://github.com/BaseMax/GameNetSystemPHP) by Max Base. Leo AI is a fresh implementation built with Laravel.

## License

Released under the **GPL-3.0** license.
