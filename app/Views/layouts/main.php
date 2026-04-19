<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'CRM Module' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --dark-bg: #1a1c23;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fc;
        }
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--dark-bg);
            color: #fff;
            position: fixed;
            transition: all 0.3s;
            z-index: 1000;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0,0,0,0.1);
        }
        #sidebar ul.components {
            padding: 20px 0;
        }
        #sidebar ul li a {
            padding: 10px 20px;
            font-size: 1.1em;
            display: block;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
        }
        #sidebar ul li a:hover, #sidebar ul li.active a {
            color: #fff;
            background: rgba(255,255,255,0.1);
            border-left: 4px solid var(--primary-color);
        }
        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
        }
        #content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s;
        }
        .card {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-radius: 10px;
        }
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 15px 20px;
            font-weight: bold;
            color: var(--primary-color);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        @media (max-width: 768px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.active {
                margin-left: 0;
            }
            #content {
                margin-left: 0;
            }
            #content.active {
                margin-left: var(--sidebar-width);
            }
        }
    </style>
    <?= $this->renderSection('extra_css') ?>
</head>
<body>

    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header text-center">
                <h3>Mini <span class="text-primary">CRM</span></h3>
            </div>

            <ul class="list-unstyled components">
                <li class="<?= (current_url() == base_url() || current_url() == base_url('/')) ? 'active' : '' ?>">
                    <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li class="<?= str_contains(current_url(), '/customers') ? 'active' : '' ?>">
                    <a href="<?= base_url('/customers') ?>"><i class="fas fa-users"></i> Customers</a>
                </li>
                <li class="<?= str_contains(current_url(), '/orders') ? 'active' : '' ?>">
                    <a href="<?= base_url('/orders') ?>"><i class="fas fa-shopping-cart"></i> Orders</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-white mb-4 shadow-sm rounded">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-primary d-md-none">
                        <i class="fas fa-align-left"></i>
                    </button>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 d-none d-lg-inline text-gray-600 small">Admin User</span>
                        <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name=Admin+User&background=4e73df&color=fff" width="32" height="32">
                    </div>
                </div>
            </nav>

            <div class="container-fluid">
                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php 
                        $error = session()->getFlashdata('error');
                        if (is_array($error)) {
                            echo 'Please check the form for errors.';
                        } else {
                            echo $error;
                        }
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar, #content').toggleClass('active');
            });
        });
    </script>
    <?= $this->renderSection('extra_js') ?>
</body>
</html>