# Auth Tabs & Account Icon + Registrants

A WordPress plugin that adds multilingual AJAX login/registration tabs, a logged-in account icon dropdown, and a custom **Registrants** admin area for viewing, editing, searching, and exporting registered users.

## Features

- AJAX-powered registration and login forms.
- Multilingual shortcode versions for English, Italian, Spanish, Dutch, Greek, and German.
- Auto-login after successful registration.
- Login with username or email address.
- User meta fields for:
  - Country
  - Capacity / Role
  - Age range
  - Gender
- Account icon shortcode with a logout dropdown.
- Custom WordPress admin menu: **Registrants**.
- Registrants list table with search.
- Edit registrant details from the WordPress admin area.
- Export registrants to CSV.
- Optional WooCommerce country list support.
- Select2-enhanced dropdowns with country flags.

## Requirements

- WordPress installation.
- PHP compatible with your WordPress version.
- JavaScript enabled in the browser.
- Optional: WooCommerce, if you want the plugin to use WooCommerce’s localized country list.

The plugin loads the following frontend dependencies from CDNs:

- Google Fonts: Manrope
- Select2
- Flag Icons

## Installation

1. Create a plugin folder, for example:

   ```text
   wp-content/plugins/auth-tabs-account-icon/
   ```

2. Add the PHP plugin file inside that folder, for example:

   ```text
   wp-content/plugins/auth-tabs-account-icon/auth-tabs-account-icon.php
   ```

3. Add an account icon image named:

   ```text
   user.png
   ```

   The image should be placed in the same plugin folder as the PHP file:

   ```text
   wp-content/plugins/auth-tabs-account-icon/user.png
   ```

4. Go to **WordPress Admin → Plugins**.

5. Activate **Auth Tabs & Account Icon + Registrants**.

## Shortcodes

### Authentication tabs

Use these shortcodes to display the registration/login tabs.

| Language | Shortcode | Redirect after login/registration |
|---|---|---|
| English | `[auth_tabs]` | `/e-learning` |
| Italian | `[auth_tabs_it]` | `/it/piattaforma/` |
| Spanish | `[auth_tabs_es]` | `/es/aprendizaje-en-linea/` |
| Dutch | `[auth_tabs_nl]` | `/nl/nl-e-learning/` |
| Greek | `[auth_tabs_gr]` | `/el/ilektroniki-mathisi/` |
| German | `[auth_tabs_de]` | `/de/de-e-learning/` |

Example:

```text
[auth_tabs]
```

### Account icon

Use these shortcodes to display the logged-in user account icon with a logout dropdown.

| Language | Shortcode |
|---|---|
| English | `[account_icon]` |
| Italian | `[account_icon_it]` |
| Spanish | `[account_icon_es]` |
| Dutch | `[account_icon_nl]` |
| Greek | `[account_icon_gr]` |
| German | `[account_icon_de]` |

Example:

```text
[account_icon]
```

The account icon only appears for logged-in users. Logged-out users will see nothing.

## Account icon logout redirect

The account icon shortcodes support a `redirect` attribute. This controls where the user is sent after logging out.

Example:

```text
[account_icon redirect="/goodbye/"]
```

Italian example:

```text
[account_icon_it redirect="/it/"]
```

## Registration fields

The registration form collects the following fields:

- First name
- Last name
- Email address
- Username
- Country
- Capacity / Role
- Age range
- Gender
- Password
- Confirm password

New users are created with the WordPress role:

```text
subscriber
```

The extra registration fields are saved as WordPress user meta:

| Field | User meta key |
|---|---|
| Country | `country` |
| Capacity | `capacity` |
| Age range | `age_range` |
| Gender | `gender` |

## Admin: Registrants

After activation, a new WordPress admin menu item appears:

```text
Registrants
```

From this page, administrators or users with the correct permissions can:

- View registered users.
- Search by username, email, or display name.
- View country, capacity, age range, and gender.
- Edit registrant details.
- Export registrants to CSV.

## CSV export

The **Export CSV** button downloads a file named like:

```text
registrants-YYYY-MM-DD.csv
```

The CSV includes:

- Name
- Surname
- Email
- Username
- Country
- Capacity
- Age Range
- Gender

A UTF-8 BOM is included for better Excel compatibility.

## Permissions

The plugin uses WordPress capabilities for admin access:

| Action | Required capability |
|---|---|
| View Registrants list | `list_users` |
| Export CSV | `list_users` |
| Edit registrant | `edit_users` |

## Security notes

The plugin includes several WordPress security practices:

- Prevents direct file access with `ABSPATH` check.
- Uses AJAX nonces for login and registration requests.
- Sanitizes submitted form fields.
- Validates email addresses, duplicate emails, duplicate usernames, password confirmation, and minimum password length.
- Uses WordPress authentication functions for login and logout.
- Uses admin nonces for registrant editing and CSV export.
- Checks user capabilities before admin actions.

## Styling and scripts

The plugin injects inline CSS and JavaScript for the authentication tabs and account icon.

Frontend assets include:

- Manrope font
- Select2 dropdown styling
- Flag icons for the country selector
- Custom responsive styles for the auth forms and account dropdown

## WooCommerce country list support

If WooCommerce is active, the plugin uses WooCommerce’s country list through `WC_Countries`.

If WooCommerce is not active, the plugin falls back to its own ISO country list.

## File structure example

```text
auth-tabs-account-icon/
├── auth-tabs-account-icon.php
└── user.png
```

## Notes

- The plugin assumes that the `user.png` icon exists in the plugin folder.
- The form redirects are hardcoded in the shortcode markup or JavaScript configuration.
- The translated shortcodes keep some saved meta values in English for consistency, such as `Youth`, `Youth Worker`, `Other`, `Male`, `Female`, and `Prefer not to say`.
- Passwords require a minimum length of 6 characters.

## Author

**Giannis Sifakis**  
[LinkedIn Profile](https://www.linkedin.com/in/giannis-sifakis-03b30b240/)
