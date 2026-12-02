# Salahbell

Salahbell stores one city's five prayer times, the calculation method, and which salah you prayed with the congregation.

![List in Salahbell](docs/screenshots/list.svg)

![Form in Salahbell](docs/screenshots/form.svg)

![Pocket view of Salahbell](docs/screenshots/pocket.svg)

Salahbell is a Islam desk for **Prayer Time Reminder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Prayers** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Salahbell, that week is not a banner. You open **Prayers** and write **City** while the date is still true. Salahbell stores one city's five prayer times, the calculation method, and which salah you prayed with the congregation.

## How it looks

The three pictures are this product. The list shows saved prayers rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| City | `city_name` | string | written by the steward |
| Date | `salah_date` | date | written by the steward |
| Method | `method_name` | select | umm_al_qura, mwl, isna, egypt, karachi |
| Fajr | `fajr_time` | string | written by the steward |
| Dhuhr | `dhuhr_time` | string | written by the steward |
| Asr | `asr_time` | string | written by the steward |
| Maghrib | `maghrib_time` | string | written by the steward |
| Isha | `isha_time` | string | written by the steward |
| Prayed in jamaah | `in_jamaah` | select | fajr, dhuhr, asr, maghrib, isha, none |

**City.** On the Prayers form this is the string a steward fills for Salahbell. A saved example from the seeder looks like: City 1.

**Date.** On the Prayers form this is the date a steward fills for Salahbell. A saved example from the seeder looks like: 2026-12-02.

**Method.** On the Prayers form this is the select a steward fills for Salahbell. A saved example from the seeder looks like: umm al qura.

**Fajr.** On the Prayers form this is the string a steward fills for Salahbell. A saved example from the seeder looks like: Fajr 1.

**Dhuhr.** On the Prayers form this is the string a steward fills for Salahbell. A saved example from the seeder looks like: Dhuhr 1.

**Asr.** On the Prayers form this is the string a steward fills for Salahbell. A saved example from the seeder looks like: Asr 1.

**Maghrib.** On the Prayers form this is the string a steward fills for Salahbell. A saved example from the seeder looks like: Maghrib 1.

**Isha.** On the Prayers form this is the string a steward fills for Salahbell. A saved example from the seeder looks like: Isha 1.

**Prayed in jamaah.** On the Prayers form this is the select a steward fills for Salahbell. A saved example from the seeder looks like: fajr.

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| City | Date | Method | Fajr | Dhuhr | Asr | Maghrib | Isha | Prayed in jamaah |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| City 1 | 2026-12-02 | umm al qura | Fajr 1 | Dhuhr 1 | Asr 1 | Maghrib 1 | Isha 1 | fajr |
| City 2 | 2026-12-03 | mwl | Fajr 2 | Dhuhr 2 | Asr 2 | Maghrib 2 | Isha 2 | dhuhr |
| City 3 | 2026-12-04 | isna | Fajr 3 | Dhuhr 3 | Asr 3 | Maghrib 3 | Isha 3 | asr |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Prayers can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts prayers rows and households.
3. Open **Prayers**. Edit a seeded row or create one.
4. Fill City, Date, Method, Fajr, Dhuhr, Asr, Maghrib, Isha, Prayed in jamaah.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Salahbell does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `salah_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Salahbell row without overwriting each other’s last note.
- Keep a weekly digest that lists open prayers rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

