<?php ob_start(); // Start output buffering 
?>

<style>
    /* We can reuse the same styles from the add.php page */
    .form-header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
    }

    .form-header i {
        font-size: 2rem;
        color: var(--primary-color);
        margin-right: 15px;
    }

    .form-header h1 {
        margin: 0;
        border-bottom: none;
        padding-bottom: 0;
    }

    .form-container-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    .form-panel {
        background: var(--card-bg);
        padding: 30px;
        border-radius: 8px;
        box-shadow: var(--shadow);
    }

    .form-section-header {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-color);
        border-bottom: 2px solid var(--border-color);
        padding-bottom: 10px;
        margin-bottom: 25px;
    }

    .form-grid-2-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px 30px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border-radius: 5px;
        border: 1px solid var(--border-color);
        font-size: 1rem;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(13, 94, 82, 0.2);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-group .field-hint {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 5px;
    }

    .form-group .error {
        color: #dc3545;
        font-size: 0.9em;
        margin-top: 5px;
        font-weight: 500;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .btn-secondary {
        background-color: #6c757d;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    @media (max-width: 992px) {
        .form-container-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .form-grid-2-col {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="form-header">
    <i class="fas fa-edit"></i>
    <h1><?php echo Language::get('admin_form_edit_title'); ?></h1>
</div>

<form action="<?php echo URLROOT; ?>/admin/updatePagoda/<?php echo $data['id']; ?>" method="post">
    <div class="form-container-grid">
        <!-- Main Form Panel -->
        <div class="main-form-panel">
            <div class="form-panel">
                <div class="form-section-header"><?php echo Language::get('admin_form_section_primary'); ?></div>
                <div class="form-grid-2-col">
                    <div class="form-group">
                        <label for="name_kh"><?php echo Language::get('admin_form_label_name_kh'); ?></label>
                        <input type="text" name="name_kh" id="name_kh" value="<?php echo htmlspecialchars($data['name_kh']); ?>">
                        <span class="error"><?php echo $data['errors']['name_kh'] ?? ''; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="name_en"><?php echo Language::get('admin_form_label_name_en'); ?></label>
                        <input type="text" name="name_en" id="name_en" value="<?php echo htmlspecialchars($data['name_en']); ?>">
                        <span class="error"><?php echo $data['errors']['name_en'] ?? ''; ?></span>
                    </div>
                </div>
                <div class="form-group full-width">
                    <label for="image_url"><?php echo Language::get('admin_form_label_image_url'); ?></label>
                    <input type="text" name="image_url" id="image_url" value="<?php echo htmlspecialchars($data['image_url']); ?>">
                    <span class="error"><?php echo $data['errors']['image_url'] ?? ''; ?></span>
                </div>
                <div class="form-group full-width">
                    <label for="history_kh"><?php echo Language::get('admin_form_label_history_kh'); ?></label>
                    <textarea name="history_kh" id="history_kh"><?php echo htmlspecialchars($data['history_kh']); ?></textarea>
                    <span class="error"><?php echo $data['errors']['history_kh'] ?? ''; ?></span>
                </div>
                <div class="form-group full-width">
                    <label for="history_en"><?php echo Language::get('admin_form_label_history_en'); ?></label>
                    <textarea name="history_en" id="history_en"><?php echo htmlspecialchars($data['history_en']); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Sidebar Panel -->
        <div class="sidebar-panel">
            <div class="form-panel">
                <div class="form-section-header"><?php echo Language::get('admin_form_section_details'); ?></div>
                <div class="form-group">
                    <label for="province_id"><?php echo Language::get('admin_form_label_province'); ?></label>
                    <select name="province_id" id="province_id">
                        <option value=""><?php echo Language::get('admin_form_select_province'); ?></option>
                        <?php foreach ($data['provinces'] as $province): ?>
                            <option value="<?php echo $province['id']; ?>" <?php echo ($data['province_id'] == $province['id']) ? 'selected' : ''; ?>>
                                <?php echo $province['name_en']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?php echo $data['errors']['province_id'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="established_year"><?php echo Language::get('admin_form_label_year'); ?></label>
                    <input type="number" name="established_year" id="established_year" value="<?php echo htmlspecialchars($data['established_year']); ?>" placeholder="e.g., 1442">
                </div>
                <div class="form-group">
                    <label for="abbot_name_kh"><?php echo Language::get('admin_form_label_abbot_kh'); ?></label>
                    <input type="text" name="abbot_name_kh" id="abbot_name_kh" value="<?php echo htmlspecialchars($data['abbot_name_kh']); ?>">
                </div>
                <div class="form-group">
                    <label for="abbot_name_en"><?php echo Language::get('admin_form_label_abbot_en'); ?></label>
                    <input type="text" name="abbot_name_en" id="abbot_name_en" value="<?php echo htmlspecialchars($data['abbot_name_en']); ?>">
                </div>
                <div class="form-group">
                    <label for="contact_phone"><?php echo Language::get('admin_form_label_phone'); ?></label>
                    <input type="text" name="contact_phone" id="contact_phone" value="<?php echo htmlspecialchars($data['contact_phone']); ?>">
                </div>
                <div class="form-group">
                    <label for="facebook_url"><?php echo Language::get('admin_form_label_facebook'); ?></label>
                    <input type="text" name="facebook_url" id="facebook_url" value="<?php echo htmlspecialchars($data['facebook_url']); ?>">
                </div>
                <div class="form-group">
                    <label for="latitude"><?php echo Language::get('admin_form_label_lat'); ?></label>
                    <input type="text" name="latitude" id="latitude" value="<?php echo htmlspecialchars($data['latitude']); ?>" placeholder="e.g., 11.576220">
                    <p class="field-hint"><?php echo Language::get('admin_form_hint_coords'); ?></p>
                </div>
                <div class="form-group">
                    <label for="longitude"><?php echo Language::get('admin_form_label_long'); ?></label>
                    <input type="text" name="longitude" id="longitude" value="<?php echo htmlspecialchars($data['longitude']); ?>" placeholder="e.g., 104.923420">
                </div>
            </div>
        </div>
    </div>

    <div class="form-panel" style="margin-top: 30px;">
        <div class="form-actions">
            <a href="<?php echo URLROOT; ?>/admin/pagodas" class="btn btn-secondary"><?php echo Language::get('admin_form_btn_cancel'); ?></a>
            <button type="submit" class="btn"><i class="fas fa-save"></i> <?php echo Language::get('admin_form_btn_update'); ?></button>
        </div>
    </div>
</form>

<?php
$content = ob_get_clean();
$data['title'] = Language::get('admin_form_edit_title');
include APPROOT . '/src/views/layouts/admin.php';
?>