<?php

/*
 * GenerateTransactions.php
 * Copyright (c) 2025 james@firefly-iii.org
 *
 * This file is part of Firefly III (https://github.com/firefly-iii).
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

namespace App\Services\EnableBanking\Conversion\Routine;

use App\Models\ImportJob;
use App\Services\CSV\Conversion\Task\AbstractTask;
use App\Services\CSV\Conversion\Task\Accounts;
use App\Services\EnableBanking\Model\Transaction;
use App\Services\Shared\Configuration\Configuration;
use App\Services\Shared\Import\Routine\GetsDefaultAccount;
use App\Services\Shared\Import\Routine\GetsPrimaryCurrency;
use App\Support\Facades\Steam;
use App\Support\Http\CollectsAccounts;
use App\Support\Internal\DuplicateSafetyCatch;
use Carbon\Carbon;
use GrumpyDictator\FFIIIApiSupport\Exceptions\ApiHttpException;
use Illuminate\Support\Facades\Log;

/**
 * Class GenerateTransactions
 */
final class GenerateTransactions
{
    use CollectsAccounts;
    use DuplicateSafetyCatch;
    use GetsDefaultAccount;
    use GetsPrimaryCurrency;

    private array $accounts;
    private Configuration $configuration;
    private ImportJob $importJob;
    private array $targetAccounts;
    private array $targetTypes;
    private array $userAccounts;


    private array         $revenueAccountNames;
    private array         $revenueAccounts;
    private array         $revenuePaymentProcessors;

    private array         $expenseAccountNames;
    private array         $expenseAccounts;
    private array         $expensePaymentProcessors;

    public function __construct()
    {
        $this->targetAccounts = [];
        $this->targetTypes    = [];
        $this->userAccounts   = [];

        $this->expenseAccounts          = [];
        $this->expenseAccountNames      = [];
        $this->expensePaymentProcessors = [];

        $this->revenueAccountNames      = [];
        $this->revenueAccounts          = [];
        $this->revenuePaymentProcessors = [];

        bcscale(12);
    }

    /**
     * @throws ApiHttpException
     */
    public function collectTargetAccounts(): void
    {
        Log::debug('Enable Banking: Defer account search to trait.');

        $array = $this->collectAllTargetAccounts();
        $this->getPrimaryCurrency();
        foreach ($array as $number => $info) {
            $this->targetAccounts[$number] = $info['id'];
            $this->targetTypes[$number]    = $info['type'];
            $this->userAccounts[$number]   = $info;
        }

        // do the same for expense accounts.
        $array = $this->collectExpenseAccounts();
        foreach ($array as $number => $info) {
            $this->expenseAccounts[$number]          = $info['id'];
            $this->expenseAccountNames[$number]      = $info['name'];
            $this->targetTypes[$number]              = $info['type'];
            $this->expensePaymentProcessors[$number] = $info['is_payment_processor'];
        }
        // do the same for revenue accounts
        $array = $this->collectRevenueAccounts();
        foreach ($array as $number => $info) {
            $this->revenueAccounts[$number]          = $info['id'];
            $this->revenueAccountNames[$number]      = $info['name'];
            $this->targetTypes[$number]              = $info['type'];
            $this->revenuePaymentProcessors[$number] = $info['is_payment_processor'];
        }

        Log::debug(sprintf('EB: Collected %d target accounts.', count($this->targetAccounts)));
        Log::debug(sprintf('EB: Collected %d expense accounts.', count($this->expenseAccounts)));
        Log::debug(sprintf('EB: Collected %d revenue accounts.', count($this->revenueAccounts)));
    }

    public function getTransactions(array $transactions): array
    {
        $this->getDefaultAccount($this->configuration->getDefaultAccount());
        Log::debug('Now generate transactions.');
        $return = [];

        foreach ($transactions as $accountUid => $entries) {
            $total = count($entries);
            Log::debug(sprintf('Going to parse account %s with %d transaction(s).', $accountUid, $total));

            foreach ($entries as $index => $entry) {
                Log::debug(sprintf('[%s] [%d/%d] Parsing transaction', config('importer.version'), $index + 1, $total));
                $return[] = $this->generateTransaction($accountUid, $entry);
                Log::debug(sprintf('[%s] [%d/%d] Done parsing transaction.', config('importer.version'), $index + 1, $total));
            }
        }

        Log::debug('Done parsing transactions.');

        return $return;
    }

