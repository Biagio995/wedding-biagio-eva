<?php

return [

    /*
    | UI languages (session key `locale`). Names are shown in the language switcher.
    | On first visit, the best match from the browser Accept-Language header is chosen;
    | if none match, the first locale below is used. Manual picks persist in session.
    */
    'locales' => [
        'it' => 'Italiano',
        'en' => 'English',
        'el' => 'Ελληνικά',
        'de' => 'Deutsch',
    ],

    /*
    | Languages used for guest emails (invitation, RSVP confirmation, reminders).
    | Independent of the site UI locale chosen by the admin or visitor.
    */
    'mail_locales' => [
        'it' => 'Italiano',
        'el' => 'Ελληνικά',
        'de' => 'Deutsch',
        'en' => 'English',
    ],

    'mail' => [
        'default_locale' => env('WEDDING_MAIL_DEFAULT_LOCALE', 'en'),
    ],

    /*
    | US-29: Guest access does not use Laravel user accounts or registration.
    | Guests are recognized via opaque token (URL/QR) and session keys only; RSVP and
    | gallery uploads never require sign-up. Admin routes under /admin are separate.
    */

    /*
    | Event details for the public wedding page (US-03: date, place, Maps, notes).
    | Override via .env; you can also edit values here for multi-line notes.
    */
    'event' => [
        'title' => env('WEDDING_EVENT_TITLE', 'Our wedding'),
        /**
         * Short monogram shown in the top-left brand badge (navbar). Overrides the
         * auto-generated initials derived from the title. Use 2–3 characters for
         * best visuals, e.g. "B&E".
         */
        'monogram' => env('WEDDING_MONOGRAM', 'B&E'),
        /**
         * Optional separate title used only for the downloadable .ics calendar event (SUMMARY
         * and filename). Useful when the site H1 is generic ("Our wedding") but you want the
         * calendar entry to carry the couple's names (e.g. "Biagio & Eva Wedding").
         * Falls back to `title` when empty.
         */
        'calendar_title' => env('WEDDING_CALENDAR_TITLE', ''),
        /** Local wall-clock start: interpreted in `timezone` (or app timezone). */
        'date' => env('WEDDING_EVENT_DATE', '2027-06-26 19:00'),
        'timezone' => env('WEDDING_EVENT_TIMEZONE', 'Europe/Athens'),
        /**
         * Event duration in hours, used to compute DTEND for the .ics calendar file and
         * the Google/Outlook "add to calendar" deep-links. Defaults to 7 so a 19:00 start
         * ends at 02:00 the next day.
         */
        'duration_hours' => max(1, (int) env('WEDDING_EVENT_DURATION_HOURS', 7)),
        'location_name' => env('WEDDING_LOCATION_NAME', ''),
        'location_address' => env('WEDDING_LOCATION_ADDRESS', ''),
        /** Full Google Maps URL (place or directions) for the reception venue. Shown only if non-empty. */
        'maps_url' => env('WEDDING_MAPS_URL', ''),
        /**
         * Optional embeddable map URL for the reception venue (Google Maps → Share → Embed a map
         * → copy the `src` URL, or equivalent). Only URLs starting with https:// are rendered
         * inside an <iframe>. Leave empty to fall back to the plain "Open in Maps" link.
         */
        'maps_embed_url' => env('WEDDING_MAPS_EMBED_URL', ''),
        /** Optional full Google Maps URL for the church (ceremony) location. */
        'maps_church_url' => env('WEDDING_MAPS_CHURCH_URL', ''),
        /** Optional embeddable map URL for the church (ceremony) location. Same rules as above. */
        'maps_church_embed_url' => env('WEDDING_MAPS_CHURCH_EMBED_URL', ''),
        'description' => env('WEDDING_DESCRIPTION', 'We would love to celebrate with you.'),
        /**
         * Extra info for guests (dress code, schedule, parking, gifts, etc.).
         * Use newlines in .env with quoted strings, or set this key in this file as a heredoc.
         */
        'additional_notes' => env('WEDDING_ADDITIONAL_NOTES', ''),
    ],

    /*
    | Frequently Asked Questions shown on the public wedding page.
    | Each item: ['question' => '...', 'answer' => '...'].
    | Strings are rendered with __(), so you can either put the final text here in your
    | preferred language, or use translation keys and add them to lang/{locale}.json.
    */
    'faqs' => [
        // [
        //     'question' => 'Are children welcome?',
        //     'answer' => 'Yes, little ones are welcome. Please tell us their names and ages in the notes.',
        // ],
        // [
        //     'question' => 'Is there parking at the venue?',
        //     'answer' => 'Free parking is available on-site, and there is overflow parking 3 minutes on foot.',
        // ],
    ],

    /*
    | Guest song recommendations for the DJ. When enabled, a small form appears on the
    | public wedding page so guests can suggest songs; admins can review, export (CSV)
    | and delete entries.
    */
    'song_recommendations' => [
        'enabled' => (bool) env('WEDDING_SONG_RECOMMENDATIONS_ENABLED', true),
    ],

    /*
    | Public gift-list page: optional bank transfer details shown to guests.
    | IBAN is displayed grouped in fours; the copy button uses the compact form.
    */
    'registry' => [
        'iban' => env('WEDDING_REGISTRY_IBAN', 'GR3301722550005255120929824'),
        /** Optional account holder shown under the IBAN (leave empty to hide). */
        'iban_holder' => env('WEDDING_REGISTRY_IBAN_HOLDER', ''),
    ],

    /*
    | US-08: optional confirmation email after RSVP (requires guest email and working mail config).
    */
    'rsvp' => [
        'send_confirmation_email' => env('WEDDING_SEND_RSVP_CONFIRMATION_EMAIL', false),
        /** US-24: optional admin inbox when any guest submits or updates an RSVP (requires MAIL_*). */
        'notify_admin_email' => env('WEDDING_ADMIN_RSVP_NOTIFY_EMAIL'),
        /**
         * Optional RSVP deadline (ISO date, e.g. `2027-06-01`). When set:
         *   - the Attend page shows "Please respond by …" above the form;
         *   - after the date passes, a notice tells guests the deadline passed
         *     but their (late) response will still be forwarded to the couple.
         * Leave empty to hide the deadline UI entirely.
         */
        'deadline' => env('WEDDING_RSVP_DEADLINE'),
    ],

    /*
    | US-25: optional scheduled reminders for guests who have not RSVP’d yet (requires email).
    */
    'rsvp_reminders' => [
        'enabled' => env('WEDDING_RSVP_REMINDERS_ENABLED', false),
        /** Minimum days between reminders per guest (after first send). */
        'cooldown_days' => max(1, (int) env('WEDDING_RSVP_REMINDER_COOLDOWN_DAYS', 14)),
    ],

    /*
    | US-16: admin UI for guest management. Set `password_hash` to a bcrypt string, e.g.
    | `php artisan tinker` → `\Illuminate\Support\Facades\Hash::make('your-secret')`
    | Leave empty to disable admin routes (login returns 503).
    */
    'admin' => [
        'password_hash' => env('WEDDING_ADMIN_PASSWORD_HASH'),
        /** US-18: CSV guest import limits. */
        'csv_max_rows' => max(1, min(2000, (int) env('WEDDING_ADMIN_CSV_MAX_ROWS', 500))),
        'csv_max_file_kilobytes' => max(64, min(8192, (int) env('WEDDING_ADMIN_CSV_MAX_KB', 1024))),
    ],

];
