<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Add Staff</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('staff/store') ?>" method="post">
                            <div class="grid grid-cols-1 gap-6">
                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="staff_name" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Staff Name</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="staff_name" name="staff_name" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="role" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Staff Role</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <select id="role" name="staff_role" class="form-select rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                            <option value="staff">Staff</option>
                                            <option value="manager">Manager</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="email" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Email</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="email" id="email" name="email" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="password" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Password</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="password" id="password" name="password" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="mobile_number" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Mobile Number</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="mobile_number" name="mobile_number" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-start">
                                    <label for="address" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900 pt-2">Address</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <textarea id="address" name="address" rows="4" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600"></textarea>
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

<?= $this->include('includes/scripts'); ?>
