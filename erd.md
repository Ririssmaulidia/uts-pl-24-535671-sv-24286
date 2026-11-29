# ERD

users 1 ── N budgets          expenses N ── 1 users
(budgets tidak punya FK ke expenses; "terpakai" dihitung dari expenses
berdasarkan user_id, category, dan bulan spent_on)

## budgets
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint PK | |
| user_id | bigint | FK users.id, ON DELETE CASCADE, NOT NULL |
| category | varchar | NOT NULL |
| month | char(7) | NOT NULL, format YYYY-MM |
| limit_amount | unsigned int | NOT NULL |
| created_at, updated_at | timestamp | |

Unique: (user_id, category, month)