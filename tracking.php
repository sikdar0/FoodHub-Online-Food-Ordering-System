<?php

if (!isset($order['status'])) {
    return;
}

$trackingStages = [
    'Pending' => 'Order Received',
    'Preparing' => 'Preparing Food',
    'Delivered' => 'Delivered'
];

$currentStatus = $order['status'];

$currentStage = array_search(
    $currentStatus,
    array_keys($trackingStages),
    true
);
?>

<div class="tracking-box">

    <h3>Track Your Order</h3>

    <?php if ($currentStatus === 'Cancelled'): ?>

        <div class="tracking-cancelled">
            ❌ Your order has been cancelled.
        </div>

    <?php else: ?>

        <div class="tracking-steps">

            <?php
            $step = 0;

            foreach ($trackingStages as $status => $label):

                $completed = $currentStage !== false
                             && $step <= $currentStage;
            ?>

                <div class="tracking-step <?= $completed ? 'completed' : '' ?>">

                    <div class="step-circle">

                        <?= $completed ? '✓' : $step + 1 ?>

                    </div>

                    <p><?= e($label) ?></p>

                </div>

            <?php
                $step++;
            endforeach;
            ?>

        </div>

        <p class="tracking-message">

            <?php if ($currentStatus === 'Pending'): ?>

                Your order has been received.

            <?php elseif ($currentStatus === 'Preparing'): ?>

                Your food is being prepared.

            <?php elseif ($currentStatus === 'Delivered'): ?>

                Your food has been delivered. Enjoy!

            <?php endif; ?>

        </p>

    <?php endif; ?>

</div>