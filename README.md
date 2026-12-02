# Dharmaquizzen

Dharmaquizzen asks one question a new student can answer, stores the source, and the age the question is fair for.

![List in Dharmaquizzen](docs/screenshots/list.svg)

![Form in Dharmaquizzen](docs/screenshots/form.svg)

![Pocket view of Dharmaquizzen](docs/screenshots/pocket.svg)

Dharmaquizzen is a Buddhism desk for **Buddhist Quiz**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Quiz** and **Circle**.

## Why it exists now

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Dharmaquizzen, that week is not a banner. You open **Quiz** and write **Question** while the date is still true. Dharmaquizzen asks one question a new student can answer, stores the source, and the age the question is fair for.

## Pictures

The three pictures are this product. The list shows saved quiz rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Question | `question_text` | string | written by the steward |
| Answer | `answer_line` | string | written by the steward |
| Sutta source | `sutta_source` | string | written by the steward |
| Age | `age_band` | select | child, youth, adult |
| Points | `points` | int | written by the steward |
| Checked | `checked` | bool | written by the steward |
| Explanation | `explanation` | text | written by the steward |

**Question.** On the Quiz form this is the string a steward fills for Dharmaquizzen. A saved example from the seeder looks like: Question 1.

**Answer.** On the Quiz form this is the string a steward fills for Dharmaquizzen. A saved example from the seeder looks like: Answer 1.

**Sutta source.** On the Quiz form this is the string a steward fills for Dharmaquizzen. A saved example from the seeder looks like: Sutta source 1.

**Age.** On the Quiz form this is the select a steward fills for Dharmaquizzen. A saved example from the seeder looks like: child.

**Points.** On the Quiz form this is the int a steward fills for Dharmaquizzen. A saved example from the seeder looks like: 3.

**Checked.** On the Quiz form this is the bool a steward fills for Dharmaquizzen. A saved example from the seeder looks like: yes.

**Explanation.** On the Quiz form this is the text a steward fills for Dharmaquizzen. A saved example from the seeder looks like: Notes for explanation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Question | Answer | Sutta source | Age | Points | Checked | Explanation |
| --- | --- | --- | --- | --- | --- | --- |
| Question 1 | Answer 1 | Sutta source 1 | child | 3 | yes | Notes for explanation on record 1. |
| Question 2 | Answer 2 | Sutta source 2 | youth | 7 | no | Notes for explanation on record 2. |
| Question 3 | Answer 3 | Sutta source 3 | adult | 11 | yes | Notes for explanation on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Quiz can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts quiz rows and circle.
3. Open **Quiz**. Edit a seeded row or create one.
4. Fill Question, Answer, Sutta source, Age, Points, Checked, Explanation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## What it will not decide

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Dharmaquizzen does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `dharma_quiz_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Answer** falls due.
- Let two people edit the same Dharmaquizzen row without overwriting each other’s last note.
- Keep a weekly digest that lists open quiz rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

