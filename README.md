# CT Custom Theme

WordPress theme built on the `_s` (Underscores) starter for `CT_SkillTest_v1.psd`.

## Local Setup

- URL: `http://coalitiontest.local/`
- Admin: `http://coalitiontest.local/wp-admin/`
- Username: `coalitiontest`
- Password: `wordpresstest`
- Database dump: `coalitiontest.sql` (in the WordPress root directory)

### Import Steps

1. Point a virtual host for `coalitiontest.local` to the WordPress root folder.
2. Create an empty MySQL database named `coalitiontest` and import `coalitiontest.sql`.
3. Update `DB_USER` and `DB_PASSWORD` in `wp-config.php` if your MySQL credentials differ from `root` with an empty password.

## Notes on the Build

- **Homepage (`homepage.php`)**: Assigned to the **Homepage** page and set as the static front page under Settings -> Reading. The Contact Form 7 shortcode (`[contact-form-7 id="4"]`) renders in `.ct-contact__form`, while page intro content stays editable in WordPress.
- **Breadcrumb**: **Homepage** is set as a child of **Who we are** with a **Breadcrumb Label** meta field (`_ct_breadcrumb_label` = `Contact`), so `ct_custom_breadcrumb_items()` builds `Home / Who we are / Contact` from the real WordPress page tree.
- **Theme Settings**: Located at **Appearance -> Theme Settings** (`inc/theme-settings.php`) using the WordPress Settings API without an external options plugin. Supports Logo upload (with Customizer `custom_logo` fallback), Company Name, Phone Number, Address, Fax Number, and social links.
- **Menus & Accessibility**: Uses native WordPress menu states (`Title 2` underlines on hover/focus and on its own pages rather than forcing active state everywhere). Desktop supports `Escape` dismissal while hovered and right-edge submenu flipping; mobile uses separate chevron buttons to toggle submenus so parent links stay clickable.
- **Contact Form 7**: Disables automatic `<p>`/`<br>` wrapping so fields follow CSS Grid alignment on desktop, tablet, and mobile, includes `autocomplete` tokens for name/phone/email, dims the submit button while sending, and replaces the form with the confirmation box when sent.

## PSD & Contrast Notes

- **Phone number in PSD**: The mockup shows `.35` at the end of the header phone number and `.38` in "Reach Us". Both areas read from the single Phone Number field in Theme Settings (`385.154.11.28.38`) so contact details stay consistent across the site.
- **Color contrast**: Muted grey text and form placeholders use `#666666` (`5.31:1`+ against `#f6f6f6` and `#ffffff`), while the stylesheet keeps the exact PSD orange/tile palette (`#b83400` on `#ff6200` at 1.98:1, white on `#ff6200` at 3.00:1, and white on `#d0d0d0` at 1.54:1). OS `prefers-contrast: more` automatically enables high-contrast tokens (`#c13600` orange at 5.53:1, `#4a4a4a` grey, and `#595959` social tiles); for standard-mode WCAG AA compliance, `#4f1500` (top-bar label, 4.86:1), `#c13600` (orange text/buttons, 5.53:1), and `#767676` (social tiles, 4.54:1) are recommended.

## Screenshots

| PSD Mockup | Desktop (1600px) |
|---|---|
| ![PSD Reference](docs/psd-reference.png) | ![Desktop 1600px](docs/desktop-1600.png) |

| Tablet (960px) | Mobile (390px) |
|---|---|
| ![Tablet 960px](docs/tablet-960.png) | ![Mobile 390px](docs/mobile-390.png) |
