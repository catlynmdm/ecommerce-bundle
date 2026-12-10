<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Twig;

use Catlyn\EcommerceBundle\Tracking\TrackingManagerInterface;
use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Prints the dataLayer calls collected by the active trackers. Put
 * {{ catlyn_ecommerce_tracking_codes() }} in the <head>, before the Tag Manager snippet.
 */
final class TrackingExtension extends AbstractExtension
{
    public function __construct(private readonly TrackingManagerInterface $trackingManager)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('catlyn_ecommerce_tracking_codes', $this->trackingCodes(...), [
                'needs_environment' => true,
                'is_safe' => ['html'],
            ]),
        ];
    }

    public function trackingCodes(Environment $twig): string
    {
        $codes = trim($this->trackingManager->getTrackedCodes());

        return $codes === '' ? '' : $twig->render('@CatlynEcommerce/Tracking/data_layer.html.twig', ['codes' => $codes]);
    }
}
