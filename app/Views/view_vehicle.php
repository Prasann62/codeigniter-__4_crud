<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header flex justify-between items-center">
                        <h4 class="card-title">Vehicle List</h4>
                        <a href="<?= base_url('vehicle/create') ?>" class="btn bg-primary text-white">Add Vehicle</a>
                    </div>
                    <div class="card-body">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-default-200 border border-default-200">
                                <thead class="bg-default-50">
                                    <tr>
                                         <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Vehicle Id</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Vehicle Name</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-default-200">
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">V-001</td>
                                        <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">Innova Crysta</td>
                                        <td class="px-4 py-3 text-sm text-default-600">
                                            <div class="flex gap-2">
                                                <button class="btn btn-sm bg-default-200 text-default-800 hover:bg-default-300">Edit</button>
                                                <button class="btn btn-sm bg-red-500 text-white hover:bg-red-600">Delete</button>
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
