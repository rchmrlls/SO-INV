<?php

declare(strict_types=1);
require __DIR__ . '/fifo.php';

use Services\Reconcile;

$a = $result['allocated'][0];
$actual = ['site' => 'Other', 'amount' => '11', 'rate' => '1', 'qty' => '5'] + $a;
$issues = Reconcile::compare([$request], [$a], [$actual], [], []);
requireSafe(count($issues) === 6, 'Expected link, site, quantity, rate, amount and fulfillment findings.');
echo "Six discrepancies flagged\n";

$inv=['subtotal'=>'100','tax'=>'12','amount'=>'112'];
requireSafe(!Reconcile::amounts('100',$inv),'Expected tax flagged.');
requireSafe(count(Reconcile::amounts('99',['amount'=>'114']+$inv))===2,'Amount mismatch missed.');
requireSafe(Reconcile::amounts('100',['amount'=>null]+$inv)===['Official invoice total unavailable'],'Total fabricated.');
echo "Tax, unexpected difference and absent total distinguished\n";
