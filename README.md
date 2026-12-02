# Dharmaquiz

Dharmaquiz writes one question from the epics or the Gita, the answer, and the age of the class that should hear it.

![List in Dharmaquiz](docs/screenshots/list.svg)

![Form in Dharmaquiz](docs/screenshots/form.svg)

![Pocket view of Dharmaquiz](docs/screenshots/pocket.svg)

Dharmaquiz is a Hinduism desk for **Hindu Quiz**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Quiz** and **Families**.

## December 2026

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Dharmaquiz, that week is not a banner. You open **Quiz** and write **Question** while the date is still true. Dharmaquiz writes one question from the epics or the Gita, the answer, and the age of the class that should hear it.

## How it looks

The three pictures are this product. The list shows saved quiz rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Question | `question_text` | string | written by the steward |
| Answer | `answer_line` | string | written by the steward |
| Source | `source_name` | string | written by the steward |
| Age | `age_band` | select | child, youth, adult |
| Points | `points` | int | written by the steward |
| Checked | `checked` | bool | written by the steward |
| Explanation | `explanation` | text | written by the steward |

**Question.** On the Quiz form this is the string a steward fills for Dharmaquiz. A saved example from the seeder looks like: Question 1.

**Answer.** On the Quiz form this is the string a steward fills for Dharmaquiz. A saved example from the seeder looks like: Answer 1.

**Source.** On the Quiz form this is the string a steward fills for Dharmaquiz. A saved example from the seeder looks like: Source 1.

**Age.** On the Quiz form this is the select a steward fills for Dharmaquiz. A saved example from the seeder looks like: child.

**Points.** On the Quiz form this is the int a steward fills for Dharmaquiz. A saved example from the seeder looks like: 3.

**Checked.** On the Quiz form this is the bool a steward fills for Dharmaquiz. A saved example from the seeder looks like: yes.

**Explanation.** On the Quiz form this is the text a steward fills for Dharmaquiz. A saved example from the seeder looks like: Notes for explanation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Question | Answer | Source | Age | Points | Checked | Explanation |
| --- | --- | --- | --- | --- | --- | --- |
| Question 1 | Answer 1 | Source 1 | child | 3 | yes | Notes for explanation on record 1. |
| Question 2 | Answer 2 | Source 2 | youth | 7 | no | Notes for explanation on record 2. |
| Question 3 | Answer 3 | Source 3 | adult | 11 | yes | Notes for explanation on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Quiz can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts quiz rows and families.
3. Open **Quiz**. Edit a seeded row or create one.
4. Fill Question, Answer, Source, Age, Points, Checked, Explanation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Dharmaquiz does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `dharma_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Answer** falls due.
- Let two people edit the same Dharmaquiz row without overwriting each other’s last note.
- Keep a weekly digest that lists open quiz rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

