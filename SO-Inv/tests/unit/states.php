<?php

declare(strict_types=1);

use Services\Drafts;

require dirname(__DIR__, 2) . '/app/bootstrap.php';
foreach (['Posted', 'Processing', 'Verification Required', 'Cancelled'] as $state) {
    try {
        Drafts::transition($state, 'Draft');
        throw new RuntimeException('Locked state editable.');
    } catch (DomainException) {
    }
}
Drafts::transition('Ready', 'Processing');
Drafts::transition('Processing', 'Verification Required');
echo "Draft transition checks passed\n";
