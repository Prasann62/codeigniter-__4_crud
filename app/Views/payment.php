<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Payment</h4>
                    </div>
                    <div class="card-body">
                        <p>Payment Page Content</p>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->include('includes/footer'); ?>

    </div>
</div>

<?= $this->include('includes/scripts'); ?>