    private function generateTransaction(string $accountUid, Transaction $entry): array
    {
        Log::debug(sprintf('Enable Banking transaction: "%s" with amount %s %s', $entry->getDescription(), $entry->currencyCode, $entry->transactionAmount));

        $return                   = [
            'error_if_duplicate_hash' => $this->configuration->isIgnoreDuplicateTransactions(),
            'apply_rules'             => $this->configuration->isRules(),
            'fire_webhooks'           => $this->configuration->isWebhooks(),
            'transactions'            => [],
        ];

        $valueDate                = $entry->getValueDate();
        $transaction              = [
            'type'               => 'withdrawal',
            'date'               => $entry->getDate()->toW3cString(),
            'datetime'           => $entry->getDate()->toW3cString(),
            'amount'             => $entry->transactionAmount,
            'description'        => $entry->getCleanDescription(),
            'payment_date'       => $valueDate instanceof Carbon ? $valueDate->format('Y-m-d') : '',
            'order'              => 0,
            'currency_code'      => $entry->currencyCode,
            'tags'               => $entry->tags,
            'category_name'      => null,
            'category_id'        => null,
            'notes'              => $entry->getNotes(),
            'external_id'        => $entry->getTransactionId(),
            'internal_reference' => $entry->accountUid,
            'book_date'          => $entry->bookingDate instanceof Carbon ? $entry->bookingDate->toW3cString() : null,
            'process_date'       => $entry->valueDate instanceof Carbon ? $entry->valueDate->toW3cString() : null,
        ];

        if (1 === bccomp($entry->transactionAmount, '0')) {
            Log::debug('Amount is positive: assume transfer or deposit.');
            $transaction = $this->appendPositiveAmountInfo($accountUid, $transaction, $entry);
        }

        if (-1 === bccomp($entry->transactionAmount, '0')) {
            Log::debug('Amount is negative: assume transfer or withdrawal.');
            $transaction = $this->appendNegativeAmountInfo($accountUid, $transaction, $entry);
        }

        $return['transactions'][] = $transaction;

        // run the Accounts task.
        // Disabled this for #13327. Maybe it fixes #13180 but it causes other issues instead.
        // Plus, ApiSubmitter already has a check for invalid combinations that is not triggered for #13180.
        //        Log::debug('Will now run abstract tasks');
        //        $tasks                    = [Accounts::class];
        //
        //        /** @var string $task */
        //        foreach ($tasks as $task) {
        //            Log::debug(sprintf('Now running task %s', $task));
        //
        //            /** @var AbstractTask $object */
        //            $object = app($task);
        //            if ($object->requiresDefaultAccount()) {
        //                $object->setAccount($this->defaultAccount);
        //            }
        //            if ($object->requiresTransactionCurrency()) {
        //                $object->setTransactionCurrency($this->primaryCurrency);
        //            }
        //
        //            $return = $object->process($return);
        //        }

        // after everything has run, make sure all amounts are positive.
        foreach ($return['transactions'] as $index => $transaction) {
            if (!array_key_exists('amount', $return['transactions'][$index])) {
                Log::warning(sprintf('Transaction #%d has no amount, will set it to 0.', $index));
                $return['transactions'][$index]['amount'] = '0';
            }
            $return['transactions'][$index]['amount'] = Steam::positive($return['transactions'][$index]['amount']);
        }

        Log::debug(sprintf('[%s] Parsed Enable Banking transaction "%s".', config('importer.version'), $entry->getTransactionId()), $return);

        return $return;
    }

