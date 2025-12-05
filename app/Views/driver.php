<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success mb-4 bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-body">
                        <div class="flex gap-4 mb-6">
                            <input type="text" placeholder="search" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-64 focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                            <button class="btn bg-white border border-default-200 text-default-800 hover:bg-default-50 transition-all">submit</button>
                            <a href="<?= base_url('driver/add') ?>" class="btn bg-primary text-white"> Add Driver</a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-default-200 border border-default-200">
                                <thead class="bg-default-50">
                                    <tr>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Id</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Date</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Details</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Driver Image</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Vehicle Image</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900 border-e border-default-200">Vehicle Type and Number</th>
                                        <th class="px-4 py-3 text-start text-sm font-medium text-default-900">Vehicle Id</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-default-200">
                                    <?php if (!empty($drivers) && is_array($drivers)): ?>
                                        <?php foreach ($drivers as $driver): ?>
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200"><?= esc($driver['id']) ?></td>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200"><?= esc($driver['created_at']) ?></td>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">
                                                    <div>driver Name: <?= esc($driver['driver_name']) ?></div>
                                                    <div>contact Number: <?= esc($driver['contact_number']) ?></div>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">
                                                    <?php if ($driver['driver_image']): ?>
                                                        <img src="<?= base_url('uploads/drivers/' . $driver['driver_image']) ?>" alt="Driver Image" class="size-20 object-cover rounded">
                                                    <?php else: ?>
                                                        <div class="w-20 h-20 bg-default-200 flex items-center justify-center relative">
                                                            <div class="absolute inset-0 border border-default-400" style="clip-path: polygon(0 0, 100% 100%, 0 100%, 100% 0);"></div>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">
                                                    <?php if ($driver['vehicle_image']): ?>
                                                        <img src="<?= base_url('uploads/vehicles/' . $driver['vehicle_image']) ?>" alt="Vehicle Image" class="size-20 object-cover rounded">
                                                    <?php else: ?>
                                                        <div class="w-20 h-20 bg-default-200 flex items-center justify-center relative">
                                                            <div class="absolute inset-0 border border-default-400" style="clip-path: polygon(0 0, 100% 100%, 0 100%, 100% 0);"></div>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">
                                                    <?= esc($driver['vehicle_type']) ?> - <?= esc($driver['vehicle_number']) ?>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-default-600"></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="px-4 py-3 text-center text-sm text-default-600">No drivers found.</td>
                                        </tr>
                                    <?php endif; ?>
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
