 <!-- Left Sidebar Start -->
            <div class="app-sidebar-menu">
                <div class="h-100" data-simplebar>
                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <div class="logo-box">
                            <a href="{{ url('dashboard') }}" class="logo ">
                                <span class="logo">
                                    <h4>Inventory Management System</h4>
                                </span>

                            </a>
                        </div>
                        <ul id="side-menu">
                            <li>
                                <a href="{{ url('dashboard') }}" >
                                    <i data-feather="home"></i>
                                    <span> Dashboard </span>

                                </a>
                            </li>
                            <li class="menu-title">Pages</li>
                            <li>
                                <a href="{{ route('suppliers.index') }}" >
                                    <i data-feather="truck"></i>
                                    <span> Manage Suppliers </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('customers.index') }}" >
                                    <i data-feather="users"></i>
                                    <span> Manage Customers </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('units.index') }}" >
                                    <i data-feather="grid"></i>
                                    <span> Manage Units </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('brands.index') }}" >
                                    <i data-feather="grid"></i>
                                    <span> Manage Brands</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('warehouse.index') }}" >
                                    <i data-feather="archive"></i>
                                    <span> Manage WareHouse</span>
                                </a>
                            </li>
                            <li>
                             <a href="{{ route('categories.index') }}" >
                                    <i data-feather="tag"></i>
                                    <span> Manage Categories </span>

                                </a>
                            </li>

                            <li>
                             <a href="{{ route('product.index') }}" >
                                    <i data-feather="package"></i>
                                    <span> Manage Products </span>

                                </a>
                            </li>

                            <li>
                                <a href="{{ route('all.purchase') }}" >
                                    <i data-feather="archive"></i>
                                    <span> Manage Purchase</span>

                                </a>

                            </li>
                            <li>
                                <a href="{{ route('all.sale') }}" >
                                    <i data-feather="file-text"></i>
                                    <span> Manage Sales  </span>

                                </a>
                            </li>
                            <li>
                                <a href="{{ route('all.transfer') }}" >
                                    <i data-feather="archive"></i>
                                    <span> Manage Transfer </span>

                                </a>
                            </li>
                            <li>
                                <a href="#sidebarExpages" >
                                    <i data-feather="file-text"></i>
                                    <span> Manage Invoices </span>
                                </a>
                            </li>
                             <li>
                                <a href="{{ route('all.report') }}" >
                                    <i data-feather="file-text"></i>
                                    <span> Manage Report </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- End Sidebar -->

                    <div class="clearfix"></div>

                </div>
            </div>
            <!-- Left Sidebar End -->
