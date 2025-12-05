<?= $this->include('includes/head'); ?>

<div class="wrapper">

    <?= $this->include('includes/sidebar'); ?>

    <div class="page-content min-h-screen flex flex-col">

        <?= $this->include('includes/header'); ?>

        <div class="p-6">
            <div class="grid grid-cols-1 gap-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">new  Enquiry</h4>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('enquiry/store') ?>" method="post" enctype="multipart/form-data">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="date_of_contact" class="block text-sm font-medium text-default-900 mb-2">Date Of Contact</label>
                                    <input type="date" id="date_of_contact" name="date_of_contact" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                </div>
                                <div>
                                    <label for="name" class="block text-sm font-medium text-default-900 mb-2">Name</label>
                                    <input type="text" id="name" name="name" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="Name">
                                </div>
                                <div>
                                    <label for="contact_1" class="block text-sm font-medium text-default-900 mb-2">Contact 1</label>
                                    <input type="text" id="contact_1" name="contact_1" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="Contact 1">
                                </div>
                                <div>
                                    <label for="contact_2" class="block text-sm font-medium text-default-900 mb-2">Contact 2</label>
                                    <input type="text" id="contact_2" name="contact_2" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="Contact 2">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-default-900 mb-2">Email</label>
                                    <input type="email" id="email" name="email" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="Email">
                                </div>
                                <div>
                                    <label for="itinerary" class="block text-sm font-medium text-default-900 mb-2">Itinerary</label>
                                    <input type="text" id="itinerary" name="itinerary" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="Itinerary">
                                </div>
                                <div>
                                    <label for="program_start_date" class="block text-sm font-medium text-default-900 mb-2">Program Start Date</label>
                                    <input type="date" id="program_start_date" name="program_start_date" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                </div>
                                <div>
                                    <label for="program_end_date" class="block text-sm font-medium text-default-900 mb-2">Program End Date</label>
                                    <input type="date" id="program_end_date" name="program_end_date" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600">
                                </div>
                                <div>
                                    <label for="vehicle_type" class="block text-sm font-medium text-default-900 mb-2">Vehicle Type</label>
                                    <input type="text" id="vehicle_type" name="vehicle_type" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="Vehicle Type">
                                </div>
                                <div>
                                    <label for="fare" class="block text-sm font-medium text-default-900 mb-2">Fare(Quotation)</label>
                                    <input type="text" id="fare" name="fare" class="form-input rounded-md border-default-200 px-3 py-2 text-sm w-full focus:border-primary focus:ring focus:ring-primary/50 dark:bg-default-50 dark:border-default-600" placeholder="Fare(Quotation)">
                                </div>
                            </div>

                            <div class="mt-6">
                                <label class="block text-sm font-medium text-default-900 mb-2">Upload Image</label>
                                <input type="file" name="image" class="block w-full text-sm text-default-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-default-200 file:text-default-700 hover:file:bg-default-300">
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
