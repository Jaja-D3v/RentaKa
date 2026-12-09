# Public homepage listings

The actual `/` route is served by `PublicListingController@index`. A card appears only for a published, moderated listing whose room is available and whose landlord workspace is active. Pending, rejected, unpublished, occupied, and inactive-workspace inventory remains non-public.

Homepage View Map links to the exact saved property location on the public detail page, where the existing Leaflet map, OSRM route selection, Clear Route control, and Google Maps fallback remain available.
