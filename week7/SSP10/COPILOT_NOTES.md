## Week 7

### ✅ Accepted

- SSP10 hub: I accepted the PHP-free index because it links to both exercise pages.
- Ex 19-01: I accepted `filter_var()` for email and URL validation. The Week 7 PDF uses the built-in filters, and my page waits for all five fields to pass before showing the success table.
- Ex 19-01: I accepted `filter_input()` instead of reading `$_POST` directly. I check the username, phone, and ZIP lengths before matching and show field-specific errors.
- Ex 20-01: I accepted `DatabaseException` extending `RuntimeException`, PDO exception mode, and a prepared query for active users.
- Ex 20-01: I accepted `finally` for cleanup and `error_log()` for database and file failures. I keep raw exception details off the page.
- Ex 20-01: I accepted nullsafe calls for optional PDO operations and the explicit `America/Chicago` timezone for page time.
- Ex 20-01: I accepted the PHP 8 union catch for `PDOException` and `RuntimeException`. It lets me handle both exception types in one block.

### ❌ Rejected

- Ex 19-01: I rejected `FILTER_SANITIZE_SPECIAL_CHARS` for username, phone, and ZIP because it double-encoded sticky values. I switched to `FILTER_UNSAFE_RAW` and kept `htmlspecialchars()` at output.
- Ex 19-01: I rejected the narrower phone regex because it excluded the period and space separators accepted by the Week 7 reference implementation. I used the separator-flexible pattern and tested those formats.
- Ex 20-01: I used the verified `CS2623_DB_*` settings instead of `SSP10_DB_DSN`. This matches the tested local setup without putting credentials in the repository.
- Ex 19-01: I rejected `ereg()` and `eregi()` for PHP 8 validation because PHP removed them in version 7. I used `preg_match()` instead.
- Ex 19-01: I rejected using submitted text as the `preg_match()` pattern. I kept the regex literal so input cannot change the validation rule or cause expensive pattern evaluation.
- Ex 19-01: I rejected the notes template's `strlen() > 200` example as a general limit because the printed code sets a 20-character username maximum. I kept the per-field limits.
- Ex 20-01: I rejected catching `Exception` and calling `die()` with its raw message, or echoing the exception object. That exposes internals, so I used `error_log()` and a generic page message.

### ✏️ Improved

- Ex 19-01: I improved sticky-value handling by using raw filtered input followed by one `htmlspecialchars()` output escape. I also expanded the phone pattern to accept hyphens, periods, and spaces; Apache tests passed.
- Ex 20-01: I improved database handling by using the verified `CS2623_DB_*` settings, disabling emulated prepares, and counting only active users. Apache confirmed the count matched the three active rows.
- Ex 19-01: I improved pattern checks by running length guards before `preg_match()`, bounding the username to `{3,20}`, and anchoring phone and ZIP patterns with the `D` modifier so each value must match in full.
- Ex 19-01: I improved server-side validation by adding `novalidate`, so PHP can show field-specific email and URL errors. I also aligned the username, email, and URL messages with the Week 7 PDF and verified them with POST requests.
- Ex 20-01: I improved exception handling by replacing `die()` or echo of exception details with `error_log()` diagnostics and a generic page message.
- Ex 20-01: I improved the optional count query with `$pdo?->query()`. It skips the call when the PDO connection is null.
- Ex 20-01: I improved the code comments with reasons for the custom exception, database failure path, readability check, optional query, and local timezone. I removed `@` from `fopen()` because `is_readable()` catches a missing file first; a test copy showed the generic page message without a PHP warning.
