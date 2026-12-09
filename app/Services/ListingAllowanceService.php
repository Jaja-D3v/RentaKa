<?php

namespace App\Services;

use App\Models\ApartmentListing;
use App\Models\Landlord;
use App\Models\PlatformSetting;
use Illuminate\Validation\ValidationException;

class ListingAllowanceService
{
    public const DEFAULT_LIMIT = 5;

    public function limit(Landlord $landlord): ?int
    {
        if ($landlord->posting_limit !== null) return $landlord->posting_limit;
        $value = PlatformSetting::query()->find('default_posting_limit')?->value;
        return $value === 'unlimited' ? null : max(0, is_numeric($value) ? (int) $value : self::DEFAULT_LIMIT);
    }

    public function usage(int $landlordId, ?int $excludeListingId = null): int
    {
        return ApartmentListing::where('landlord_id', $landlordId)
            ->whereIn('publication_status', ['pending', 'published'])
            ->when($excludeListingId, fn ($query) => $query->whereKeyNot($excludeListingId))
            ->count();
    }

    public function assertCanReserve(Landlord $landlord, ?int $excludeListingId = null): void
    {
        $limit = $this->limit($landlord);
        if ($limit !== null && $this->usage($landlord->id, $excludeListingId) >= $limit) {
            throw ValidationException::withMessages(['listing' => 'You have reached your posting limit. Unpublish an existing listing or contact the administrator to request additional posting slots.']);
        }
    }

    public function summary(Landlord $landlord): array
    {
        $limit = $this->limit($landlord); $used = $this->usage($landlord->id);
        return ['used' => $used, 'limit' => $limit, 'remaining' => $limit === null ? null : max(0, $limit - $used)];
    }
}
