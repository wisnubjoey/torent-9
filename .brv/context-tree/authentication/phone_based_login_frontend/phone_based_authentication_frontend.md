
## Relations
@authentication/phone_based_login

The frontend components have been updated to support phone-based authentication. This includes changes to the login, registration, and password reset flows.

---

The `User` type in `resources/js/types/index.d.ts` has been updated to include a `phone` property and remove `email` and `email_verified_at`.

---

Authentication-related components such as `login.tsx`, `register.tsx`, and `forgot-password.tsx` have been updated to use an `<Input type=\'tel\' name=\'phone\'/>`.

---

The `reset-password.tsx` component now accepts `token` and `phone` as props.

---

The `UserInfo` component (`resources/js/components/user-info.tsx`) has been updated to display the user\'s phone number instead of their email, and the `showEmail` prop has been renamed to `showPhone`.

---

The `verify-email.tsx` component has been deleted as it is no longer needed.
