<?php
include("classes/Account.php");
include("classes/Customer.php");

$accounts = array(
    new Account(23451001, "Savings", 500000),
    new Account(26781002, "Checking", -150),
    new Account(29741004, "Investment", 20000),
    new Account(22451003, "Payroll", 17000)
);

$customer = new Customer("Jorlyn", "Pangilinan", $accounts);
?>

<?php include "includes/header.php"; ?>

<div class="container">
        <h2>Name: <?= $customer->getFullName(); ?></h2>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach($customer->getAccounts() as $account): ?>
            <tr>
                <td><?= $account->getNumber(); ?></td>
                <td><?= $account->getType(); ?></td>

                <?php if($account->getBalance() >= 0): ?>
                    <td class="credit">₱<?= number_format($account->getBalance(), 2); ?></td>
                <?php else: ?>
                    <td class="overdrawn">₱<?= number_format($account->getBalance(), 2); ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include "includes/footer.php"; ?>