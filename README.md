# Inboxdrop

Inboxdrop catches a raw phrase before it is sorted, then marks it processed or left raw.

![List of Quick Capture Tasks records in Inboxdrop](docs/screenshots/list.svg)

![New Inbox form in Inboxdrop](docs/screenshots/form.svg)

![Pocket view of Inboxdrop](docs/screenshots/pocket.svg)

Inboxdrop is the Quick Capture Tasks for a person in Porto. The only working list in the admin is **Inbox**. Records live in `capture_notes`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Inboxdrop when they need raw phrase written down before the day moves on. Inboxdrop catches a raw phrase before it is sorted, then marks it processed or left raw. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Inbox, and add a row. Each row is one quick capture tasks entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Inboxdrop screens, not a shared mock. The list shows saved rows. The form shows a new inbox entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Raw phrase, Source, Processed, Where it went.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Raw phrase | `raw` | string | free value |
| Source | `source` | select | voice, typing, forward |
| Processed | `processed` | bool | free value |
| Where it went | `sort_note` | text | free value |

- **Raw phrase** (`raw`) is the string a person fills when they are working in Inboxdrop. On the Inbox screen it is not optional decoration. Example: Raw phrase 1.
- **Source** (`source`) is the select a person fills when they are working in Inboxdrop. On the Inbox screen it is not optional decoration. Example: voice.
- **Processed** (`processed`) is the bool a person fills when they are working in Inboxdrop. On the Inbox screen it is not optional decoration. Example: yes.
- **Where it went** (`sort_note`) is the text a person fills when they are working in Inboxdrop. On the Inbox screen it is not optional decoration. Example: Notes for where it went on record 1..

## Sample entries

| Raw phrase | Source | Processed | Where it went |
| --- | --- | --- | --- |
| Raw phrase 1 | voice | yes | Notes for where it went on record 1. |
| Raw phrase 2 | typing | no | Notes for where it went on record 2. |
| Raw phrase 3 | forward | yes | Notes for where it went on record 3. |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many inbox rows exist.
3. Open **Inbox**.
4. Create a row. Start with **Raw phrase**.
5. Fill Source, Processed, Where it went.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Inboxdrop does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on quick capture tasks.

## Later

- Export the `capture_notes` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Source** falls due.
- Let two people share one Inboxdrop login without overwriting each other's last edit.
- Add a quiet weekly email that lists open inbox rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

