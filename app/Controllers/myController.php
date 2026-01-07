<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\MyModel;

use TCPDF;
class myController extends Controller
{
      protected $MyModel;

  public function __construct()
    {
        $db=db_connect();
        $this->MyModel=new myModel($db);
        $this->session=session();
        
    }

    public function signup()
    {
        return view('signup');
    }


    public function save_signup()
    {
    if ($this->request->getMethod() == 'post') {

        $form = $this->request->getPost();
        $session = session();

        if ($form['password'] !== $form['repassword']) {
            $session->setFlashdata('signup_error', 'Passwords do not match!');
            return redirect()->to('/signup');
        }

        $data = [
            'added_by'   => 1,
            'full_name'  => $form['full_name'],
            'username'   => $form['username'],
            'email'      => $form['email'],
            'phone'      => $form['phone'],
            'gender'     => $form['gender'],
            'password'   => password_hash($form['password'], PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->MyModel->insert_to_tb('tbl_fintrack_users', $data);

        // SUCCESS FLASH MESSAGE
        $session->setFlashdata('signup_success', '🎉 Successfully Registered! Please Login.');

        return redirect()->to('/');
    }

    return view('signup');
    }


     public function login()
    {
        return view('login');
    }


    public function save_login()
{
    if ($this->request->getMethod() !== 'post') {
        return redirect()->to('/');
    }

    $logindatas = $this->request->getPost();
    $session = session();

    // Fetch user including role
    $details = $this->MyModel->select_data(
        'tbl_fintrack_users',
        'id, full_name, password, username, email, role',
        ['username' => $logindatas['username']]
    );

    // User not found
    if (empty($details)) {
        $session->setFlashdata('error_login', '❌ Username does not exist!');
        return redirect()->to('/');
    }

    // Verify password
    if (!password_verify($logindatas['password'], $details[0]['password'])) {
        $session->setFlashdata('error_login', '❌ Incorrect password!');
        return redirect()->to('/');
    }

    // Store session
    $session->set([
        'user_id'   => $details[0]['id'],
        'full_name' => $details[0]['full_name'],
        'username'  => $details[0]['username'],
        'email'     => $details[0]['email'],
        'role'      => $details[0]['role'], // 🔑 important
        'logged_in' => true
    ]);

    $session->setFlashdata(
        'login_success',
        '🎉 Welcome ' . $details[0]['full_name'] . '!'
    );

    // 🔀 ROLE-BASED REDIRECT
    if (
        $details[0]['role'] == 1 &&
        $details[0]['username'] === 'admin@gmail.com'
    ) {
        return redirect()->to('/admin_dashboard');
    }

    return redirect()->to('/home');
}

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/');
    }
public function admin_dashboard()
{
    if (!session()->get('logged_in') || session()->get('role') != 1) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }


    $data = [
        // COUNTS
        'incomeCategoryCount'  => $this->MyModel->count_categories_by_type(1),
        'expenseCategoryCount' => $this->MyModel->count_categories_by_type(0),
        'mopCount'             => $this->MyModel->count_modes_of_payment(),

        // LISTS
        'incomeCategories'  => $this->MyModel->get_categories_by_type(1),
        'expenseCategories' => $this->MyModel->get_categories_by_type(0),
        'modesOfPayment'    => $this->MyModel->get_modes_of_payment(),
    ];

    return view('admin_dashboard', $data);
}


public function add_expense_category(){
    // Allow only logged-in users (admin check can be added later)
    if (!session()->get('logged_in')) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Unauthorized access'
        ]);
    }

    $name = trim($this->request->getPost('name'));

    if ($name === '') {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Category name is required'
        ]);
    }

    $data = [
        'name'   => $name,
        'type'   => 0,   // Expense
        'status' => 0    // Active
    ];

    $this->MyModel->insert_to_tb('tbl_category', $data);

    return $this->response->setJSON([
        'status'  => 'success',
        'message' => 'Expense category added successfully'
    ]);
}
public function add_income_category()
{
    // Allow only logged-in users (admin check can be added later)
    if (!session()->get('logged_in')) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Unauthorized access'
        ]);
    }

    $name = trim($this->request->getPost('name'));

    if ($name === '') {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Category name is required'
        ]);
    }

    $data = [
        'name'   => $name,
        'type'   => 1,   // Income
        'status' => 0    // Active
    ];

    $this->MyModel->insert_to_tb('tbl_category', $data);

    return $this->response->setJSON([
        'status'  => 'success',
        'message' => 'Income category added successfully'
    ]);
}

