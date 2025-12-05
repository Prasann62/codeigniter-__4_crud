<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Assign Vehicle</h4>
                    </div>
                    <div class="card-body">
                        <div class="flex gap-4 mb-6">
                            <input type="text" placeholder="search" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-64 focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                            <button class="btn bg-default-100 border border-default-200 text-default-800 hover:bg-default-200 transition-all">submit</button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-default-200 border border-default-200">
                                <thead class="bg-default-50">
                                    <tr>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Id</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">date</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Details</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">start and end date</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-default-200">
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">1</td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200"></td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">
                                            <div class="flex flex-col gap-1">
                                                <span>Client Name: XXX</span>
                                                <span>vechicle Number: XXX</span>
                                                <span>vehicle type: XXX</span>
                                                <span>driver Name r: XXX</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">xxxxxx</td>
                                        <td class="px-4 py-3 text-sm text-default-600">Not accepted</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->include('includes/footer'); ?>

    </div>
</div>

<?= $this->include('includes/scripts'); ?>
