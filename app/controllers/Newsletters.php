<?php

class Newsletters extends Controller
{
    public function __construct()
    {
        $this->checkSuperAdmin(); // Ensure only super admin can access
        require APPROOT . '/views/inc/load_models.php';
    }

    public function index()
    {
        $this->handleRequest(function($isApi) {
            $newsletters = newsletters();
            $data = ['newsletters' => $newsletters];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('newsletters/index', $data);
            }
        });
    }

    public function add()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Sanitize and validate input data
                $data = $this->sanitizeAndValidateData($_POST, [
                    'newsletter_title' => ['required' => true],
                    'newsletter_description' => ['required' => true, 'sanitize' => 'ignore_tags']
                ], $isApi, 'newsletters/add');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                // Additional data handling
                $data['newsletter_slug'] = generate_seo_url($data['newsletter_title']);
                $data['newsletter_sent_at'] = isset($_POST['send_to_subscribers']) ? now() : NULL;
                $data['newsletter_added_by'] = user_id();

                // Save the newsletter
                if ($id = $this->newsletterModel->addNewsletter($data)) {
                    if (!empty($data['newsletter_sent_at'])) {
                        foreach (subscribers(1) as $subscriber) {
                            sendCustomEmail($subscriber->subscriber_email, $data['newsletter_title'], $data['newsletter_description']);
                        }
                    }
                    $this->handleSuccess($isApi, 'newsletter', $id, 'newsletters/show/' . $id, 'newsletter_added');
                } else {
                    $this->handleOperationError($isApi, 'newsletter', 'add', 'newsletters/add');
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'newsletters/add', ['newsletter' => null]);
            }
        });
    }

    public function edit($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $newsletter = $this->newsletterModel->getNewsletterById($id);
            if (empty($newsletter)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'newsletter_title' => ['required' => true],
                    'newsletter_description' => ['required' => true, 'sanitize' => 'ignore_tags']
                ], $isApi, 'newsletters/edit');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['newsletter_id'] = $id;

                if ($this->newsletterModel->updateNewsletter($data)) {
                    $this->handleSuccess($isApi, 'newsletter', $id, 'newsletters/show/' . $id, 'newsletter_updated');
                } else {
                    $this->handleOperationError($isApi, 'newsletter', 'update', 'newsletters');
                }
            } else {
                $this->view('newsletters/edit', ['newsletter' => $newsletter]);
            }
        });
    }

    public function send($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $newsletter = $this->newsletterModel->getNewsletterById($id);
            if (empty($newsletter)) {
                return $this->handleNotFound($isApi);
            }

            $data = [
                'newsletter_id' => $id,
                'newsletter_sent_at' => now()
            ];

            if ($this->newsletterModel->sendNewsletter($data)) {
                foreach (subscribers(1) as $subscriber) {
                    sendCustomEmail($subscriber->subscriber_email, $newsletter->newsletter_title, $newsletter->newsletter_description);
                }
                $this->handleSuccess($isApi, 'newsletter', $id, 'newsletters/show/' . $id, 'newsletter_sent');
            } else {
                $this->handleOperationError($isApi, 'newsletter', 'send', 'newsletters/show/' . $id);
            }
        });
    }

    public function show($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $newsletter = $this->newsletterModel->getNewsletterById($id);
            if (empty($newsletter)) {
                return $this->handleNotFound($isApi);
            }

            $data = ['newsletter' => $newsletter];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('newsletters/show', $data);
            }
        });
    }

    public function delete($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $newsletter = $this->newsletterModel->getNewsletterById($id);
            if (empty($newsletter)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->newsletterModel->deleteNewsletter($id)) {
                    $this->handleSuccess($isApi, 'newsletter', $id, 'newsletters', 'newsletter_deleted');
                } else {
                    $this->handleOperationError($isApi, 'newsletter', 'delete', 'newsletters/show/' . $id);
                }
            } else {
                $this->handleInvalidMethod($isApi, 'newsletters');
            }
        });
    }
}
