<?php ob_start(); // Start output buffering 
?>

<style>
    /* Styles for the new dashboard */
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }

    .card {
        background-color: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .card .icon {
        font-size: 2.5rem;
        padding: 20px;
        border-radius: 50%;
        margin-right: 20px;
        color: #fff;
    }

    .card .icon.bg-primary {
        background-color: var(--primary-color);
    }

    .card .icon.bg-secondary {
        background-color: var(--secondary-color);
    }

    .card .icon.bg-info {
        background-color: #17a2b8;
    }

    .card .info .number {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1.1;
    }

    .card .info .title {
        font-size: 1rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    .recent-activity-card {
        background: var(--card-bg);
        padding: 30px;
        border-radius: 8px;
        box-shadow: var(--shadow);
    }

    .recent-activity-card h2 {
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 15px;
        margin-top: 0;
        margin-bottom: 20px;
    }

    .welcome-panel {
        background: var(--card-bg);
        padding: 30px;
        border-radius: 8px;
        box-shadow: var(--shadow);
        border-left: 5px solid var(--primary-color);
        margin-bottom: 40px;
    }

    .welcome-panel .welcome-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .welcome-panel h2 {
        margin: 0;
        font-size: 1.8rem;
    }

    .welcome-panel .current-date {
        font-weight: 500;
        color: var(--text-muted);
    }

    .welcome-panel p {
        margin-bottom: 25px;
        color: var(--text-muted);
    }

    .quick-actions a {
        margin-right: 15px;
    }
</style>

<h1><?php echo Language::get('dashboard_overview'); ?></h1>

<!-- Welcome Panel -->
<div class="welcome-panel">
    <div class="welcome-header">
        <h2><?php echo Language::get('dashboard_welcome_back'); ?>, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <span class="current-date"><?php echo date('l, F j, Y'); ?></span>
    </div>
    <p><?php echo Language::get('dashboard_welcome_message'); ?></p>
    <div class="quick-actions">
        <a href="<?php echo URLROOT; ?>/admin/addPagoda" class="btn"><i class="fas fa-plus"></i> <?php echo Language::get('dashboard_btn_add_pagoda'); ?></a>
        <a href="<?php echo URLROOT; ?>/admin/pagodas" class="btn" style="background-color: #6c757d;"><?php echo Language::get('dashboard_btn_view_pagodas'); ?></a>
    </div>
</div>

<!-- Summary Cards -->
<div class="dashboard-cards">
    <div class="card">
        <div class="icon bg-primary"><i class="fas fa-gopuram"></i></div>
        <div class="info">
            <div class="number"><?php echo $data['totalPagodas']; ?></div>
            <div class="title"><?php echo Language::get('dashboard_total_pagodas'); ?></div>
        </div>
    </div>
    <div class="card">
        <div class="icon bg-secondary"><i class="fas fa-map-marked-alt"></i></div>
        <div class="info">
            <div class="number"><?php echo $data['totalProvinces']; ?></div>
            <div class="title"><?php echo Language::get('dashboard_total_provinces'); ?></div>
        </div>
    </div>
    <div class="card">
        <div class="icon bg-info"><i class="fas fa-users"></i></div>
        <div class="info">
            <div class="number"><?php echo $data['totalUsers']; ?></div>
            <div class="title"><?php echo Language::get('dashboard_total_users'); ?></div>
        </div>
    </div>
</div>

<!-- Recent Pagodas Table -->
<div class="recent-activity-card">
    <h2><i class="fas fa-history"></i> <?php echo Language::get('dashboard_recent_pagodas'); ?></h2>
    <?php if (empty($data['recentPagodas'])) : ?>
        <p><?php echo Language::get('dashboard_no_activity'); ?></p>
    <?php else : ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th><?php echo Language::get('dashboard_table_name_kh'); ?></th>
                    <th><?php echo Language::get('dashboard_table_name_en'); ?></th>
                    <th><?php echo Language::get('dashboard_table_province'); ?></th>
                    <th><?php echo Language::get('dashboard_table_action'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['recentPagodas'] as $pagoda) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pagoda['name_kh']); ?></td>
                        <td><?php echo htmlspecialchars($pagoda['name_en']); ?></td>
                        <td><?php echo htmlspecialchars($pagoda['province_name']); ?></td>
                        <td>
                            <a href="<?php echo URLROOT; ?>/admin/editPagoda/<?php echo $pagoda['id']; ?>" class="btn-edit"><?php echo Language::get('dashboard_table_edit'); ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$data['title'] = Language::get('dashboard_title'); // Set the page title from translation
include APPROOT . '/src/views/layouts/admin.php';
?>