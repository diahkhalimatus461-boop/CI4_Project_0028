
<?= $this->include('layout/header') ?>

<?= $this->include('layout/sidebar') ?>

<div class="main-area">

    <?= $this->include('layout/topbar') ?>

    <main class="content">
        <?= $content ?? '' ?>
    </main>

    <?= $this->include('layout/footer') ?>

</div>
</div>
</body>
</html>
