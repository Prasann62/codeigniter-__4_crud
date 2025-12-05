        <aside id="app-menu" class="app-menu">
        
            <!-- Sidenav Menu Brand Logo -->
            <a href="<?= base_url('dashboard') ?>" class="logo-box sticky top-0 flex min-h-topbar-height items-center justify-start px-6 backdrop-blur-xs">
                <!-- Light Brand Logo -->
                <div class="logo-light">
                    <img src="<?= base_url('assets/logo-light-CCjoJosn.png') ?>" class="logo-lg h-6" alt="Light logo">
                    <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEwAAABMCAYAAADHl1ErAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyRpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDcuMS1jMDAwIDc5LmRhYmFjYmIsIDIwMjEvMDQvMTQtMDA6Mzk6NDQgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCAyMi41IChXaW5kb3dzKSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDpGMDk0N0MyMDY4QjcxMUVFOTYxN0Q1OTIxQkQxNzgwRCIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDpGMDk0N0MyMTY4QjcxMUVFOTYxN0Q1OTIxQkQxNzgwRCI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkYwOTQ3QzFFNjhCNzExRUU5NjE3RDU5MjFCRDE3ODBEIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOkYwOTQ3QzFGNjhCNzExRUU5NjE3RDU5MjFCRDE3ODBEIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+iIlVCAAACB1JREFUeNrsXGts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" class="logo-sm h-6" alt="Small logo">
                </div>
        
                <!-- Dark Brand Logo -->
                <div class="logo-dark">
                    <img src="<?= base_url('assets/logo-dark-BRT9tiBX.png') ?>" class="logo-lg h-6" alt="Dark logo">
                    <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEwAAABMCAYAAADHl1ErAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyRpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDcuMS1jMDAwIDc5LmRhYmFjYmIsIDIwMjEvMDQvMTQtMDA6Mzk6NDQgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcD0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLyIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCAyMi41IChXaW5kb3dzKSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDpGMDk0N0MyMDY4QjcxMUVFOTYxN0Q1OTIxQkQxNzgwRCIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDpGMDk0N0MyMTY4QjcxMUVFOTYxN0Q1OTIxQkQxNzgwRCI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkYwOTQ3QzFFNjhCNzExRUU5NjE3RDU5MjFCRDE3ODBEIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOkYwOTQ3QzFGNjhCNzExRUU5NjE3RDU5MjFCRDE3ODBEIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+iIlVCAAACB1JREFUeNrsXGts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" class="logo-sm h-6" alt="Small logo">
                </div>
            </a>
        
            <!-- Sidenav Menu Toggle Button -->
            <div class="absolute top-0 end-5 flex h-topbar items-center justify">
                <button id="button-hover-toggle">
                    <i class="iconify tabler--circle size-5"></i>
                </button>
            </div>
        
            <!-- Sidenav Menu Item Link -->
            <div class="relative min-h-0 flex-grow">
                <div class="size-full" data-simplebar>
                    <ul class="side-nav p-3 hs-accordion-group">
                        <li class="menu-title">
                            <span>Overview</span>
                        </li>
        
                        <li class="menu-item">
                            <a href="<?= base_url('dashboard') ?>" class="menu-link">
                                <span class="menu-icon"><i data-lucide="monitor-dot"></i></span>
                                <span class="menu-text"> Dashboards </span>
                            </a>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="picture-in-picture-2"></i> </span>
                                <span class="menu-text"> Enquiry </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="<?= base_url('enquiry/view') ?>" class="menu-link">
                                        <span class="menu-text"> view Enquiry</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="<?= base_url('enquiry/add') ?>" class="menu-link">
                                        <span class="menu-text"> Add Enquiry </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item">
                            <a class="menu-link" href="<?= base_url('booking/view') ?>">
                                <span class="menu-icon"><i data-lucide="calendar-check"></i></span>
                                <div class="menu-text">Booking</div>
                            </a>
                        </li>

                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="users"></i> </span>
                                <span class="menu-text"> Staff Management </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="<?= base_url('staff/view') ?>" class="menu-link">
                                        <span class="menu-text"> View Staff</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="<?= base_url('staff/add') ?>" class="menu-link">
                                        <span class="menu-text"> Add Staff </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="truck"></i> </span>
                                <span class="menu-text"> Driver Management </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="<?= base_url('driver/view') ?>" class="menu-link">
                                        <span class="menu-text"> View Driver</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="<?= base_url('driver/add') ?>" class="menu-link">
                                        <span class="menu-text"> Add Driver </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="car"></i> </span>
                                <span class="menu-text"> Vehicle Management </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="<?= base_url('vehicle/view') ?>" class="menu-link">
                                        <span class="menu-text"> View Vehicle</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="<?= base_url('vehicle/add') ?>" class="menu-link">
                                        <span class="menu-text"> Add Vehicle </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="user-plus"></i> </span>
                                <span class="menu-text"> Assign Vehicle </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="<?= base_url('assign/view') ?>" class="menu-link">
                                        <span class="menu-text"> View Assignments</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="<?= base_url('assign/add') ?>" class="menu-link">
                                        <span class="menu-text"> Create Assignment </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="credit-card"></i> </span>
                                <span class="menu-text"> Payment </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="<?= base_url('payment/view') ?>" class="menu-link">
                                        <span class="menu-text"> View Payment</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="<?= base_url('payment/add') ?>" class="menu-link">
                                        <span class="menu-text"> Add Payment </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="menu-title">
                            <span>Apps</span>
                        </li>


        

        

        
                        <li class="menu-item">
                            <a class="menu-link" href="<?= base_url('notes') ?>">
                                <span class="menu-icon"><i data-lucide="clipboard-list"></i></span>
                                <div class="menu-text">Notes</div>
                            </a>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="shopping-bag"></i></span>
                                <span class="menu-text"> Ecommerce </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="apps-ecommerce-product-list.html" class="menu-link">
                                        <span class="menu-text">Products</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-product-grid.html" class="menu-link">
                                        <span class="menu-text">Products Grid</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-product-overview.html" class="menu-link">
                                        <span class="menu-text">Product Details</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-cart.html" class="menu-link">
                                        <span class="menu-text">Shopping Cart</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-checkout.html" class="menu-link">
                                        <span class="menu-text">Checkout</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-product-create.html" class="menu-link">
                                        <span class="menu-text">Add Products</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-orders.html" class="menu-link">
                                        <span class="menu-text">Orders</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-order-overview.html" class="menu-link">
                                        <span class="menu-text">Order Details</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-ecommerce-sellers.html" class="menu-link">
                                        <span class="menu-text">Sellers</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="circuit-board"></i></span>
                                <span class="menu-text"> HR Management </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hs-accordion-group hidden">
                                <li class="menu-item">
                                    <a href="apps-hr-employee.html" class="menu-link">
                                        <span class="menu-text">Employee List</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-hr-holidays.html" class="menu-link">
                                        <span class="menu-text">Holidays</span>
                                    </a>
                                </li>
                                <li class="menu-item hs-accordion">
                                    <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                        <span class="menu-text"> Leave Manage </span>
                                        <span class="menu-arrow"></span>
                                    </a>
        
                                    <ul class="sub-menu hs-accordion-content hidden">
                                        <li class="menu-item">
                                            <a href="apps-hr-leave-employee.html" class="menu-link">
                                                <span class="menu-text">By Employee</span>
                                            </a>
                                        </li>
        
                                        <li class="menu-item">
                                            <a href="apps-hr-create-leave-employee.html" class="menu-link">
                                                <span class="menu-text">Add Leave(Employee)</span>
                                            </a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="apps-hr-leave.html" class="menu-link">
                                                <span class="menu-text">By HR</span>
                                            </a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="apps-hr-create-leave.html" class="menu-link">
                                                <span class="menu-text">Add Leave(HR)</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="menu-item hs-accordion">
                                    <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                        <span class="menu-text"> Attendance </span>
                                        <span class="menu-arrow"></span>
                                    </a>
        
                                    <ul class="sub-menu hs-accordion-content hidden">
                                        <li class="menu-item">
                                            <a href="apps-hr-attendance.html" class="menu-link">
                                                <span class="menu-text">Attendance(HR)</span>
                                            </a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="apps-hr-attendance-main.html" class="menu-link">
                                                <span class="menu-text">Main Attendance</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-hr-department.html" class="menu-link">
                                        <span class="menu-text">Department</span>
                                    </a>
                                </li>
                                <li class="menu-item hs-accordion">
                                    <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                        <span class="menu-text"> Sales </span>
                                        <span class="menu-arrow"></span>
                                    </a>
        
                                    <ul class="sub-menu hs-accordion-content hidden">
                                        <li class="menu-item">
                                            <a href="apps-hr-sales-estimates.html" class="menu-link">
                                                <span class="menu-text">Estimates</span>
                                            </a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="apps-hr-sales-payments.html" class="menu-link">
                                                <span class="menu-text">Payments</span>
                                            </a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="apps-hr-sales-expenses.html" class="menu-link">
                                                <span class="menu-text">Expenses</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="menu-item hs-accordion">
                                    <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                        <span class="menu-text"> Payroll </span>
                                        <span class="menu-arrow"></span>
                                    </a>
        
                                    <ul class="sub-menu hs-accordion-content hidden">
                                        <li class="menu-item">
                                            <a href="apps-hr-payroll-employee-salary.html" class="menu-link">
                                                <span class="menu-text">Employee Salary</span>
                                            </a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="apps-hr-payroll-payslip.html" class="menu-link">
                                                <span class="menu-text">Payslip</span>
                                            </a>
                                        </li>
                                        <li class="menu-item">
                                            <a href="apps-hr-payroll-create-payslip.html" class="menu-link">
                                                <span class="menu-text">Create Payslip</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="file-text"></i></span>
                                <span class="menu-text"> Invoice </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="apps-invoice-overview.html" class="menu-link">
                                        <span class="menu-text">Overview</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-invoice-list.html" class="menu-link">
                                        <span class="menu-text">List Invoice</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-invoice-add-new.html" class="menu-link">
                                        <span class="menu-text">Add Invoice</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="square-user-round"></i></span>
                                <span class="menu-text"> Users </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="apps-users-list.html" class="menu-link">
                                        <span class="menu-text">List View</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="apps-users-grid.html" class="menu-link">
                                        <span class="menu-text">Grid View</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-title">
                            <span>Extra</span>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="codesandbox"></i></span>
                                <span class="menu-text"> Pages </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="pages-account.html" class="menu-link">
                                        <span class="menu-text">Account</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-account-settings.html" class="menu-link">
                                        <span class="menu-text">Account Settings</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-starter.html" class="menu-link">
                                        <span class="menu-text">Starter Page</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-pricing.html" class="menu-link">
                                        <span class="menu-text">Pricing</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-faqs.html" class="menu-link">
                                        <span class="menu-text">FAQ</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-contact-us.html" class="menu-link">
                                        <span class="menu-text">Contact Us</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-timeline.html" class="menu-link">
                                        <span class="menu-text">Timeline</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-coming-soon.html" class="menu-link">
                                        <span class="menu-text">Coming Soon</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-maintenance.html" class="menu-link">
                                        <span class="menu-text">Maintenance</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-404.html" class="menu-link">
                                        <span class="menu-text">404</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="pages-offline.html" class="menu-link">
                                        <span class="menu-text">Offline</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="lock"></i></span>
                                <span class="menu-text"> Basic Auth </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="auth-basic-login.html" class="menu-link">
                                        <span class="menu-text">Login</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-basic-register.html" class="menu-link">
                                        <span class="menu-text">Register</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-basic-verify-email.html" class="menu-link">
                                        <span class="menu-text">Verify Email</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-basic-two-steps.html" class="menu-link">
                                        <span class="menu-text">Two Steps</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-basic-logout.html" class="menu-link">
                                        <span class="menu-text">Logout</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-basic-reset-password.html" class="menu-link">
                                        <span class="menu-text">Reset Password</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-basic-create-password.html" class="menu-link">
                                        <span class="menu-text">Create Password</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="shield-check"></i></span>
                                <span class="menu-text"> Cover Auth </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="<?= base_url('auth/login') ?>" class="menu-link">
                                        <span class="menu-text">Login</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-cover-register.html" class="menu-link">
                                        <span class="menu-text">Register</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-cover-verify-email.html" class="menu-link">
                                        <span class="menu-text">Verify Email</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-cover-two-steps.html" class="menu-link">
                                        <span class="menu-text">Two Steps</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-cover-logout.html" class="menu-link">
                                        <span class="menu-text">Logout</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-cover-reset-password.html" class="menu-link">
                                        <span class="menu-text">Reset Password</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-cover-create-password.html" class="menu-link">
                                        <span class="menu-text">Create Password</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="package"></i></span>
                                <span class="menu-text"> Boxed Auth </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="auth-boxed-login.html" class="menu-link">
                                        <span class="menu-text">Login</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-boxed-register.html" class="menu-link">
                                        <span class="menu-text">Register</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-boxed-two-steps.html" class="menu-link">
                                        <span class="menu-text">Two Steps</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-boxed-logout.html" class="menu-link">
                                        <span class="menu-text">Logout</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-boxed-reset-password.html" class="menu-link">
                                        <span class="menu-text">Reset Password</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-boxed-create-password.html" class="menu-link">
                                        <span class="menu-text">Create Password</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="fingerprint"></i></span>
                                <span class="menu-text"> Modern Auth </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="auth-modern-login.html" class="menu-link">
                                        <span class="menu-text">Login</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-modern-register.html" class="menu-link">
                                        <span class="menu-text">Register</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-modern-verify-email.html" class="menu-link">
                                        <span class="menu-text">Verify Email</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-modern-two-steps.html" class="menu-link">
                                        <span class="menu-text">Two Steps</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-modern-logout.html" class="menu-link">
                                        <span class="menu-text">Logout</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-modern-reset-password.html" class="menu-link">
                                        <span class="menu-text">Reset Password</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="auth-modern-create-password.html" class="menu-link">
                                        <span class="menu-text">Create Password</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="layout-panel-left"></i></span>
                                <span class="menu-text"> Layouts </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="layouts-sidenav-hover.html" target="_blank" class="menu-link">Hover Sidenav</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-sidenav-hover-active.html" target="_blank" class="menu-link">Hover Active Sidenav</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-sidenav-small.html" target="_blank" class="menu-link">Small Sidenav</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-sidenav-compact.html" target="_blank" class="menu-link">Compact Sidenav</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-sidenav-offcanvas.html" target="_blank" class="menu-link">Offcanvas Sidenav</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-sidenav-hidden.html" target="_blank" class="menu-link">Hidden Sidenav</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-sidenav-dark.html" target="_blank" class="menu-link">Dark Sidenav</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-dark-mode.html" target="_blank" class="menu-link">Dark Mode</a>
                                </li>
                                <li class="menu-item">
                                    <a href="layouts-rtl-mode.html" target="_blank" class="menu-link">RTL Mode</a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-title">
                            <span>Components</span>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="life-buoy"></i></span>
                                <span class="menu-text"> UI Elements </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="ui-alerts.html" class="menu-link">
                                        <span class="menu-text">Alerts</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-avatar.html" class="menu-link">
                                        <span class="menu-text">Avatar</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-buttons.html" class="menu-link">
                                        <span class="menu-text">Buttons</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-label.html" class="menu-link">
                                        <span class="menu-text">Label</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-cards.html" class="menu-link">
                                        <span class="menu-text">Cards</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-collapse.html" class="menu-link">
                                        <span class="menu-text">Collapse</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-countdown.html" class="menu-link">
                                        <span class="menu-text">Countdown</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-drawer.html" class="menu-link">
                                        <span class="menu-text">Drawer</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-dropdown.html" class="menu-link">
                                        <span class="menu-text">Dropdown</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-gallery.html" class="menu-link">
                                        <span class="menu-text">Gallery</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-lists.html" class="menu-link">
                                        <span class="menu-text">Lists</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-modal.html" class="menu-link">
                                        <span class="menu-text">Modal</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-spinners.html" class="menu-link">
                                        <span class="menu-text">Spinners</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-timeline.html" class="menu-link">
                                        <span class="menu-text">Timeline</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-progress-bar.html" class="menu-link">
                                        <span class="menu-text">Progress Bar</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-tooltip.html" class="menu-link">
                                        <span class="menu-text">Tooltip</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="ui-video.html" class="menu-link">
                                        <span class="menu-text">Video</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="package-plus"></i></span>
                                <span class="menu-text"> Plugins </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="plugins-sweetalert.html" class="menu-link">
                                        <span class="menu-text">Sweetalert</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="plugins-simplebar.html" class="menu-link">
                                        <span class="menu-text">Simplebar</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="plugins-lightbox.html" class="menu-link">
                                        <span class="menu-text">Lightbox</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="plugins-video-player.html" class="menu-link">
                                        <span class="menu-text">Video Player</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="locate-fixed"></i></span>
                                <span class="menu-text"> Navigation </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="navigation-navbars.html" class="menu-link">
                                        <span class="menu-text">Navbar</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="navigation-tabs.html" class="menu-link">
                                        <span class="menu-text">Tabs</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="navigation-breadcrumb.html" class="menu-link">
                                        <span class="menu-text">Breadcrumb</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="navigation-pagination.html" class="menu-link">
                                        <span class="menu-text">Pagination</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="file"></i></span>
                                <span class="menu-text"> Forms </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="forms-basic.html" class="menu-link">
                                        <span class="menu-text">Basic</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-layouts.html" class="menu-link">
                                        <span class="menu-text">Layouts</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-input-mask.html" class="menu-link">
                                        <span class="menu-text">Input Mask </span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-select.html" class="menu-link">
                                        <span class="menu-text">Select</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="forms-checkbox-radio.html" class="menu-link">
                                        <span class="menu-text">Checkbox & Radio</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-switches.html" class="menu-link">
                                        <span class="menu-text">Switches</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-wizard.html" class="menu-link">
                                        <span class="menu-text">Wizards</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-file-upload.html" class="menu-link">
                                        <span class="menu-text">File Upload</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-datepicker.html" class="menu-link">
                                        <span class="menu-text">Date Picker</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-timepicker.html" class="menu-link">
                                        <span class="menu-text">Time Picker</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="forms-colorpicker.html" class="menu-link">
                                        <span class="menu-text">Color Picker </span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-multi-select.html" class="menu-link">
                                        <span class="menu-text">Multi Select</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-input-spin.html" class="menu-link">
                                        <span class="menu-text">Input Spin</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="forms-clipboard.html" class="menu-link">
                                        <span class="menu-text">Clipboard</span>
                                    </a>
                                </li>
        
                                <li class="menu-item">
                                    <a href="forms-editor.html" class="menu-link">
                                        <span class="menu-text">Editor</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="table"></i></span>
                                <span class="menu-text"> Tables </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="tables-basic.html" class="menu-link">
                                        <span class="menu-text">Basic Table</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="tables-gridjs.html" class="menu-link">
                                        <span class="menu-text">Grid Js</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="pie-chart"></i></span>
                                <span class="menu-text"> Apexcharts </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="charts-apex-area.html" class="menu-link">
                                        <span class="menu-text">Area</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-bar.html" class="menu-link">
                                        <span class="menu-text">Bar</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-boxplot.html" class="menu-link">
                                        <span class="menu-text">Boxplot</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-bubble.html" class="menu-link">
                                        <span class="menu-text">Bubble</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-candlstick.html" class="menu-link">
                                        <span class="menu-text">Candlstick</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-column.html" class="menu-link">
                                        <span class="menu-text">Column</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-funnel.html" class="menu-link">
                                        <span class="menu-text">Funnel</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-heatmap.html" class="menu-link">
                                        <span class="menu-text">Heatmap</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-line.html" class="menu-link">
                                        <span class="menu-text">Line</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-mixed.html" class="menu-link">
                                        <span class="menu-text">Mixed</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-pie.html" class="menu-link">
                                        <span class="menu-text">Pie</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-polar.html" class="menu-link">
                                        <span class="menu-text">Polar Area</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-radar.html" class="menu-link">
                                        <span class="menu-text">Radar</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-radialbar.html" class="menu-link">
                                        <span class="menu-text">Radialbar</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-range-area.html" class="menu-link">
                                        <span class="menu-text">Range Area</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-scatter.html" class="menu-link">
                                        <span class="menu-text">Scatter</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-timeline.html" class="menu-link">
                                        <span class="menu-text">Timeline</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="charts-apex-treemap.html" class="menu-link">
                                        <span class="menu-text">Treemap</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="trophy"></i></span>
                                <span class="menu-text"> Icons </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="icons-remix.html" class="menu-link">
                                        <span class="menu-text">Remix</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="icons-lucide.html" class="menu-link">
                                        <span class="menu-text">Lucide</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="map"></i></span>
                                <span class="menu-text"> Maps </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="maps-google.html" class="menu-link">
                                        <span class="menu-text">Google Maps</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="maps-leaflet.html" class="menu-link">
                                        <span class="menu-text">Leaflet Map</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
        
                        <li class="menu-item hs-accordion">
                            <a href="javascript:void(0)" class="hs-accordion-toggle menu-link">
                                <span class="menu-icon"><i data-lucide="share-2"></i></span>
                                <span class="menu-text"> Multi Level </span>
                                <span class="menu-arrow"></span>
                            </a>
        
                            <ul class="sub-menu hs-accordion-content hidden">
                                <li class="menu-item">
                                    <a href="javascript: void(0)" class="menu-link">
                                        <span class="menu-text">Item 1</span>
                                    </a>
                                </li>
                                <li class="menu-item">
                                    <a href="javascript: void(0)" class="menu-link">
                                        <span class="menu-text">Item 2</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
        
                </div>
            </div>
        
        </aside>
        <!-- End Sidebar -->
