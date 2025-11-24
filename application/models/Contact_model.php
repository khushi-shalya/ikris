<?php
class Contact_model extends CI_Model
{
    //new
    public function insert_query($data)
    {
        return $this->db->insert('query', $data);
    }


    //existing
    public function getAllContacts()
    {
        return $this->db
            ->order_by("id", "DESC")
            ->get("query")
            ->result();
    }

    public function deleteContact($id)
    {
        return $this->db->where("id", $id)->delete("query");
    }

    public function getContactById($id)
    {
        return $this->db->get_where('query', ['id' => $id])->row();
    }
    public function bulkDelete($ids)
    {
        $this->db->where_in('id', $ids);
        return $this->db->delete('query');
    }
}
