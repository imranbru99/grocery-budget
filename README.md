# Basketcap

Basketcap sets a grocery cap for a week and records the shop total against it.

![List of Grocery Budget records in Basketcap](docs/screenshots/list.svg)

![New Groceries form in Basketcap](docs/screenshots/form.svg)

![Pocket view of Basketcap](docs/screenshots/pocket.svg)

Basketcap is the Grocery Budget for a person in Lisbon. The only working list in the admin is **Groceries**. Records live in `grocery_weeks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Basketcap when they need week of written down before the day moves on. Basketcap sets a grocery cap for a week and records the shop total against it. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Groceries, and add a row. Each row is one grocery budget entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Basketcap screens, not a shared mock. The list shows saved rows. The form shows a new groceries entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Week of, Cap, Shop total, Store.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week of | `week_of` | date | free value |
| Cap | `cap` | decimal | free value |
| Shop total | `shop_total` | decimal | free value |
| Store | `store` | string | free value |
| Over cap | `over` | bool | free value |

- **Week of** (`week_of`) is the date a person fills when they are working in Basketcap. On the Groceries screen it is not optional decoration. Example: 2026-12-02.
- **Cap** (`cap`) is the decimal a person fills when they are working in Basketcap. On the Groceries screen it is not optional decoration. Example: 18.50.
- **Shop total** (`shop_total`) is the decimal a person fills when they are working in Basketcap. On the Groceries screen it is not optional decoration. Example: 18.50.
- **Store** (`store`) is the string a person fills when they are working in Basketcap. On the Groceries screen it is not optional decoration. Example: Store 1.
- **Over cap** (`over`) is the bool a person fills when they are working in Basketcap. On the Groceries screen it is not optional decoration. Example: yes.

## Three saved records

| Week of | Cap | Shop total | Store | Over cap |
| --- | --- | --- | --- | --- |
| 2026-12-02 | 18.50 | 18.50 | Store 1 | yes |
| 2026-12-03 | 36.50 | 36.50 | Store 2 | no |
| 2026-12-04 | 54.50 | 54.50 | Store 3 | yes |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many groceries rows exist.
3. Open **Groceries**.
4. Create a row. Start with **Week of**.
5. Fill Cap, Shop total, Store, Over cap.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Basketcap does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on grocery budget.

## What ships next

- Export the `grocery_weeks` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Cap** falls due.
- Let two people share one Basketcap login without overwriting each other's last edit.
- Add a quiet weekly email that lists open groceries rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

