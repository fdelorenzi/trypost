<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\SocialAccount\Platform as SocialPlatform;

class LinkedInPageController extends LinkedInController
{
    protected string $driver = 'linkedin-page-openid';

    protected SocialPlatform $platform = SocialPlatform::LinkedInPage;
}
