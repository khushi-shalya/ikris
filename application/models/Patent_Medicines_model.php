<?php
class Patent_Medicines_model extends CI_Model
{
    // Count all rows
    public function countAll()
    {
        return $this->db->count_all("patent_medicines");
    }

    // Get paginated category list
    public function getPaginated($limit, $offset)
    {
        return $this->db
            ->order_by("id", "DESC")
            ->limit($limit, $offset)
            ->get("patent_medicines")
            ->result();
    }

    // Insert new category
    public function insertMedicine($data)
    {
        $this->db->insert('patent_medicines', $data);
        return $this->db->insert_id();
    }

    // Update medicine (for admin)
    public function updateMedicine($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('patent_medicines', $data);
    }

    // Delete medicine (for admin)
    public function deleteMedicine($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('patent_medicines');
    }
}
