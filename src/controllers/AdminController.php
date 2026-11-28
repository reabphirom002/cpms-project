<?php

/**
 * AdminController
 * Manages all backend operations for the admin panel.
 * All methods within this class are protected and require the user to be an admin.
 */
class AdminController extends Controller
{
    private $pagodaModel;
    private $userModel; // It's good practice to load this too, if you plan to manage users.

    /**
     * Constructor: This method is called automatically when the class is created.
     * It checks for admin authentication and loads necessary models.
     */
    public function __construct()
    {
        // 1. Protect all methods: If the user is not an admin, redirect them to the login page.
        if (!isAdmin()) {
            header('Location: ' . URLROOT . '/auth/login');
            exit();
        }

        // 2. Load models needed for the admin panel.
        $this->pagodaModel = $this->model('Pagoda');
        $this->userModel = $this->model('User');
    }

    /**
     * Default method, redirects to the main dashboard.
     */
    public function index()
    {
        $this->dashboard();
    }

    /**
     * Displays the main admin dashboard page.
     */
    public function dashboard()
    {
        $totalPagodas = $this->pagodaModel->getTotalPagodasCount();
        $totalUsers = $this->userModel->getTotalUsersCount();
        $provinces = $this->pagodaModel->getAllProvinces();
        $totalProvinces = count($provinces);
        $recentPagodas = $this->pagodaModel->getRecentPagodas(5);
        $data = [
            'title' => 'Admin Dashboard',
            'totalPagodas' => $totalPagodas,
            'totalUsers' => $totalUsers,
            'totalProvinces' => $totalProvinces,
            'recentPagodas' => $recentPagodas
        ];
        $this->view('admin/dashboard', $data);
    }

    //======================================================================
    // PAGODA CRUD (Create, Read, Update, Delete) METHODS
    //======================================================================

    /**
     * READ: Displays a list of all pagodas in a table.
     */
    public function pagodas()
    {
        $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
        $pagodas = $this->pagodaModel->searchPagodasForAdmin($searchTerm);
        $data = [
            'pagodas' => $pagodas,
            'search_term' => $searchTerm
        ];
        $this->view('admin/pagodas/index', $data);
    }

    /**
     * CREATE (Step 1): Displays the form for adding a new pagoda.
     */
    public function addPagoda()
    {
        $provinces = $this->pagodaModel->getAllProvinces();
        $data = [
            'provinces' => $provinces,
            'name_kh' => '',
            'name_en' => '',
            'history_kh' => '',
            'history_en' => '',
            'image_url' => '',
            'province_id' => '',
            'established_year' => '',
            'abbot_name_kh' => '',
            'abbot_name_en' => '',
            'contact_phone' => '',
            'facebook_url' => '',
            'latitude' => '',
            'longitude' => '',
            'errors' => []
        ];
        $this->view('admin/pagodas/add', $data);
    }

    /**
     * CREATE (Step 2): Processes the submitted data from the 'addPagoda' form.
     */
    public function createPagoda()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $provinces = $this->pagodaModel->getAllProvinces();
            $data = [
                'provinces' => $provinces,
                'name_kh' => trim($_POST['name_kh']),
                'name_en' => trim($_POST['name_en']),
                'history_kh' => trim($_POST['history_kh']),
                'history_en' => trim($_POST['history_en']),
                'image_url' => trim($_POST['image_url']),
                'province_id' => $_POST['province_id'],
                'established_year' => trim($_POST['established_year']),
                'abbot_name_kh' => trim($_POST['abbot_name_kh']),
                'abbot_name_en' => trim($_POST['abbot_name_en']),
                'contact_phone' => trim($_POST['contact_phone']),
                'facebook_url' => trim($_POST['facebook_url']),
                'latitude' => trim($_POST['latitude']),
                'longitude' => trim($_POST['longitude']),
                'errors' => []
            ];

            // --- Validation ---
            if (empty($data['name_kh'])) {
                $data['errors']['name_kh'] = 'Please enter the Khmer name';
            }
            if (empty($data['name_en'])) {
                $data['errors']['name_en'] = 'Please enter the English name';
            }
            if (empty($data['province_id'])) {
                $data['errors']['province_id'] = 'Please select a province';
            }
            if (empty($data['image_url'])) {
                $data['errors']['image_url'] = 'Please enter an image URL';
            }
            if (empty($data['history_kh'])) {
                $data['errors']['history_kh'] = 'Please enter the Khmer history';
            }

