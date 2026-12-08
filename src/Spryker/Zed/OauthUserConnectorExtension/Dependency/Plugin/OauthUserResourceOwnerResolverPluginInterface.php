<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthUserConnectorExtension\Dependency\Plugin;

use Generated\Shared\Transfer\OauthUserResolveRequestTransfer;
use Generated\Shared\Transfer\OauthUserResolveResponseTransfer;

/**
 * Use this plugin to resolve the user of a resource owner that an external identity provider proved.
 * The user provider of the `identity_provider` grant asks the first applicable plugin for the user.
 */
interface OauthUserResourceOwnerResolverPluginInterface
{
    /**
     * Specification:
     * - Requires `OauthUserResolveRequestTransfer.resourceOwner` to be set.
     * - Returns true if the plugin resolves users for `OauthUserResolveRequestTransfer.resourceOwner.provider`.
     *
     * @api
     */
    public function isApplicable(OauthUserResolveRequestTransfer $oauthUserResolveRequestTransfer): bool;

    /**
     * Specification:
     * - Requires `OauthUserResolveRequestTransfer.resourceOwner` to be set.
     * - Resolves the user of the resource owner: the identity link first, then the configured email strategy.
     * - Runs the restriction check on the resolved user.
     * - Returns `isSuccessful=true` and `user` when a user is resolved and not restricted.
     * - Returns `isSuccessful=false` without `user` when no user is resolved.
     * - Returns `isSuccessful=false`, `isRestricted=true` and the messages of the restriction check when the user is restricted.
     *
     * @api
     */
    public function resolveUser(OauthUserResolveRequestTransfer $oauthUserResolveRequestTransfer): OauthUserResolveResponseTransfer;
}
