<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

       <main class="p-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Assign Vehicle</h4>
                </div>
                <div class="p-6">
                    <form action="#" method="post">
                        <div class="grid grid-cols-1 gap-6 mb-6 max-w-3xl">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label for="client_name" class="block text-sm font-medium text-default-700 mb-2 md:mb-0">Client Name</label>
                                <div class="md:col-span-2">
                                    <select id="client_name" name="client_name" class="form-select w-full rounded border-default-200 px-4 py-2.5 focus:border-primary focus:ring-primary">
                                        <option value="">Select Client</option>
                                        <option value="client1">Suresh , 99999 00000</option>
                                        <option value="client2">Ramesh , 88888 00000</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label for="driver_name" class="block text-sm font-medium text-default-700 mb-2 md:mb-0">Driver Name</label>
                                <div class="md:col-span-2">
                                    <select id="driver_name" name="driver_name" class="form-select w-full rounded border-default-200 px-4 py-2.5 focus:border-primary focus:ring-primary">
                                        <option value="">Select Driver</option>
                                        <option value="driver1">Driver 1</option>
                                        <option value="driver2">Driver 2</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label for="contact_number" class="block text-sm font-medium text-default-700 mb-2 md:mb-0">Contact Number</label>
                                <div class="md:col-span-2">
                                    <input type="text" id="contact_number" name="contact_number" class="form-input w-full rounded border-default-200 px-4 py-2.5 bg-default-100 text-default-500 cursor-not-allowed" placeholder="Auto Fill" readonly>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label for="vehicle_type" class="block text-sm font-medium text-default-700 mb-2 md:mb-0">Vechicle Type</label>
                                <div class="md:col-span-2">
                                    <input type="text" id="vehicle_type" name="vehicle_type" class="form-input w-full rounded border-default-200 px-4 py-2.5 bg-default-100 text-default-500 cursor-not-allowed" placeholder="Auto Fill" readonly>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label for="vehicle_number" class="block text-sm font-medium text-default-700 mb-2 md:mb-0">Vechicle Number</label>
                                <div class="md:col-span-2">
                                    <input type="text" id="vehicle_number" name="vehicle_number" class="form-input w-full rounded border-default-200 px-4 py-2.5 bg-default-100 text-default-500 cursor-not-allowed" placeholder="Auto Fill" readonly>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label for="start_date" class="block text-sm font-medium text-default-700 mb-2 md:mb-0">Program Start Date</label>
                                <div class="md:col-span-2">
                                    <input type="text" id="start_date" name="start_date" class="form-input w-full rounded border-default-200 px-4 py-2.5 bg-default-100 text-default-500 cursor-not-allowed" placeholder="Auto Fill" readonly>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label for="end_date" class="block text-sm font-medium text-default-700 mb-2 md:mb-0">Program End Date</label>
                                <div class="md:col-span-2">
                                    <input type="text" id="end_date" name="end_date" class="form-input w-full rounded border-default-200 px-4 py-2.5 bg-default-100 text-default-500 cursor-not-allowed" placeholder="Auto Fill" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-start md:ml-[33.33%]">
                            <button type="submit" class="btn bg-default-300 text-default-900 hover:bg-default-400 px-6 py-2 rounded text-base font-medium">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <?= $this->include('includes/footer'); ?>

    </div>
</div>

<?= $this->include('includes/scripts'); ?>
</body>
</html>
