# Listing management

Rooms are `apartment_units` under a parent `property`; they inherit its confirmed coordinates and never require a second map pin. Every room appears in My Listings, including occupied, draft, pending, rejected, unpublished, and published inventory.

Submitting a room creates or updates its one-to-one `apartment_listing` as `pending`, reserving an allowance slot. Only Super Admin approval makes it published and publicly visible. The public homepage still requires approved/published, available inventory; map and routing eligibility remains protected.

Unpublishing retains the room and releases its slot. The unique unit/listing relationship prevents duplicate advertisements.
