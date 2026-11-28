<?php
class Pagoda
{
    private $db;
    private $lang;

    public function __construct()
    {
        $this->db = new Database;
        $this->lang = Language::getCurrentLang();
    }

    // --- PUBLIC-FACING METHODS ---

    public function getAllPagodas()
    {
        $sql = "SELECT 
                    p.id, p.image_url, p.name_{$this->lang} AS name,
                    SUBSTRING(p.history_{$this->lang}, 1, 120) AS description,
                    prov.name_{$this->lang} AS province_name
                FROM pagodas p
                JOIN provinces prov ON p.province_id = prov.id
                ORDER BY p.id DESC";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function getPagodaById($id)
    {
        $sql = "SELECT 
                    p.*,
                    p.history_{$this->lang} AS history,
                    prov.name_{$this->lang} AS province_name
                FROM pagodas p
                JOIN provinces prov ON p.province_id = prov.id
                WHERE p.id = :id";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // --- ADMIN PANEL METHODS ---

    /**
     * THE FIX IS HERE:
     * This method retrieves all provinces. We need to ensure it's complete and correct.
     * It should use resultSet() which always returns an array (even if empty).
     */
    public function getAllProvinces()
    {
        $this->db->query("SELECT * FROM provinces ORDER BY name_en ASC");
        return $this->db->resultSet();
    }

    public function searchPagodasForAdmin($searchTerm)
    {
        $sql = "SELECT 
                    p.id, p.name_kh, p.name_en, prov.name_en AS province_name
                FROM pagodas p
                JOIN provinces prov ON p.province_id = prov.id";
        if (!empty($searchTerm)) {
            $sql .= " WHERE p.name_kh LIKE :search_term OR p.name_en LIKE :search_term";
        }
        $sql .= " ORDER BY p.id DESC";
        $this->db->query($sql);
        if (!empty($searchTerm)) {
            $this->db->bind(':search_term', '%' . $searchTerm . '%');
        }
        return $this->db->resultSet();
    }

    public function getPagodaByIdForAdmin($id)
    {
        $this->db->query("SELECT * FROM pagodas WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addPagoda($data)
    {
        $this->db->query('INSERT INTO pagodas (province_id, name_kh, name_en, history_kh, history_en, image_url, established_year, abbot_name_kh, abbot_name_en, contact_phone, facebook_url, latitude, longitude) VALUES (:province_id, :name_kh, :name_en, :history_kh, :history_en, :image_url, :established_year, :abbot_name_kh, :abbot_name_en, :contact_phone, :facebook_url, :latitude, :longitude)');
        $this->db->bind(':province_id', $data['province_id']);
        $this->db->bind(':name_kh', $data['name_kh']);
        $this->db->bind(':name_en', $data['name_en']);
        $this->db->bind(':history_kh', $data['history_kh']);
        $this->db->bind(':history_en', $data['history_en']);
        $this->db->bind(':image_url', $data['image_url']);
        $this->db->bind(':established_year', $data['established_year'] ?: null);
        $this->db->bind(':abbot_name_kh', $data['abbot_name_kh']);
        $this->db->bind(':abbot_name_en', $data['abbot_name_en']);
        $this->db->bind(':contact_phone', $data['contact_phone']);
        $this->db->bind(':facebook_url', $data['facebook_url']);
        $this->db->bind(':latitude', $data['latitude'] ?: null);
        $this->db->bind(':longitude', $data['longitude'] ?: null);
        return $this->db->execute();
    }

    public function updatePagoda($data)
    {
        $this->db->query('UPDATE pagodas SET province_id = :province_id, name_kh = :name_kh, name_en = :name_en, history_kh = :history_kh, history_en = :history_en, image_url = :image_url, established_year = :established_year, abbot_name_kh = :abbot_name_kh, abbot_name_en = :abbot_name_en, contact_phone = :contact_phone, facebook_url = :facebook_url, latitude = :latitude, longitude = :longitude WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':province_id', $data['province_id']);
        $this->db->bind(':name_kh', $data['name_kh']);
        $this->db->bind(':name_en', $data['name_en']);
        $this->db->bind(':history_kh', $data['history_kh']);
        $this->db->bind(':history_en', $data['history_en']);
        $this->db->bind(':image_url', $data['image_url']);
        $this->db->bind(':established_year', $data['established_year'] ?: null);
        $this->db->bind(':abbot_name_kh', $data['abbot_name_kh']);
        $this->db->bind(':abbot_name_en', $data['abbot_name_en']);
        $this->db->bind(':contact_phone', $data['contact_phone']);
        $this->db->bind(':facebook_url', $data['facebook_url']);
        $this->db->bind(':latitude', $data['latitude'] ?: null);
        $this->db->bind(':longitude', $data['longitude'] ?: null);
        return $this->db->execute();
    }

    public function deletePagoda($id)
    {
        $this->db->query('DELETE FROM pagodas WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // --- DASHBOARD METHODS ---

    public function getTotalPagodasCount()
    {
        $this->db->query('SELECT COUNT(*) as count FROM pagodas');
        $row = $this->db->single();
        return $row['count'] ?? 0;
    }

    public function getRecentPagodas($limit = 5)
    {
        $this->db->query('SELECT p.id, p.name_kh, p.name_en, prov.name_en as province_name FROM pagodas p JOIN provinces prov ON p.province_id = prov.id ORDER BY p.id DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
