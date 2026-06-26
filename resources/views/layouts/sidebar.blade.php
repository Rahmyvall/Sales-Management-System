<div id="sidebar-menu">
    <ul class="metismenu list-unstyled" id="side-menu">

        <li class="menu-title text-white-50">Sistem Penjualan</li>

        {{-- DASHBOARD --}}
        <li>
            <a href="javascript:void(0);" class="has-arrow waves-effect text-white">
                <i class="ri-dashboard-3-line text-white"></i>
                <span>Dashboard</span>
                <span class="badge bg-light text-primary float-end">Main</span>
            </a>

            <ul class="sub-menu">
                <li>
                    <a href="{{ route('dashboard') }}" class="text-white-50">
                        Ringkasan Dashboard
                    </a>
                </li>
            </ul>
        </li>

        {{-- MASTER DATA --}}
        <li>
            <a href="javascript:void(0);" class="has-arrow waves-effect text-white">
                <i class="ri-database-2-line text-white"></i>
                <span>Master Data</span>
                <span class="badge bg-light text-primary float-end">Data</span>
            </a>

            <ul class="sub-menu">
                <li>
                    <a href="{{ route('admin.categories.index') }}" class="text-white-50">
                        Kategori
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.products.index') }}" class="text-white-50">
                        Produk
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.customers.index') }}" class="text-white-50">
                        Customer
                    </a>
                </li>
            </ul>
        </li>

        {{-- TRANSAKSI --}}
        <li>
            <a href="javascript:void(0);" class="has-arrow waves-effect text-white">
                <i class="ri-shopping-cart-2-line text-white"></i>
                <span>Transaksi</span>
                <span class="badge bg-light text-primary float-end">TRX</span>
            </a>

            <ul class="sub-menu">
                <li>
                    <a href="{{ route('admin.sales.index') }}" class="text-white-50">
                        Penjualan
                    </a>
                </li>
            </ul>
            <ul class="sub-menu">
                <li>
                    <a href="{{ route('admin.sale-details.index') }}" class="text-white-50">
                        Details Penjualan
                    </a>
                </li>
            </ul>
        </li>

        {{-- LAPORAN --}}
        <li>
            <a href="javascript:void(0);" class="has-arrow waves-effect text-white">
                <i class="ri-file-chart-line text-white"></i>
                <span>Laporan</span>
                <span class="badge bg-light text-primary float-end">Report</span>
            </a>

            <ul class="sub-menu">
                <li>
                    <a href="{{ route('admin.sales.report') }}" class="text-white-50">
                        Laporan Penjualan
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.products.report') }}" class="text-white-50">
                        Laporan Produk
                    </a>
                </li>
            </ul>
        </li>
        {{-- PENGATURAN --}}
        <li>
            <a href="javascript:void(0);" class="has-arrow waves-effect text-white">
                <i class="ri-settings-3-line text-white"></i>
                <span>Pengaturan</span>
                <span class="badge bg-light text-primary float-end">Admin</span>
            </a>

            <ul class="sub-menu">

                <li><a href="{{ route('admin.users.index') }}" class="text-white-50">User</a></li>

                <li><a href="{{ route('admin.roles.index') }}" class="text-white-50">Role</a></li>

            </ul>
        </li>

    </ul>
</div>
