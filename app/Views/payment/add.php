<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Payments</h4>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="grid grid-cols-1 gap-6">
                                <div class="grid grid-cols-12 gap-4 items-start">
                                    <div class="col-span-12 md:col-span-6">
                                        <div class="grid grid-cols-12 gap-4 items-center">
                                            <label for="client_name" class="col-span-12 md:col-span-4 block text-sm font-medium text-default-900">Client Name</label>
                                            <div class="col-span-12 md:col-span-8">
                                                <select id="client_name" name="client_id" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                                    <option value="" data-contact="">-- Select client --</option>
                                                    <?php if (! empty($clients) && is_array($clients)): ?>
                                                        <?php foreach ($clients as $client): ?>
                                                            <option value="<?= esc($client['id'] ?? '') ?>" data-contact="<?= esc($client['contact_number'] ?? '') ?>"><?= esc($client['name'] ?? '') ?><?= isset($client['contact_number']) ? ' - ' . esc($client['contact_number']) : '' ?></option>
                                                        <?php endforeach ?>
                                                    <?php endif ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-span-12 md:col-span-6">
                                        <div class="grid grid-cols-12 gap-4 items-center">
                                            <label for="contact_number" class="col-span-12 md:col-span-4 block text-sm font-medium text-default-900">Contact Number</label>
                                            <div class="col-span-12 md:col-span-8">
                                                <input type="text" id="contact_number" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="total_amount" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Payment Total Amount</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="total_amount" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600 bg-default-100" readonly>
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="balance" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Balance</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="balance" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600 bg-default-100" readonly>
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="amount_paying" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Amount Now Paying</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="amount_paying" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-center">
                                <button type="submit" class="btn bg-default-300 text-default-800 hover:bg-default-400 transition-all px-10">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->include('includes/footer'); ?>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var clientSelect = document.getElementById('client_name');
    var contactInput = document.getElementById('contact_number');
    if (! clientSelect || ! contactInput) return;

    clientSelect.addEventListener('change', function() {
        var selected = this.selectedOptions && this.selectedOptions[0];
        var contact = selected ? selected.dataset.contact || '' : '';
        contactInput.value = contact;
    });
});
</script>
<?= $this->include('includes/scripts'); ?>