public function add_mop(){
    // Allow only logged-in users (admin check can be added later)
    if (!session()->get('logged_in')) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Unauthorized access'
        ]);
    }

    $name = trim($this->request->getPost('name'));

    if ($name === '') {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Mode of Payment name is required'
        ]);
    }
    $data = [
        'name'   => $name,
        'status' => 0    // Active
    ];
    $this->MyModel->insert_to_tb('tbl_mop', $data);
    return $this->response->setJSON([
        'status'  => 'success',
        'message' => 'Mode of Payment added successfully'
    ]);

}
   public function home()
{
     if (!session()->get('logged_in') && session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }

    $db = \Config\Database::connect();

    // Total Income
    $income = $db->table('tbl_transactions')
                ->selectSum('amount')
                ->where('type', 1)
                ->where('status', 0)
                ->get()->getRow()->amount;

    // Total Expense
    $expense = $db->table('tbl_transactions')
                ->selectSum('amount')
                ->where('type', 0)
                ->where('status', 0)
                ->get()->getRow()->amount;

   $top_income = $db->table('tbl_transactions t')
    ->select('c.name as category, SUM(t.amount) as total')
    ->join('tbl_category c', 'c.id = t.category')
    ->where('t.type', 1)  // income
    ->where('t.status', 0)
    ->groupBy('t.category')
    ->orderBy('total', 'DESC')
    ->limit(5)
    ->get()
    ->getResult();

$data['top_income'] = $top_income;


   // TOP 5 EXPENSE CATEGORIES (Category-wise total)
$top_expense = $db->table('tbl_transactions t')
    ->select('c.name as category, SUM(t.amount) as total')
    ->join('tbl_category c', 'c.id = t.category')
    ->where('t.type', 0)   // expense
    ->where('t.status', 0)
    ->groupBy('t.category')
    ->orderBy('total', 'DESC')
    ->limit(5)
    ->get()
    ->getResult();

    // PASS DATA TO VIEW
    $data = [
        'income'      => $income ?? 0,
        'expense'     => $expense ?? 0,
        'top_income'  => $top_income,
        'top_expense' => $top_expense
    ];

    return view('home', $data);
}


 public function get_categories()
{
    // Retrieve the type_id from the POST request
    $id = $this->request->getPost('type_id');

    // Prepare the condition for the query
    $categories = $this->MyModel->select_data('tbl_category', 'id,name', ['type' => $id]);

    // Return the categories as JSON response
    return $this->response->setJSON($categories);
}

public function get_modes()
{

    // Fetch payment modes based on type (Income or Expense)
    $modes = $this->MyModel->select_data('tbl_mop', ['id', 'name'],['status' => 0]);

    // Return payment modes as JSON response
    return $this->response->setJSON($modes);
}


        public function add_transaction_list()
            {
                   // Check login session
    if (!session()->get('logged_in')) {
        return redirect()->to('/');  // redirect to login
    }
                $modes = $this->MyModel->select_data('tbl_mop', ['id', 'name'],['status' => 0]);
                $categories = $this->MyModel->select_data('tbl_category', 'id,name', []);
                return view('add_transactionlist', ['modes' => $modes, 'categories' => $categories]);
            }
            

public function save_transaction()
{
       // Check login session
    if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
    // Retrieve form data
    $formdatas = $this->request->getPost();
    
    // Check if date is present in form data
    if (isset($formdatas['date']) && !empty($formdatas['date'])) {
        $dates = $formdatas['date'];  // Array of dates entered by user
        $voucher_no = $formdatas['voucher_no']; // Voucher numbers
        $types = $formdatas['type']; // Types (income/expense)
        $categories = $formdatas['category']; // Categories
        $amounts = $formdatas['amount']; // Amounts
        $modes = $formdatas['mode']; // Payment modes
        $status = 0; // Status (active)
        $remarks = $formdatas['remarks']; // Remarks
        
        // Loop through each entry and insert into the database using for loop
        $count = count($dates); // Get the total number of entries
        
        for ($i = 0; $i < $count; $i++) {
            $data = [
                'date' => $dates[$i],
                'voucher_no' => $voucher_no[$i],
                'type' => $types[$i],
                'category' => $categories[$i],
                'amount' => $amounts[$i],
                'mode' => $modes[$i],
                'remarks' => $remarks[$i],
                'added_by'   => 1,
                'status'     => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            
            // Call the insert function to save each transaction
            $this->MyModel->insert_to_tb('tbl_transactions', $data);
        }

        // Return success response
        return $this->response->setJSON(['status' => 'success', 'message' => 'Transactions saved successfully.']);
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'No transaction data received.']);
    }
}

