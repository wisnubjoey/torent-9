
Email testing: `Notification::fake()` (example in `PasswordResetTest.php:14`)

---

Event verification: `Event::fake()` (example in `EmailVerificationTest.php:19`)

---

Authentication simulation: `actingAs()` is used in 22 test locations (e.g., `DashboardTest.php:10`).

---

Inertia page assertions: `assertInertia(fn (Assert ) => ->component('auth/two-factor-challenge'))`

---

Redirection testing: `from()` combined with `patch()` and `assertRedirect()` (e.g., `ProfileUpdateTest.php:21`).

---

Common assertions: `assertStatus(200)`, `assertOk()`, `assertRedirect()`, `assertForbidden()`, `assertTooManyRequests()`, `assertSessionHasNoErrors()`, `assertAuthenticated()`, `assertGuest()`.
