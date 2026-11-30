<?= view('templates/header', ['title' => $title]) ?>

<h1>Welcome to the Point-of-Sale System</h1>
<p>This is the first version of our POS system, built with CodeIgniter 4.</p>
<ul>
    <li><a href="<?= base_url('customers') ?>">View Customer Accounts</a></li>
    <li><a href="<?= base_url('users') ?>">View User Accounts</a></li>
    <li><a href="<?= base_url('about') ?>">About this system</a></li>
</ul>

<?= view('templates/footer') ?>
