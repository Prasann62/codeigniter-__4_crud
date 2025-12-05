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
                    <div class="card-header flex justify-between items-center">
                        <div class="flex gap-2">
                            <input type="text" class="form-input w-48 rounded-md border-default-200 px-3 py-2 text-sm focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="search">
                            <button class="btn bg-default-200 text-default-800 hover:bg-default-300 transition-all">submit</button>
                        </div>
                        <a href="<?= base_url('staff/add') ?>" class="btn bg-default-200 text-default-800 hover:bg-default-300 transition-all">Add staff</a>
                    </div>
                    <div class="card-body">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-default-200 border border-default-200">
                                <thead class="bg-default-100">
                                    <tr>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">Id</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">Details</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">staff image</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">Address</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800 border-e border-default-200">staff role</th>
                                        <th class="px-4 py-3 text-start text-sm font-semibold text-default-800">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-default-200">
                                    <?php if (!empty($staffs) && is_array($staffs)): ?>
                                        <?php foreach ($staffs as $staff): ?>
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200"><?= esc($staff['id']) ?></td>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200">
                                                    <div class="flex flex-col gap-1">
                                                        <span class="font-medium text-default-800">staff Name : <?= esc($staff['staff_name']) ?></span>
                                                        <span>email : <?= esc($staff['email']) ?></span>
                                                        <span>password : <?= esc($staff['password']) ?></span>
                                                        <span>Mobile number : <?= esc($staff['mobile_number']) ?></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 border-e border-default-200">
                                                    <div class="size-20 bg-default-200 flex items-center justify-center text-default-400">
                                                        <i data-lucide="user" class="size-10"></i>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-default-600 border-e border-default-200"><?= esc($staff['address']) ?></td>
                                                <td class="px-4 py-3 border-e border-default-200">
                                                    <div class="flex flex-col gap-2">
                                                        <span class="btn btn-sm w-full bg-default-200 text-default-800 hover:bg-default-300"><?= esc($staff['staff_role']) ?></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="flex flex-col gap-2">
                                                        <button class="btn btn-sm w-full bg-default-200 text-default-800 hover:bg-default-300">view</button>
                                                        <button class="btn btn-sm w-full bg-default-200 text-default-800 hover:bg-default-300">Edit</button>
                                                        <button class="btn btn-sm w-full bg-default-200 text-default-800 hover:bg-default-300">Delete</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="px-4 py-3 text-center text-sm text-default-600">No staff found.</td>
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
