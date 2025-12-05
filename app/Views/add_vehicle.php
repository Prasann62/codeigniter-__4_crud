<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Vehicle Management</h4>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="grid grid-cols-1 gap-6">
                                
            

                                <div class="grid grid-cols-12 gap-4 items-center">
                                    <label for="vehicle_type" class="col-span-12 md:col-span-3 block text-sm font-medium text-default-900">Vehicle Type</label>
                                    <div class="col-span-12 md:col-span-9">
                                        <input type="text" id="vehicle_type" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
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
