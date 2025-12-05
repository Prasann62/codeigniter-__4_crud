<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header flex justify-between items-center">
                        <div class="flex gap-2">
                            <input type="text" class="form-input w-48 rounded-md border-default-200 px-3 py-2 text-sm focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="search">
                            <button class="btn bg-default-200 text-default-800 hover:bg-default-300 transition-all">submit</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-default-200 border border-default-200">
                                <thead class="bg-default-100">
                                    <tr>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">Id</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">date</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">Details</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">Amount Now Paying</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">Total amount</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800">invoice download</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-default-200">
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">1</td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200"></td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">
                                            <div class="flex flex-col gap-1">
                                                <span class="font-medium text-default-800">Client Name: XXX</span>
                                                <span>Name: XXX</span>
                                                <span>Regisgter Number: XXX</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">00000</td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">00000</td>
                                        <td class="px-4 py-3">
                                            <div class="flex gap-2 items-center">
                                                <button class="btn btn-sm bg-default-200 text-default-800 hover:bg-default-300 h-16 w-20 whitespace-normal">pdf download</button>
                                                <div class="flex flex-col gap-2">
                                                     <button class="btn btn-sm bg-default-200 text-default-800 hover:bg-default-300">view</button>
                                                     <button class="btn btn-sm bg-default-200 text-default-800 hover:bg-default-300">Edit</button>
                                                </div>
                                            </div>
                                        </td>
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
