<?php

namespace App\Support;

/**
 * Hardcoded maintenance lock for the purchase (customer/vendor) details on
 * Add Mobile and the Mobile History pages.
 *
 * Set LOCKED to false and redeploy to unlock. While locked, history events are
 * still recorded in the background, so the timeline is complete when unlocked.
 */
class FeatureLock
{
    const LOCKED = true;

    const TITLE = 'Under Maintenance';

    const MESSAGE = 'This feature is currently under maintenance. Please contact your service provider for more information. Thank you!';

    public static function sellerFeaturesLocked()
    {
        return static::LOCKED;
    }
}
