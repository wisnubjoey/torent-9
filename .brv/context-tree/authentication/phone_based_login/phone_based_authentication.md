
The application uses phone-based authentication instead of email. This is implemented using Laravel Fortify.

---

The user model (`app/Models/User.php`) is configured to use `phone` as the primary identifier. The `$fillable` array is `['name', 'phone', 'password']`.

---

Fortify is configured in `config/fortify.php` with `'username' => 'phone'` and `'email' => 'phone'`. Email verification is disabled.

---

New user creation, handled in `app/Actions/Fortify/CreateNewUser.php`, validates the phone number using the regex `/^(\+62|62|0)[0-9]{9,12}$/` to enforce the Indonesian format.

---

Database migrations have been created to add a `phone` column and remove the `email` column from the `users` and `password_reset_tokens` tables.
