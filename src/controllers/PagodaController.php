<?php
class PagodaController extends Controller
{
    private $pagodaModel;

    public function __construct()
    {
        $this->pagodaModel = $this->model('Pagoda');
    }

    /**
     * Shows the detail page for a single pagoda.
     * If no ID is provided in the URL, it will default to showing Wat Phnom (ID 14).
     * @param int|null $id The ID of the pagoda from the URL.
     */
    public function detail($id = null)
    {
        // 1. Define the ID to be used for fetching data.
        $target_id = null;
        $default_id = 14; // Set the ID for Wat Phnom as the default.

        // 2. Check the ID from the URL.
        if (!empty($id) && is_numeric($id) && $id > 0) {
            // If a valid ID is provided, use it.
            $target_id = $id;
        } else {
            // If no ID is provided or the ID is invalid, use the default ID.
            $target_id = $default_id;
        }

        // 3. Fetch the pagoda data from the model using the determined ID.
        $pagoda = $this->pagodaModel->getPagodaById($target_id);

        // 4. Check if a pagoda was found.
        if (!$pagoda) {
            // If no data is found (e.g., the default ID is wrong), redirect to the homepage with an error message.
            flash('pagoda_message', 'Could not find the requested pagoda.', 'alert alert-danger');
            header('Location: ' . URLROOT);
            exit();
        }

        // 5. If everything is fine, prepare the data and load the view.
        $data = [
            'pagoda' => $pagoda
        ];

        $this->view('pagodas/detail', $data);
    }
}
