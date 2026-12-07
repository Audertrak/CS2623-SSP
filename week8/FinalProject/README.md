# Personal Task and Project Tracker

This PHP 8 application lets a user manage personal tasks. It stores accounts, categories, and tasks in MySQL.

## Data model

See [data-model.md](data-model.md) for the entity relationships and delete rules.

## Setup

1. Create a MySQL database named `cs2623_final` or a database name that uses your last name and ends in `_final`.
2. Select that database, then run `schema.sql` once on an empty database.
3. Create an application database user with `SELECT`, `INSERT`, `UPDATE`, and `DELETE` access to that database.
4. Set these environment variables before PHP starts:
   - `CS2623_DB_HOST`, which defaults to `localhost`
   - `CS2623_DB_PORT`, which is optional and uses the MySQL default when unset
   - `CS2623_DB_NAME`, which defaults to `cs2623_final`
   - `CS2623_DB_USER`
   - `CS2623_DB_PASSWORD`
5. Place this folder in the document root of a PHP 8 server.
6. Open `index.php` in a browser.

Keep database credentials outside the repository. Set the database name to the database where you ran `schema.sql`.

The current course policy uses local PHP 8 checks until Apollo is updated. Do not treat a successful local check as proof that the app runs on Apollo.

## Verify

1. Register an account and sign in.
2. Add a task with a category, priority, status, and due date.
3. Filter and search the task list.
4. Edit the task, then delete it.
5. Sign out and sign in again.
6. Use a second account to confirm that users cannot access each other's tasks.
7. Check every page and the style sheet with the required validators.

## Project structure

- `config.php` opens the PDO connection.
- `includes/` holds the database classes, validation helpers, and shared page layout.
- `schema.sql` creates the required tables and category rows.
- `COPILOT_NOTES.md` holds the required evaluation log for real assistant suggestions.