public function income_list()
{
    if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
      // POST filter inputs
    $from_date = $this->request->getPost('from_date');
    $to_date   = $this->request->getPost('to_date');
    $category  = $this->request->getPost('category');
    // Fetch transactions with status = 0 (only active ones)
   $transactions = $this->MyModel->get_filtered_transactions(
        1, 
        $from_date, 
        $to_date, 
        $category
    );
    $categories = $this->MyModel->select_data('tbl_category', 'id,name', ['type' => 1]);
    // Pass the data to the view
    return view('moneylist', [
        'transactions' => $transactions, 
        'type' => 'Income',
        'categories'   => $categories,
        'from_date'    => $from_date,
        'to_date'      => $to_date,
        'category_id'  => $category
        ]  // Conditions should be inside the same array
    );
}
public function expense_list()
{
    if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }

    // POST Inputs
    $from_date = $this->request->getPost('from_date');
    $to_date   = $this->request->getPost('to_date');
    $category  = $this->request->getPost('category');

    // Fetch filtered expense (type = 0)
    $transactions = $this->MyModel->get_filtered_transactions(
        0,
        $from_date,
        $to_date,
        $category
    );

    // Load categories for dropdown
    $categories = $this->MyModel->select_data('tbl_category', 'id,name', ['type' => 0]);

    return view('moneylist', [
        'transactions' => $transactions,
        'type'         => 'Expense',
        'categories'   => $categories,
        'from_date'    => $from_date,
        'to_date'      => $to_date,
        'category_id'  => $category
    ]);
}



public function edit_transactionlist($id)
{
    // Check login session
   if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }

    // Fetch transaction details by ID
    $transaction = $this->MyModel->select_data('tbl_transactions', '*', ['id' => $id, 'status' => 0]);

    // Fetch the associated file information
    $file = $this->MyModel->select_data('tbl_file_uploads', '*', ['voucher_no' => $transaction[0]['voucher_no']]);

    $modes = $this->MyModel->select_data('tbl_mop', ['id', 'name']);
    $categories = $this->MyModel->select_data('tbl_category', 'id,name', []);
    
    // Check if the transaction was not found (i.e., empty array or no results)
    if (empty($transaction)) {
        return redirect()->to('/home')->with('error', 'Transaction not found.');
    } else {
        // If transaction is found, pass transaction, file, and categories to the view
        return view('edit_transactionlist', [
            'transaction' => $transaction[0],
            'categories' => $categories,
            'modes' => $modes,
            'file' => $file ? $file[0] : null // Pass file data if it exists
        ]);
    }
}



public function save_edit_transaction()
{
    if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }

    $transactionData = $this->request->getPost();
    $type = $transactionData['type'];  // 1 = income, 0 = expense

    // Prepare updated data
    $updatedData = [
        'date'     => $transactionData['date'],
        'category' => $transactionData['category'],
        'amount'   => $transactionData['amount'],
        'mode'     => $transactionData['mode'],
        'remarks'  => $transactionData['remarks'],
        'type'     => $transactionData['type'],
    ];

    // Check if a new file is uploaded
    $file = $this->request->getFile('upload_file');
    $currentFileName = $transactionData['current_file_name'];  // Assuming the current file name is passed

    if ($file && $file->isValid()) {
        // If a new file is uploaded, generate new file name
        $newName = $transactionData['voucher_no'] . '_' . time() . '.' . $file->getExtension();

        // Move file to the server
        $file->move(FCPATH . 'uploads/files', $newName);

        // Update file information in the database
        $fileData = [
            'file_name' => $newName,
            'voucher_no' => $transactionData['voucher_no'],
        ];

        // Update file in the database if needed
        $this->MyModel->update_data('tbl_file_uploads', $fileData, ['voucher_no' => $transactionData['voucher_no']]);

        // If there's an old file, delete it from the server
        if ($currentFileName && file_exists(FCPATH . 'uploads/files/' . $currentFileName)) {
            unlink(FCPATH . 'uploads/files/' . $currentFileName);
        }
    }

    // Update transaction in the database
    $this->MyModel->update_data('tbl_transactions', $updatedData, ['id' => $transactionData['id']]);

    // Redirect based on type
    if ($type == 1) {
        return redirect()->to(base_url('income_list'))->with('edited-success', '🎉 Income Updated Successfully!');
    } else {
        return redirect()->to(base_url('expense_list'))->with('edited-success', '🎉 Expense Updated Successfully!');
    }
}