    private function appendPositiveAmountInfo(string $accountUid, array $transaction, Transaction $entry): array
    {
        Log::debug('appendPositiveAmountInfo');
        $transaction['type']           = 'deposit';
        $transaction['amount']         = $entry->transactionAmount;
        $transaction['destination_id'] = (int) $this->accounts[$accountUid];
        Log::debug(sprintf('Destination ID is now #%d', $transaction['destination_id']));

        // Set source info
        $sourceName                    = $entry->getSourceName();
        if ($this->configuration->isUseEntireOpposingAddress()) {
            $sourceName = $entry->getSourceNameWithAddress();
        }
        $sourceIban                    = $entry->getSourceIban();
        $sourceBban                    = $entry->getSourceBban();
        $bbanKey                       = sprintf('nr_%s', $sourceBban);

        if ('' !== (string) $sourceBban) {
            // check if BBAN is a match AND if the type is "asset".
            $match = array_key_exists($bbanKey, $this->targetAccounts) && array_key_exists($bbanKey, $this->targetTypes);
            if ($match) {
                Log::debug(sprintf('Matched source BBAN "nr_%s" to account #%d', $sourceBban, $this->targetAccounts[$bbanKey]));
                if ('asset' === $this->targetTypes[$bbanKey]) {
                    $transaction['source_id'] = $this->targetAccounts[$bbanKey];
                    $transaction['type']      = 'transfer';
                    Log::debug(sprintf('Matched source BBAN "nr_%s" to account #%d AND it is an asset account.', $sourceBban, $this->targetAccounts[$bbanKey]));
                    Log::debug(sprintf('Set source ID to #%d and type to "transfer"', $transaction['source_id']));
                }
                if ('asset' !== $this->targetTypes[$bbanKey]) {
                    Log::debug(sprintf(
                        'Matched source BBAN "nr_%s" to account #%d BUT it is a "%s" so ignore.',
                        $sourceBban,
                        $this->targetAccounts[$bbanKey],
                        $this->targetTypes[$bbanKey]
                    ));
                }
            }
            if (!$match) {
                Log::debug(sprintf('No match for source BBAN "nr_%s".', $sourceBban));
            }
        }

        if ('' !== (string) $sourceIban) {
            $transaction['source_iban'] = $sourceIban;
            Log::debug(sprintf('Set source iban to "%s"', $sourceIban));

            // Check if IBAN is a match. Will overrule BBAN match.
            $match                      = array_key_exists($sourceIban, $this->targetAccounts) && array_key_exists($sourceIban, $this->targetTypes);
            if ($match) {
                Log::debug(sprintf('Matched source IBAN "%s" to account #%d', $sourceIban, $this->targetAccounts[$sourceIban]));
                if ('asset' === $this->targetTypes[$sourceIban]) {
                    Log::debug(sprintf('Matched source IBAN "%s" to account #%d AND it is an asset account.', $sourceIban, $this->targetAccounts[$sourceIban]));
                    $transaction['source_id'] = $this->targetAccounts[$sourceIban];
                    $transaction['type']      = 'transfer';
                    Log::debug(sprintf('Set source ID to #%d and type to "transfer"', $transaction['source_id']));
                }
                if ('asset' !== $this->targetTypes[$sourceIban]) {
                    Log::debug(sprintf(
                        'Matched source IBAN "%s" to account #%d BUT it is a "%s", so ignore.',
                        $sourceIban,
                        $this->targetAccounts[$sourceIban],
                        $this->targetTypes[$sourceIban]
                    ));
                }
            }
            if (!$match) {
                Log::debug(sprintf('No match for source IBAN "%s".', $sourceIban));
            }
        }

        if (null !== $sourceName) {
            $transaction['source_name'] = $sourceName;
        }
        if (null === $sourceName && (!array_key_exists('source_id', $transaction) || null === $transaction['source_id'])) {
            $transaction['source_name'] = '(unknown source)';
        }

        $transaction                   = $this->positiveTransactionSafetyCatch($transaction, (string) $entry->getSourceName(), (string) $entry->getSourceIban());

        Log::debug(sprintf(
            'destination_id = %d, source_name = "%s", source_iban = "%s", source_id = "%s"',
            $transaction['destination_id'] ?? '',
            $transaction['source_name'] ?? '',
            $transaction['source_iban'] ?? '',
            $transaction['source_id'] ?? ''
        ));

        return $transaction;
    }

