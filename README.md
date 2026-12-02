# Bhajanroom

Bhajanroom orders bhajans for one evening, the raga if you know it, and the singer who will lead.

![List in Bhajanroom](docs/screenshots/list.svg)

![Form in Bhajanroom](docs/screenshots/form.svg)

![Pocket view of Bhajanroom](docs/screenshots/pocket.svg)

Bhajanroom is a Hinduism desk for **Hindu Music Playlist**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Bhajans** and **Families**.

## Why it exists now

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Bhajanroom, that week is not a banner. You open **Bhajans** and write **Song** while the date is still true. Bhajanroom orders bhajans for one evening, the raga if you know it, and the singer who will lead.

## Pictures

The three pictures are this product. The list shows saved bhajans rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Song | `song_title` | string | written by the steward |
| Evening | `evening_on` | date | written by the steward |
| Raga | `raga_name` | string | written by the steward |
| Leader | `leader_name` | string | written by the steward |
| Order | `order_no` | int | written by the steward |
| Rehearsed | `rehearsed` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Song.** On the Bhajans form this is the string a steward fills for Bhajanroom. A saved example from the seeder looks like: Song 1.

**Evening.** On the Bhajans form this is the date a steward fills for Bhajanroom. A saved example from the seeder looks like: 2026-12-02.

**Raga.** On the Bhajans form this is the string a steward fills for Bhajanroom. A saved example from the seeder looks like: Raga 1.

**Leader.** On the Bhajans form this is the string a steward fills for Bhajanroom. A saved example from the seeder looks like: Leader 1.

**Order.** On the Bhajans form this is the int a steward fills for Bhajanroom. A saved example from the seeder looks like: 3.

**Rehearsed.** On the Bhajans form this is the bool a steward fills for Bhajanroom. A saved example from the seeder looks like: yes.

**Note.** On the Bhajans form this is the text a steward fills for Bhajanroom. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Song | Evening | Raga | Leader | Order | Rehearsed | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Song 1 | 2026-12-02 | Raga 1 | Leader 1 | 3 | yes | Notes for note on record 1. |
| Song 2 | 2026-12-03 | Raga 2 | Leader 2 | 7 | no | Notes for note on record 2. |
| Song 3 | 2026-12-04 | Raga 3 | Leader 3 | 11 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Bhajans can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts bhajans rows and families.
3. Open **Bhajans**. Edit a seeded row or create one.
4. Fill Song, Evening, Raga, Leader, Order, Rehearsed, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Bhajanroom does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `bhajan_songs` when a household asks for its own copy.
- Remind stewards the day before a dated **Evening** falls due.
- Let two people edit the same Bhajanroom row without overwriting each other’s last note.
- Keep a weekly digest that lists open bhajans rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

