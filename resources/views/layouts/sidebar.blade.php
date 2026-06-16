<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="/" class="brand-link">
        <span class="brand-text font-weight-light">
            Sistem Inventaris
        </span>
    </a>

    <div class="sidebar">

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                <li class="nav-item">
                    <a href="/" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/barang" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Barang</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/supplier" class="nav-link">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>Supplier</p>
                    </a>
                </li>

                <!-- TRANSAKSI -->
                <li class="nav-item menu-open">

                    <a href="#" class="nav-link active">
                        <i class="nav-icon fas fa-exchange-alt"></i>

                        <p>
                            Transaksi
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="/transaksi-masuk" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Transaksi Masuk</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/transaksi-keluar" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Transaksi Keluar</p>
                            </a>
                        </li>

                    </ul>

                </li>

                <!-- LAPORAN -->
                <li class="nav-item menu-open">

                    <a href="#" class="nav-link active">
                        <i class="nav-icon fas fa-file-alt"></i>

                        <p>
                            Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="/laporan/stok" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Stok Barang</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/laporan/masuk" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Barang Masuk</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/laporan/keluar" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Barang Keluar</p>
                            </a>
                        </li>

                    </ul>

                </li>

            </ul>

        </nav>

    </div>

</aside>