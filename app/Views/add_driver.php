<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Add Driver</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('driver/store') ?>" method="post" enctype="multipart/form-data">
                            <div class="grid grid-cols-1 gap-6">
                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="driver_name" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Driver Name</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="driver_name" name="driver_name" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="contact_number" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Contact Number</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="contact_number" name="contact_number" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="vehicle_type" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Vehicle Type</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="vehicle_type" name="vehicle_type" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="vehicle_number" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Vehicle Number</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="vehicle_number" name="vehicle_number" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="vehicle_image" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Vehicle Image</label>
                                    <div class="col-span-12 md:col-span-9 flex items-center gap-4">
                                        <label class="btn bg-default-200 text-default-800 hover:bg-default-300 transition-all cursor-pointer">
                                            Choose File
                                            <input type="file" id="vehicle_image" name="vehicle_image" class="hidden">
                                        </label>
                                        <span class="text-sm text-default-500">No File Chosen</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="driver_image" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Upload Driver Image</label>
                                    <div class="col-span-12 md:col-span-9 flex items-center gap-4">
                                        <label class="btn bg-default-200 text-default-800 hover:bg-default-300 transition-all cursor-pointer">
                                            Choose File
                                            <input type="file" id="driver_image" name="driver_image" class="hidden">
                                        </label>
                                        <span class="text-sm text-default-500">No File Chosen</span>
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
