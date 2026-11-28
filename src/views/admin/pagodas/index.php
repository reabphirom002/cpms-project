<?php ob_start(); ?>

<div class="admin-header">
    <h1>Manage Pagodas</h1>
    <a href="<?php echo URLROOT; ?>/admin/addPagoda" class="btn">+ Add New Pagoda</a>
</div>

<form action="<?php echo URLROOT; ?>/admin/pagodas" method="get" class="search-form">
    <input type="text" name="search" placeholder="Search by name (KH or EN)..." value="<?php echo htmlspecialchars($data['search_term']); ?>">
    <button type="submit">Search</button>
</form>
<br>

<table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name (KH)</th>
            <th>Name (EN)</th>
            <th>Province</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($data['pagodas'])) : ?>
            <tr>
                <td colspan="5" style="text-align:center;">No pagodas found.</td>
            </tr>
        <?php else : ?>
            <?php foreach ($data['pagodas'] as $pagoda) : ?>
                <tr>
                    <td><?php echo $pagoda['id']; ?></td>
                    <td><?php echo htmlspecialchars($pagoda['name_kh']); ?></td>
                    <td><?php echo htmlspecialchars($pagoda['name_en']); ?></td>
                    <td><?php echo htmlspecialchars($pagoda['province_name']); ?></td>
                    <td>
                        <a href="<?php echo URLROOT; ?>/admin/editPagoda/<?php echo $pagoda['id']; ?>" class="btn-edit">Edit</a> |
                        <form action="<?php echo URLROOT; ?>/admin/deletePagoda/<?php echo $pagoda['id']; ?>" method="post" style="display:inline;">
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this pagoda?')" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
$data['title'] = 'Manage Pagodas';
include APPROOT . '/src/views/layouts/admin.php';
?>