public function transaction_view($id)
{
    if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
    // Fetch transaction details by ID
    $transaction = $this->MyModel->select_data('tbl_transactions', '*', ['id' => $id]);
    
    // Fetch payment modes
    $modes = $this->MyModel->select_data('tbl_mop', ['id', 'name'], ['status' => 0]);
    
    // Fetch categories for the dropdown
    $categories = $this->MyModel->select_data('tbl_category', 'id,name', []);
    
    // Fetch the file linked to this transaction
    $voucher_no = $transaction[0]['voucher_no'];  // Assuming voucher_no is stored in the transaction
    $type = $transaction[0]['type'];  // Assuming type is stored in the transaction
    $category = $transaction[0]['category'];  // Assuming category is stored in the transaction
    
    // Query for the file uploaded corresponding to this voucher_no, type, and category
    $file = $this->MyModel->select_data('tbl_file_uploads', '*', [
        'voucher_no' => $voucher_no,
        'type' => $type,
        'category' => $category
    ]);

    // Check if the transaction was not found
    if (empty($transaction)) {
        return redirect()->to('/home')->with('error', 'Transaction not found.');
    } else {
        // Pass transaction, categories, modes, and file data to the view
        return view('transaction_view', [
            'transaction' => $transaction[0], // Pass the first transaction result
            'categories' => $categories,       // Pass the categories list
            'modes' => $modes,
            'file' => !empty($file) ? $file[0] : null // Pass file data if found, else null
        ]);
    }
}

public function delete_transaction()
{
    if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
    $id = $this->request->getPost('id'); // Get the 'id' from the URL

    // // Get the associated file details for the transaction
    // $file = $this->MyModel->select_data('tbl_file_uploads', '*', ['voucher_no' => $id]);

    // // If the file exists, delete it from the server
    // if ($file) {
    //     $filePath = FCPATH . 'uploads/files/' . $file[0]['file_name'];
    //     if (file_exists($filePath)) {
    //         unlink($filePath); // Delete the file
    //     }
    // }

    // Update the transaction status to 1 (mark as deleted)
    $updatedata = [
        'status' => 1, // Mark as deleted
    ];
    // Update the transaction with the given ID
    $this->MyModel->update_data('tbl_transactions', $updatedata, ['id' => $id]);

    // Set a success message for feedback
    session()->setFlashdata('deleted-success', '🎉 Transaction Deleted Successfully!');

    // Go back to previous page
    return redirect()->back();
}



public function soa($mop_id = null)
{
    if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
    $db = \Config\Database::connect();

    $data['mops'] = $db->table('tbl_mop')->get()->getResultArray();
    $data['categories'] = $db->table('tbl_category')->get()->getResultArray();

    $from_date = $this->request->getGet('from_date');
    $to_date   = $this->request->getGet('to_date');
    $category  = $this->request->getGet('category');

    $builder = $db->table('tbl_transactions t')
        ->select('t.date, t.type, c.name AS category, t.amount')
        ->join('tbl_category c', 'c.id = t.category')
        ->where('t.status', 0); // ✅ MUST BE HERE

    if ($mop_id !== null) {
        $builder->where('t.mode', $mop_id);
    }

    if (!empty($from_date)) {
        $builder->where('DATE(t.date) >=', $from_date); // ✅ FIX
    }

    if (!empty($to_date)) {
        $builder->where('DATE(t.date) <=', $to_date);   // ✅ FIX
    }

    if (!empty($category)) {
        $builder->where('t.category', $category);
    }

    $data['transactions'] = $builder
        ->orderBy('t.date', 'ASC')
        ->get()
        ->getResultArray();

    $data['selected_mop'] = $mop_id;
    $data['from_date']   = $from_date;
    $data['to_date']     = $to_date;
    $data['sel_category'] = $category;

    return view('soa', $data);
}

