<?php

declare(strict_types=1);

namespace Services;

use Helpers\Decimal;

final class Fifo
{
    public static function invoicePo(array $allocated): string
    {
        $po = $allocated[0]['po'] ?? '';
        foreach ($allocated as $line) {
            if (($line['po'] ?? '') !== $po) return '';
        }
        return $po;
    }

    public static function calculate(array $draft, array $sources, bool $customerOnly = false): array
    {
        requireSafe(($customerOnly || (is_string($draft['po']) && trim($draft['po']) !== '')) && $draft['customer'] !== ''
            && $draft['lines'] && ($date = \DateTimeImmutable::createFromFormat('!Y-m-d', $draft['txn_date']))
            && $date->format('Y-m-d') === $draft['txn_date'], 'Incomplete draft.');
        if ($customerOnly) {
            $sources = array_values(array_filter($sources, static fn($s) => $s['compatible'] && $s['customer'] === $draft['customer']));
        }
        $unique = [];
        foreach ($sources as $source) {
            if (
                $source['customer'] !== $draft['customer'] || (!$customerOnly && $source['po'] !== $draft['po'])
                || $source['deleted'] || $source['closed'] || $source['order_closed']
            ) continue;
            $wanted = false;
            foreach ($draft['lines'] as $line) {
                if ($line['item'] === $source['item'] && $line['unit'] === $source['unit']) {
                    $wanted = true;
                    break;
                }
            }
            if (!$wanted) continue;
            foreach (['txn', 'line_id', 'edit_seq', 'created', 'txn_date'] as $field) {
                requireSafe(
                    is_string($source[$field] ?? null) && trim($source[$field]) !== '',
                    'Incomplete source identity or FIFO ordering.'
                );
            }
            $id = json_encode([$source['txn'], $source['line_id']], JSON_THROW_ON_ERROR);
            requireSafe(!isset($unique[$id]), 'Repeated source line identity.');
            $unique[$id] = true;
        }
        usort($sources, static fn($a, $b) =>
        strcmp($a['txn_date'], $b['txn_date']) ?: strcmp($a['created'], $b['created'])
            ?: strcmp($a['txn'], $b['txn']) ?: (int)$a['pos'] <=> (int)$b['pos']);
        $available = $allocated = $shortages = [];
        $currency = null;
        $estimate = '0';
        foreach ($draft['lines'] as $index => $request) {
            $needed = Decimal::check($request['qty']);
            requireSafe(bccomp($needed, '0', 10) > 0 && $request['item'] !== '', 'Invalid request line.');
            foreach ($sources as $s) {
                if (
                    $s['customer'] !== $draft['customer'] || (!$customerOnly && $s['po'] !== $draft['po'])
                    || $s['item'] !== $request['item'] || $s['unit'] !== $request['unit']
                    || $s['deleted'] || $s['order_closed'] || $s['closed']
                ) continue;
                requireSafe(
                    $s['compatible'] && $s['txn'] !== '' && $s['line_id'] !== '' && $s['edit_seq'] !== ''
                        && $s['created'] !== '' && $s['txn_date'] !== '' && $s['pos'] > 0,
                    'Incomplete or unsupported source. Review in QuickBooks.'
                );
                $key = json_encode([$s['txn'], $s['line_id']], JSON_THROW_ON_ERROR);
                $original = bcsub(Decimal::check($s['qty']), Decimal::check($s['invoiced']), 10);
                requireSafe(bccomp($s['invoiced'], '0', 10) >= 0, 'Invalid fulfillment quantity.');
                $left = $available[$key] ?? $original;
                if (bccomp($left, '0', 10) <= 0) continue;
                $rate = Decimal::check($s['rate'], 12);
                requireSafe(bccomp($rate, '0', 12) >= 0, 'Unsupported rate.');
                $currency ??= $s['currency'];
                requireSafe($currency === $s['currency'], 'Mixed currencies require review.');
                $take = bccomp($left, $needed, 10) < 0 ? $left : $needed;
                $amount = bcmul($take, $rate, 22);
                $available[$key] = bcsub($left, $take, 10);
                $needed = bcsub($needed, $take, 10);
                $estimate = bcadd($estimate, $amount, 22);
                $line = array_intersect_key($s, array_flip([
                    'customer',
                    'po',
                    'txn',
                    'ref',
                    'txn_date',
                    'created',
                    'edit_seq',
                    'line_id',
                    'item',
                    'site',
                    'tax_code',
                    'unit',
                    'currency'
                ]));
                $allocated[] = $line + [
                    'pos' => $index + 1,
                    'source_pos' => (int)$s['pos'],
                    'available' => Decimal::display($original),
                    'invoiced' => Decimal::display($s['invoiced']),
                    'qty' => Decimal::display($take),
                    'rate' => Decimal::display($rate),
                    'estimate' => Decimal::display($amount)
                ];
                if (bccomp($needed, '0', 10) === 0) break;
            }
            if (bccomp($needed, '0', 10) > 0) $shortages[] = [
                'pos' => $index + 1,
                'item' => $request['item'],
                'unit' => $request['unit'],
                'missing' => Decimal::display($needed)
            ];
        }
        return [
            'allocated' => $allocated,
            'shortages' => $shortages,
            'estimate' => Decimal::display($estimate),
            'currency' => $currency,
            'invoice_date' => $draft['txn_date']
        ];
    }
}
