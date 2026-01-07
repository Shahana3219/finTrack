<?php

namespace App\Models;

use CodeIgniter\Model;

use CodeIgniter\Database\ConnectionInterface;

use CodeIgniter\Database\Query;


class MyModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = '';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected $db;

    public function __construct(ConnectionInterface & $db )
    {
        $this->db=&$db;
    }

     //insert function(globally using db and table name)
    public function insert_to_tb($tbl_name,$data)
    {
        return $this->db
        ->table($tbl_name)
        ->insert($data);
    }

    //read function
  public function select_data($tbl_name, $columns = '', $condition = [], $keywords = [], $searchColumns = [])
{
    $query = $this->db->table($tbl_name);

    // If columns are provided, select them; otherwise, select all columns.
    if ($columns) {
        $query->select($columns);
    } else {
        $query->select('*');
    }

    // Apply conditions if there are any
    if (!empty($condition)) {
        $query->where($condition);
    }

    // If keywords and columns are provided, apply LIKE condition to each combination of column and keyword
    if (!empty($keywords) && !empty($searchColumns)) {
        foreach ($searchColumns as $column) {
            foreach ($keywords as $keyword) {
                // Apply LIKE condition for each combination of column and keyword
                $query->orLike($column, $keyword);
            }
        }
    }

    // Execute the query and return the results as an array
    return $query->get()->getResultArray();
}


public function update_data($tbl_name, $data, $condition)
    {
        return $this->db
            ->table($tbl_name)
            ->where($condition)
            ->update($data);
    }


   public function get_transactions($type, $status = 0)
{
    $query = $this->db->table('tbl_transactions t');
    $query->select('t.id, t.type, t.date, t.amount, t.mode, t.remarks, c.name as category, m.name as mop');
    
    // Join with category and mop tables
    $query->join('tbl_category c', 'c.id = t.category', 'left');
    $query->join('tbl_mop m', 'm.id = t.mode', 'left');
    
    // Apply filters
    $query->where('t.type', $type); // Filter by type (Income or Expense)
    $query->where('t.status', $status); // Filter by active status (0 for active)
    
    // Order by transaction ID in descending order
    $query->orderBy('t.id', 'DESC');

    return $query->get()->getResultArray();
}

public function get_filtered_transactions($type, $from_date = null, $to_date = null, $category = null)
{
    $query = $this->db->table('tbl_transactions t');
    $query->select('t.id, t.type, t.date, t.amount, t.mode, t.remarks, 
                    c.name as category, 
                    m.name as mop');

    // Join tables
    $query->join('tbl_category c', 'c.id = t.category', 'left');
    $query->join('tbl_mop m', 'm.id = t.mode', 'left');

    // Mandatory filter → type (Income / Expense)
    $query->where('t.type', $type);
    $query->where('t.status', 0);

    // ----- Optional Filters -----

    // Date FROM
    if (!empty($from_date)) {
        $query->where('t.date >=', $from_date);
    }

    // Date TO
    if (!empty($to_date)) {
        $query->where('t.date <=', $to_date);
    }

    // Category Filter
    if (!empty($category)) {
        $query->where('t.category', $category);
    }

    // Ordering
    $query->orderBy('t.date', 'DESC');

    return $query->get()->getResultArray();
}
// Global function to get vouchers based on type and category
    public function get_vouchers_by_type_and_category($type, $category)
    {
        return $this->db->table('tbl_transactions')
                        ->select('voucher_no')
                        ->where('type', $type)
                        ->where('category', $category)
                        ->where('status', 0) // only active records
                        ->get()
                        ->getResultArray();
    }

    // Function to count categories by type
    public function count_categories_by_type($type)
{
    return $this->db->table('tbl_category')
        ->where('type', $type)
        ->where('status', 0)
        ->countAllResults();
}
// Function to count modes of payment
public function count_modes_of_payment()
{
    return $this->db->table('tbl_mop')
        ->where('status', 0)
        ->countAllResults();
}


public function get_categories_by_type($type)
{
    return $this->db->table('tbl_category')
        ->select('id, name, status')
        ->where('type', $type)
        ->where('status', 0)
        ->orderBy('id', 'DESC')
        ->get()
        ->getResultArray();
}

public function get_modes_of_payment()
{
    return $this->db->table('tbl_mop')
        ->select('id, name, status')
        ->where('status', 0)
        ->orderBy('id', 'DESC')
        ->get()
        ->getResultArray();
}


// public function get_filtered_transactions(
//     $mop_id,
//     $from_date = null,
//     $to_date = null,
//     $category = null
// ) {
//     $builder = $this->db->table('tbl_transactions t');

//     $builder->select('
//         t.date,
//         t.type,
//         t.amount,
//         c.name AS category,
//         m.name AS mop
//     ');

//     // Joins
//     $builder->join('tbl_category c', 'c.id = t.category', 'left');
//     $builder->join('tbl_mop m', 'm.id = t.mode', 'left');

//     // 🔴 Mandatory → Mode of Payment
//     $builder->where('t.mode', $mop_id);
//     $builder->where('t.status', 0);

//     // Optional filters
//     if (!empty($from_date)) {
//         $builder->where('t.date >=', $from_date);
//     }

//     if (!empty($to_date)) {
//         $builder->where('t.date <=', $to_date);
//     }

//     if (!empty($category)) {
//         $builder->where('t.category', $category);
//     }

//     return $builder
//         ->orderBy('t.date', 'ASC')
//         ->get()
//         ->getResultArray();
// }

}