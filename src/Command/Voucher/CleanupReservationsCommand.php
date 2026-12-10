<?php
declare(strict_types=1);

/**
 * Catlyn
 *
 * This source file is available under the GNU General Public License version 3 (GPLv3).
 * Full copyright and license information is available in LICENSE.md and NOTICE.md
 * which are distributed with this source code.
 */

namespace Catlyn\EcommerceBundle\Command\Voucher;

use Catlyn\EcommerceBundle\Factory;
use Catlyn\Console\AbstractCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * @internal
 */
class CleanupReservationsCommand extends AbstractCommand
{
    protected function configure(): void
    {
        $this->setName('ecommerce:voucher:cleanup-reservations');
        $this->setDescription('Cleans the token reservations due to sysConfig duration settings');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->output->writeln('<comment>*</comment> Cleaning up <info>reservations</info>');
        Factory::getInstance()->getVoucherService()->cleanUpReservations();

        return 0;
    }
}
