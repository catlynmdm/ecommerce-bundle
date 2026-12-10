<?php

declare(strict_types=1);

/**
 * Pimcore
 *
 * This source file is available under two different licenses:
 * - GNU General Public License version 3 (GPLv3)
 * - Pimcore Commercial License (PCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (http://www.pimcore.org)
 *  @license    http://www.pimcore.org/license     GPLv3 and PCL
 */

namespace Catlyn\EcommerceBundle\EventListener\Frontend;

use Catlyn\Bundle\CoreBundle\EventListener\Traits\CatlynContextAwareTrait;
use Catlyn\Bundle\CoreBundle\EventListener\Traits\PreviewRequestTrait;
use Catlyn\Bundle\CoreBundle\EventListener\Traits\ResponseInjectionTrait;
use Catlyn\EcommerceBundle\Tracking\Tracker\GoogleTagManager;
use Catlyn\EcommerceBundle\Tracking\TrackingManager;
use Catlyn\Bundle\GoogleMarketingBundle\Event\GoogleTagManagerEvents;
use Catlyn\Bundle\GoogleMarketingBundle\Model\Event\TagManager\CodeEvent;
use Catlyn\Bundle\GoogleMarketingBundle\Tracker\Tracker;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Twig\Environment;

class TrackingCodeSubscriber implements EventSubscriberInterface
{
    use ResponseInjectionTrait;
    use CatlynContextAwareTrait;
    use PreviewRequestTrait;

    protected TrackingManager $trackingManager;

    /** @var Environment * */
    protected Environment $twig;

    private bool $enabled = true;

    public function __construct(TrackingManager $trackingManager, Environment $twig)
    {
        $this->trackingManager = $trackingManager;
        $this->twig = $twig;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            GoogleTagManagerEvents::CODE_HEAD => ['onCodeHead'],
        ];
    }

    public function onCodeHead(CodeEvent $event): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        $activeTrackers = $this->trackingManager->getActiveTrackers();

        foreach ($activeTrackers as $activeTracker) {
            if ($activeTracker instanceof GoogleTagManager) {
                $trackedCodes = $activeTracker->getTrackedCodes();

                if (empty($trackedCodes) || ! is_array($trackedCodes)) {
                    return;
                }

                $block = $event->getBlock(Tracker::BLOCK_BEFORE_SCRIPT_TAG);

                $code = $this->twig->render(
                    '@CatlynGoogleMarketing/Analytics/Tracking/GoogleTagManager/dataLayer.html.twig',
                    ['trackedCodes' => $trackedCodes]
                );

                $block->prepend($code);
            }
        }
    }

    public function disable(): void
    {
        $this->enabled = false;
    }

    public function enable(): void
    {
        $this->enabled = true;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }
}
