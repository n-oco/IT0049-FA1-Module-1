<?= view('templates/header', ['title' => $title]) ?>

<h1>About</h1>
<p>
    This Point-of-Sale (POS) system is a four-page CodeIgniter 4 website. The
    Customer Accounts and User Accounts pages currently use static PHP arrays
    as a temporary data source; no database is involved yet.
</p>
<p><a href="<?= base_url('/') ?>">&larr; Back to Home</a></p>

<?= view('templates/footer') ?>
