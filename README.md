# Shulroll

Shulroll is the list of synagogues a family keeps: the rabbi, the nusach, a phone, and whether you are a member.

![List in Shulroll](docs/screenshots/list.svg)

![Form in Shulroll](docs/screenshots/form.svg)

![Pocket view of Shulroll](docs/screenshots/pocket.svg)

Shulroll is a Judaism desk for **Synagogue Directory**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Directory** and **Households**.

## The work this week

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Shulroll, that week is not a banner. You open **Directory** and write **Shul** while the date is still true. Shulroll is the list of synagogues a family keeps: the rabbi, the nusach, a phone, and whether you are a member.

## Screens

The three pictures are this product. The list shows saved directory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Shul | `shul_name` | string | written by the steward |
| Rabbi | `rabbi_name` | string | written by the steward |
| Nusach | `nusach` | select | ashkenaz, sefard, edot, renewal |
| Phone | `phone_no` | string | written by the steward |
| City | `city_name` | string | written by the steward |
| Member | `member` | bool | written by the steward |
| Updated | `updated_on` | date | written by the steward |
| Note | `note` | text | written by the steward |

**Shul.** On the Directory form this is the string a steward fills for Shulroll. A saved example from the seeder looks like: Shul 1.

**Rabbi.** On the Directory form this is the string a steward fills for Shulroll. A saved example from the seeder looks like: Rabbi 1.

**Nusach.** On the Directory form this is the select a steward fills for Shulroll. A saved example from the seeder looks like: ashkenaz.

**Phone.** On the Directory form this is the string a steward fills for Shulroll. A saved example from the seeder looks like: Phone 1.

**City.** On the Directory form this is the string a steward fills for Shulroll. A saved example from the seeder looks like: City 1.

**Member.** On the Directory form this is the bool a steward fills for Shulroll. A saved example from the seeder looks like: yes.

**Updated.** On the Directory form this is the date a steward fills for Shulroll. A saved example from the seeder looks like: 2026-12-02.

**Note.** On the Directory form this is the text a steward fills for Shulroll. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Shul | Rabbi | Nusach | Phone | City | Member | Updated | Note |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Shul 1 | Rabbi 1 | ashkenaz | Phone 1 | City 1 | yes | 2026-12-02 | Notes for note on record 1. |
| Shul 2 | Rabbi 2 | sefard | Phone 2 | City 2 | no | 2026-12-03 | Notes for note on record 2. |
| Shul 3 | Rabbi 3 | edot | Phone 3 | City 3 | yes | 2026-12-04 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Directory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts directory rows and households.
3. Open **Directory**. Edit a seeded row or create one.
4. Fill Shul, Rabbi, Nusach, Phone, City, Member, Updated, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Shulroll does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `shul_rows` when a household asks for its own copy.
- Remind stewards the day before a dated **Rabbi** falls due.
- Let two people edit the same Shulroll row without overwriting each other’s last note.
- Keep a weekly digest that lists open directory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

