<?php

class Faqs extends Controller
{
    public function __construct()
    {
        $this->checkLoggedIn();
        $this->checkSuperAdmin();
        require APPROOT . '/views/inc/load_models.php';
    }

    public function index()
    {
        $this->handleRequest(function($isApi) {
            $faqs = faqs();
            $data = ['faqs' => $faqs];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('faqs/index', $data);
            }
        });
    }

    public function add()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Use sanitizeAndValidateData to handle all POST sanitization and validation
                $data = $this->sanitizeAndValidateData($_POST, [
                    'question' => ['required' => true],
                    'answer' => ['required' => true, 'sanitize' => 'ignore_tags'],
                    'faq_status_id' => ['required' => false]
                ], $isApi, 'faqs/add');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                // Save faq if validation passes
                if ($id = $this->faqModel->addFaq($data)) {
                    $this->handleSuccess($isApi, 'faq', $id, 'faqs/show/' . $id, 'faq_added');
                } else {
                    $this->handleOperationError($isApi, 'faq', 'add', 'faqs/add');
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'faqs/add', ['faq' => null]);
            }
        });
    }

    public function edit($id = null)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $faq = faq($id);

            if (empty($faq)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'question' => ['required' => true],
                    'answer' => ['required' => true, 'sanitize' => 'ignore_tags'],
                    'faq_status_id' => ['required' => false]
                ], $isApi, 'faqs/edit');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['faq_id'] = $id;

                if ($this->faqModel->updateFaq($data)) {
                    $this->handleSuccess($isApi, 'faq', $id, 'faqs/show/' . $id, 'faq_updated');
                } else {
                    $this->handleOperationError($isApi, 'faq', 'update', 'faqs');
                }
            } else {
                $this->view('faqs/edit', ['faq' => $faq]);
            }
        });
    }

    public function show($id = null)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $faq = faq($id);

            if (empty($faq)) {
                $this->handleNotFound($isApi);
            }

            $data = ['faq' => $faq];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('faqs/show', $data);
            }
        });
    }

    public function delete($id = null)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $faq = faq($id);

            if (empty($faq)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->faqModel->deleteFaq($id)) {
                    return $this->handleSuccess($isApi, 'faq', $id, 'faqs', 'faq_deleted');
                } else {
                    $this->handleOperationError($isApi, 'faq', 'delete', 'faqs');
                }
            } else {
                $this->handleInvalidMethod($isApi, 'faqs');
            }
        });
    }
}
