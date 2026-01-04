
Model factories are located in `database/factories/`.

---

State modifiers like `unverified()` and `withoutTwoFactor()` are used in `UserFactory.php`.

---

Feature flag checks are done via `Features::canManageTwoFactorAuthentication()` with `markTestSkipped` for conditional tests.

---

Test data creation uses UserFactory from `database/factories/UserFactory.php` with the `fake()` helper from FakerPHP.

---

Patterns for creation include: `User::factory()->create()` for basic users, `User::factory()->unverified()->create()` for applying state modifiers, and `User::factory()->create(['email' => 'custom@example.com'])` for custom attributes.
