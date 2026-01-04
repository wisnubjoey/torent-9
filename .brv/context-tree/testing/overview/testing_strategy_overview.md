
## Relations
@testing/key_patterns
@testing/factories_and_features

Unit tests use Pest (PHP testing framework) with complete in-memory execution strategy: SQLite database (:memory:), array cache driver, array session driver, array mailer, and synchronous queue.

---

Configuration is defined in `phpunit.xml` (lines 21-34).

---

The `RefreshDatabase` trait is applied to Feature tests in `tests/Pest.php` (line 15).

---

Test performance optimizations include setting `BCRYPT_ROUNDS=4` for faster password hashing in `phpunit.xml:31`.

---

Parallel execution is supported via the Pest `--parallel` flag and ParaTest integration (`vendor/brianium/paratest`).

---

No manual `setUp`/`tearDown` hooks are used; the setup relies on Laravel's automatic test lifecycle with the `RefreshDatabase` trait for automatic migrations and database truncation.

---

The test runner command is `composer test`, which runs `@php artisan test` (defined in `composer.json:59-62`).