            // --- Process ---
            if (empty($data['errors'])) {
                if ($this->pagodaModel->addPagoda($data)) {
                    flash('pagoda_message', 'Pagoda Added Successfully'); // Success
                    header('Location: ' . URLROOT . '/admin/pagodas');
                    exit();
                } else {
                    die('Something went wrong while adding the pagoda.'); // Error
                }
            } else {
                // If there are errors, show the form again with error messages.
                $this->view('admin/pagodas/add', $data);
            }
        } else {
            // If not a POST request, redirect to the list.
            header('Location: ' . URLROOT . '/admin/pagodas');
            exit();
        }
    }

    /**
     * UPDATE (Step 1): Displays the form for editing an existing pagoda.
     * @param int $id The ID of the pagoda to edit.
     */
    public function editPagoda($id)
    {
        $pagoda = $this->pagodaModel->getPagodaByIdForAdmin($id);
        if (!$pagoda) { // Redirect if pagoda doesn't exist
            header('Location: ' . URLROOT . '/admin/pagodas');
            exit();
        }
        $provinces = $this->pagodaModel->getAllProvinces();
        $data = [
            'id' => $id,
            'provinces' => $provinces,
            'name_kh' => $pagoda['name_kh'],
            'name_en' => $pagoda['name_en'],
            'history_kh' => $pagoda['history_kh'],
            'history_en' => $pagoda['history_en'],
            'image_url' => $pagoda['image_url'],
            'province_id' => $pagoda['province_id'],
            'established_year' => $pagoda['established_year'],
            'abbot_name_kh' => $pagoda['abbot_name_kh'],
            'abbot_name_en' => $pagoda['abbot_name_en'],
            'contact_phone' => $pagoda['contact_phone'],
            'facebook_url' => $pagoda['facebook_url'],
            'latitude' => $pagoda['latitude'],
            'longitude' => $pagoda['longitude'],
            'errors' => []
        ];
        $this->view('admin/pagodas/edit', $data);
    }

    /**
     * UPDATE (Step 2): Processes the submitted data from the 'editPagoda' form.
     * @param int $id The ID of the pagoda to update.
     */
    public function updatePagoda($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $provinces = $this->pagodaModel->getAllProvinces();
            $data = [
                'id' => $id,
                'provinces' => $provinces,
                'name_kh' => trim($_POST['name_kh']),
                'name_en' => trim($_POST['name_en']),
                'history_kh' => trim($_POST['history_kh']),
                'history_en' => trim($_POST['history_en']),
                'image_url' => trim($_POST['image_url']),
                'province_id' => $_POST['province_id'],
                'established_year' => trim($_POST['established_year']),
                'abbot_name_kh' => trim($_POST['abbot_name_kh']),
                'abbot_name_en' => trim($_POST['abbot_name_en']),
                'contact_phone' => trim($_POST['contact_phone']),
                'facebook_url' => trim($_POST['facebook_url']),
                'latitude' => trim($_POST['latitude']),
                'longitude' => trim($_POST['longitude']),
                'errors' => []
            ];

            // --- Validation ---
            if (empty($data['name_kh'])) {
                $data['errors']['name_kh'] = 'Please enter the Khmer name';
            }
            if (empty($data['name_en'])) {
                $data['errors']['name_en'] = 'Please enter the English name';
            }

            // --- Process ---
            if (empty($data['errors'])) {
                if ($this->pagodaModel->updatePagoda($data)) {
                    flash('pagoda_message', 'Pagoda Updated Successfully'); // Success
                    header('Location: ' . URLROOT . '/admin/pagodas');
                    exit();
                } else {
                    die('Something went wrong while updating the pagoda.'); // Error
                }
            } else {
                $this->view('admin/pagodas/edit', $data);
            }
        } else {
            header('Location: ' . URLROOT . '/admin/pagodas');
            exit();
        }
    }

    /**
     * DELETE: Deletes a pagoda from the database.
     * @param int $id The ID of the pagoda to delete.
     */
    public function deletePagoda($id)
    {
        // Ensure this is a POST request to prevent accidental deletion via URL.
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Check if the pagoda exists before trying to delete.
            if (!$this->pagodaModel->getPagodaByIdForAdmin($id)) {
                die('Pagoda not found.');
            }
            if ($this->pagodaModel->deletePagoda($id)) {
                flash('pagoda_message', 'Pagoda Removed', 'alert alert-danger'); // Success
                header('Location: ' . URLROOT . '/admin/pagodas');
                exit();
            } else {
                die('Something went wrong while deleting the pagoda.'); // Error
            }
        } else {
            header('Location: ' . URLROOT . '/admin/pagodas');
            exit();
        }
    }
}
