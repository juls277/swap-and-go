# Events, news, and organisation applications

## Set up

Run `php artisan migrate` to create the events, news_posts, and event_applications tables. This also runs any other pending migrations, so review them first.

Sign in and follow **Calendar and news** from the dashboard, or visit `/calendar`.

For optional demonstration content, run:

```sh
php artisan db:seed --class=EventsAndNewsSeeder
```

The seeder adds two explicitly labelled demo events (one future, one past) and a news article. It does not create users or overwrite existing content. Repeating it does not duplicate its records; their original dates are retained.

## Behaviour

- The calendar uses Monday-first monthly grids, including events that span several days or cross month boundaries. Month navigation supports 1900 through 2099.
- Separate paginated sections show upcoming, ongoing, and past events, plus news. News is also available on its own article pages.
- Only content with a non-null `published_at` at or before the current time is visible. Drafts and scheduled publications return 404 on their detail pages.
- A signed-in user can apply to help organise a published event before both its start and its optional application deadline. Without a deadline, applications close when the event starts.
- Applications contain required motivation (up to 2,000 characters) and optional skills/interests (up to 2,000 characters). The server supplies the authenticated user ID and the event ID from the URL.
- Submissions use a CSRF-protected HTML form and redirect to the event with confirmation. Validation errors preserve the entered text. No new JavaScript or packages are required.
- Only the applicant sees their submitted text on the event page. No public application list is exposed.
- Duplicate submissions are checked inside a transaction with an event row lock, and the database enforces a unique `(event_id, user_id)` pair.

## Dates and content management

Store timestamps in UTC, as in the rest of the application. Calendar rendering and month boundaries use `CALENDAR_TIMEZONE`, which defaults to `Europe/Ljubljana` in `config/calendar.php`; daylight-saving changes are handled by the timezone library. Clear Laravel's cached configuration after changing this setting.

This feature does not add a staff content editor, application review workflow, or notification emails. For now, create content through the demo seeder or Eloquent. A staff interface can be added separately when publishing permissions are defined.

When creating events, set `ends_at` after `starts_at` and, if supplied, `applications_close_at` no later than `starts_at`. Event and news text is rendered as escaped plain text, not HTML.

## Tests

```sh
php artisan test --compact tests/Feature/CalendarTest.php tests/Feature/EventApplicationTest.php
```

These tests use the in-memory SQLite database configured in `phpunit.xml`, not the application's normal database.
