<?php
class HomeController extends Controller
{
    private $pagodaModel;

    public function __construct()
    {
        $this->pagodaModel = $this->model('Pagoda');
    }

    public function index()
    {
        $pagodas = $this->pagodaModel->getAllPagodas();
        $data = [
            'pagodas' => $pagodas
        ];
        $this->view('home/index', $data);
    }

    /**
     * Handles language switching.
     * This method is now robust and handles both AJAX and direct URL access.
     * @param string $lang The language to switch to ('kh' or 'en').
     */
    public function switchLang($lang = 'en')
    {
        // 1. Set the language in the session regardless of the request type
        Language::setLang($lang);

        // 2. Check if the request is an AJAX request (sent by our JavaScript)
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            // This is an AJAX request
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit(); // Stop the script
        } else {
            // This is a normal, direct URL access (Fallback)
            // Redirect the user back to the previous page or homepage
            $redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : URLROOT;
            header('Location: ' . $redirect_url);
            exit(); // Stop the script
        }
    }
}