    private function appendNegativeAmountInfo(string $accountUid, array $transaction, Transaction $entry): array
    {
        Log::debug('appendNegativeAmountInfo');
        $transaction['amount']    = $entry->transactionAmount; // #13327 do not make amount positive.
        $transaction['source_id'] = (int) $this->accounts[$accountUid];
        Log::debug(sprintf('Source ID is now #%d', $transaction['source_id']));

        // Set destination info
        $destName                 = $entry->getDestinationName();
        Log::debug(sprintf('Destination name is now "%s"', $destName));
        if ($this->configuration->isUseEntireOpposingAddress()) {
            $destName = $entry->getDestinationNameWithAddress();
            Log::debug(sprintf('Destination name is now "%s"', $destName));
        }
        $destIban                 = $entry->getDestinationIban();
        $destBban                 = $entry->getDestinationBban();
        $bbanKey                  = sprintf('nr_%s', $destBban);
        Log::debug(sprintf('Destination iban is "%s", destination bban is "%s"', $destIban, $destBban));

        if ('' !== (string) $destBban) {
            // check if BBAN is a match (in case there is an IBAN in the BBAN field).
            $match = array_key_exists($bbanKey, $this->targetAccounts) && array_key_exists($bbanKey, $this->targetTypes);
            if ($match) {
                Log::debug(sprintf('Matched destination BBAN "nr_%s" to account #%d', $destBban, $this->targetAccounts[$bbanKey]));
                if ('asset' === $this->targetTypes[$bbanKey]) {
                    Log::debug(sprintf(
                        'Matched destination BBAN "nr_%s" to account #%d AND its an asset account.',
                        $destBban,
                        $this->targetAccounts[$bbanKey]
                    ));
                    $transaction['destination_id'] = $this->targetAccounts[$bbanKey];
                    $transaction['type']           = 'transfer';
                    Log::debug(sprintf('Set destination ID to #%d and type to "transfer".', $transaction['destination_id']));
                }
                if ('asset' !== $this->targetTypes[$bbanKey]) {
                    Log::debug(sprintf(
                        'Matched destination BBAN "nr_%s" to account #%d BUT its an "%s" so ignore.',
                        $destBban,
                        $this->targetAccounts[$bbanKey],
                        $this->targetTypes[$bbanKey]
                    ));
                }
            }
            if (!$match) {
                Log::debug(sprintf('No match for destination BBAN "nr_%s".', $destBban));
            }
        }

        // Check if IBAN is a match, will overrule BBAN.
        if ('' !== (string) $destIban) {
            $transaction['destination_iban'] = $destIban;
            Log::debug(sprintf('Set destination iban to "%s"', $destIban));
            $match                           = array_key_exists($destIban, $this->targetAccounts) && array_key_exists($destIban, $this->targetTypes);
            if ($match) {
                Log::debug(sprintf('Matched source IBAN "%s" to account #%d', $destIban, $this->targetAccounts[$destIban]));
                if ('asset' === $this->targetTypes[$destIban]) {
                    Log::debug(sprintf(
                        'Matched source IBAN "%s" to account #%d AND its a "%s"',
                        $destIban,
                        $this->targetAccounts[$destIban],
                        $this->targetTypes[$destIban]
                    ));
                    $transaction['destination_id'] = $this->targetAccounts[$destIban];
                    $transaction['type']           = 'transfer';
                    Log::debug(sprintf('Set destination ID to #%d and type to "transfer".', $transaction['destination_id']));
                }

                if ('asset' !== $this->targetTypes[$destIban]) {
                    Log::debug(sprintf(
                        'Matched source IBAN "%s" to account #%d BUT its a "%s" so ignore',
                        $destIban,
                        $this->targetAccounts[$destIban],
                        $this->targetTypes[$destIban]
                    ));
                }
            }
            if (!$match) {
                Log::debug(sprintf('No match for destination IBAN "%s".', $destIban));
            }
        }

        if (null !== $destName) {
            $transaction['destination_name'] = $destName;
            Log::debug(sprintf('Set destination name to "%s"', $destName));
        }
        if (null === $destName && (!array_key_exists('destination_id', $transaction) || null === $transaction['destination_id'])) {
            $transaction['destination_name'] = '(unknown destination)';
            Log::debug('Set destination name to(!) "(unknown destination)"');
        }

        $transaction              = $this->negativeTransactionSafetyCatch($transaction, (string) $entry->getDestinationName(), (string) $entry->getDestinationIban());

        Log::debug(sprintf(
            'source_id = %d, destination_id = "%s", destination_name = "%s", destination_iban = "%s"',
            $transaction['source_id'],
            $transaction['destination_id'] ?? '',
            $transaction['destination_name'] ?? '',
            $transaction['destination_iban'] ?? ''
        ));

        return $transaction;
    }

    public function getUserAccounts(): array
    {
        return $this->userAccounts;
    }

    public function setImportJob(ImportJob $importJob): void
    {
        $importJob->refreshInstanceIdentifier();
        $this->importJob     = $importJob;
        $this->configuration = $importJob->getConfiguration();
        $this->accounts      = $this->configuration->getAccounts();
    }
}