public function soa_export_pdf($mop_id = null)
{
      if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
    $db = \Config\Database::connect();

    $from_date = $this->request->getGet('from_date');
    $to_date   = $this->request->getGet('to_date');
    $category  = $this->request->getGet('category');

    $builder = $db->table('tbl_transactions t')
        ->select('t.date, t.type, c.name AS category, t.amount')
        ->join('tbl_category c', 'c.id = t.category')
        ->where('t.status', 0); // ✅ SAME AS SCREEN

    if ($mop_id !== null) {
        $builder->where('t.mode', $mop_id);
    }

    if (!empty($from_date)) {
        $builder->where('DATE(t.date) >=', $from_date);
    }

    if (!empty($to_date)) {
        $builder->where('DATE(t.date) <=', $to_date);
    }

    if (!empty($category)) {
        $builder->where('t.category', $category);
    }

    $transactions = $builder
        ->orderBy('t.date', 'ASC')
        ->get()
        ->getResultArray();

    // ===== TCPDF =====
    $pdf = new \TCPDF('P', 'mm', 'A4');
    $pdf->SetAutoPageBreak(true, 15);
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 9);

    $balance = 0;

    $html = '
    <h3 style="text-align:center;">Statement of Accounts</h3>
    <table border="1" cellpadding="4" width="100%">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($transactions as $row) {
        if ($row['type'] == 0) {
            $debit = '';
            $credit = $row['amount'];
            $balance -= $row['amount'];
        } else {
            $debit = $row['amount'];
            $credit = '';
            $balance += $row['amount'];
        }

        $html .= "
        <tr>
            <td>{$row['date']}</td>
            <td>" . ($row['type'] ? 'Income' : 'Expense') . "</td>
            <td align='right'>$debit</td>
            <td align='right'>$credit</td>
            <td align='right'>$balance</td>
        </tr>";
    }

    $html .= '</tbody></table>';

    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('Statement_of_Accounts.pdf', 'I');
    exit;
}


// Method to handle getting vouchers based on type and category
    public function get_vouchers()
    {
        // Retrieve type and category from POST data
        $type = $this->request->getPost('type');
        $category = $this->request->getPost('category');

        // Validate the input
        if (is_null($type) || is_null($category)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Type and Category are required']);
        }

        // Fetch vouchers using the model function
        $vouchers = $this->MyModel->get_vouchers_by_type_and_category($type, $category);

        // Return the result as JSON
        return $this->response->setJSON($vouchers);
    }

public function file_upload()
{ 
    if (!session()->get('logged_in') || session()->get('role') != 1) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
   return view('file_upload');
}
public function save_file_upload()
{
    if ($this->request->getMethod() !== 'post') {
        return redirect()->back()->with('error', 'Invalid request');
    }

    $voucherNo = $this->request->getPost('voucher_no');
    $type      = $this->request->getPost('type');
    $category  = $this->request->getPost('category');
    $file      = $this->request->getFile('upload_file');

    if (!$voucherNo || !$type || !$category) {
        return redirect()->back()->with('error', 'Missing required data');
    }

    if (!$file || !$file->isValid()) {
        return redirect()->back()->with('error', 'Please select a valid file');
    }

    $newName = $voucherNo . '_' . time() . '.' . $file->getExtension();
    $file->move(FCPATH . 'uploads/files', $newName);

    $data = [
        'voucher_no'    => $voucherNo,   // 🔑 link to transaction
        'type'       => $type,
        'category'   => $category,
        'file_name'  => $newName,
        'added_by'   => session()->get('user_id') ?? 1,
        'status'     => 0,
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $this->MyModel->insert_to_tb('tbl_file_uploads', $data);

    return redirect()->to('/file_list')
        ->with('success', 'File uploaded successfully');
}

    public function file_list()
    {
          // Check login session
  if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
        $files = $this->MyModel->select_data('tbl_file_uploads', '*', ['status' => 0], []);
        return view('file_upload', ['files' => $files]
);

    }
    public function delete_file($id)
{
      // Check login session
     if (!session()->get('logged_in') || session()->get('role') != 1) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
     $updatedata = [
        'status' => 1, // Mark as deleted
    ];
    // dd($id);
    dd($updatedata);
    $this->MyModel->update_data('tbl_file_uploads', $updatedata, ['id' => $id]);
    return redirect()->back();
}
public function edit_file_upload()
{
     if (!session()->get('logged_in') || session()->get('role') != 0) {
        return redirect()->to('/')
            ->with('error', 'Unauthorized access');
    }
    $id        = $this->request->getPost('id');
    $voucher   = $this->request->getPost('voucher_no');
    $type      = $this->request->getPost('type');
    $categories = $this->MyModel->select_data('tbl_category', 'id,name', ['type' => $id]);

    $data = [
        'voucher_no' => $voucher,
        'type'       => $type,
        'category'   => $category
    ];

    $file = $this->request->getFile('upload_file');

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/files', $newName);
        $data['file_name'] = $newName;
    }

    $this->MyModel->update_to_tb(
        'tbl_file_uploads',
        $data,
        ['id' => $id]
    );

    return redirect()->to('/file_list')
        ->with('success', 'File details updated successfully');
}

}