<?php

declare(strict_types=1);

/**
 * Keeps the API test install on the classic Direct Edit client.
 *
 * pimcore/direct-edit defaults `client_protocol` to 2 (since 2026-12-01), and protocol 2 needs the Studio OAuth
 * server (`pimcore_studio_backend.oauth.enabled`). Without it the container does not build, which fails the
 * installer's final kernel reboot. These tests do not exercise Direct Edit, so they pin protocol 1 instead of
 * setting up OAuth.
 *
 * Why a guarded PHP file rather than config/packages/pimcore_direct_edit.yaml: the installer boots the kernel
 * before it registers the bundles, and Symfony rejects configuration for an unregistered extension ("There is no
 * extension able to load the configuration for ..."). The guard makes the file a no-op until the bundle exists.
 *
 * Remove this file once the install enables OAuth (or Direct Edit protocol 2 is what should be tested).
 */

use Symfony\Component\DependencyInjection\ContainerBuilder;

return static function (ContainerBuilder $container): void {
    if ($container->hasExtension('pimcore_direct_edit')) {
        $container->loadFromExtension('pimcore_direct_edit', ['client_protocol' => 1]);
    }
};
