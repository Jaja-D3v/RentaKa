# Notifications and maintenance

Notifications are database records scoped through Laravel's notifiable user relationship. The notification list, unread counter, single-read action, and bulk-read action always query the signed-in user; guessed notification identifiers cannot expose another user's data.

Tenants can submit a maintenance request only against their active lease. Requests support a title, category, priority, description, and up to five JPEG, PNG, or WebP supporting images (5 MB each). Attachments are stored on the private disk and are available only to the submitting tenant or an authorized member of the matching landlord workspace.

Landlords can filter requests by status, priority, and property, set priority, respond, and move requests forward. Terminal requests cannot be reopened. Direct resolution of a newly submitted request remains supported for small, immediately completed issues.

Email and SMS delivery are not configured or claimed by this application.
