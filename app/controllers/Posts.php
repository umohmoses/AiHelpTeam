<?php

class Posts extends Controller
{
    public function __construct()
    {
        $this->checkLoggedIn();
        require APPROOT . '/views/inc/load_models.php';
    }

    public function index()
    {
        $this->handleRequest(function($isApi) {
            $posts = posts();
            $data = ['posts' => $posts];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('posts/index', $data);
            }
        });
    }

    public function add()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Use sanitizeAndValidateData to handle all POST sanitization and validation
                $data = $this->sanitizeAndValidateData($_POST, [
                    'post_title' => ['required' => true],
                    'post_category_id' => ['required' => true],
                    'post_description' => ['required' => true, 'sanitize' => 'ignore_tags'],
                    'post_status_id' => ['required' => false]
                ], $isApi, 'posts/add');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                // Handle file upload for featured_image
                $data['post_featured_image'] = $this->handleFileUpload('featured_image', 'media', APPROOT . MEDIA_FOLDER, true);
                
                // Save post if validation passes
                if ($id = $this->postModel->addPost($data)) {
                    $this->handleSuccess($isApi, 'post', $id, 'posts/show/' . $id, 'post_added');
                } else {
                    $this->handleOperationError($isApi, 'post', 'add', 'posts/add');
                }
            } else {
                $this->handleInvalidMethod($isApi, null, 'posts/add', ['post' => null]);
            }
        });
    }

    public function edit($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $post = post($id);
            if (empty($post)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'post_title' => ['required' => true],
                    'post_category_id' => ['required' => true],
                    'post_description' => ['required' => true, 'sanitize' => 'ignore_tags'],
                    'post_status_id' => ['required' => false]
                ], $isApi, 'posts/edit');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['post_id'] = $id;

                if ($this->postModel->updatePost($data)) {
                    $this->handleSuccess($isApi, 'post', $id, 'posts/show/' . $id, 'post_updated');
                } else {
                    $this->handleOperationError($isApi, 'post', 'update', 'posts');
                }
            } else {
                $this->view('posts/edit', ['post' => $post]);
            }
        });
    }

    public function update_featured_image($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $post = post($id);
            if (empty($post)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data['post_featured_image'] = $this->handleFileUpload('featured_image', 'media', APPROOT . MEDIA_FOLDER, true);
                if ($data['post_featured_image'] === false) {
				    // Handle error when the file upload fails
				    $data['input_error'][] = 'file_upload_failed';
				}

                $data['post_id'] = $id;

                if ($this->postModel->updateFeaturedImage($data)) {
                    unlinkUploads('media', $post->post_featured_image);
                    $this->handleSuccess($isApi, 'post', $id, 'posts/show/' . $id, 'featured_image_updated');
                } else {
                    $this->handleOperationError($isApi, 'post', 'update_featured_image', 'posts');
                }
            } else {
                $this->handleInvalidMethod($isApi, true, 'posts/show', $data);
            }
        });
    }

    public function show($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $post = post($id);
            if (empty($post)) {
                return $this->handleNotFound($isApi);
            }

            $data = ['post' => $post];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('posts/show', $data);
            }
        });
    }

    public function delete($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $post = post($id);
            if (empty($post)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                if ($this->postModel->deletePost($id)) {
                    $this->handleSuccess($isApi, 'post', $id, 'posts', 'post_deleted');
                } else {
                    $this->handleOperationError($isApi, 'post', 'delete', 'posts/show/' . $id);
                }
            } else {
                $this->handleInvalidMethod($isApi, 'posts');
            }
        });
    }

    // Category-related methods...

    public function categories()
    {
        $this->handleRequest(function($isApi) {
            $categories = $this->postModel->getPostCategories();
            $data = ['categories' => $categories];

            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('posts/categories', $data);
            }
        });
    }

    public function category($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $category = $this->postModel->getPostCategoryById($id);
            if (empty($category)) {
                return $this->handleNotFound($isApi);
            }

            $data = ['category' => $category];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('posts/category', $data);
            }
        });
    }

    public function add_category()
    {
        $this->handleRequest(function($isApi) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'post_category_name' => ['required' => true],
                    'post_category_status_id' => ['required' => false]
                ], $isApi, 'posts/add_category');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                if ($id = $this->postModel->addPostCategory($data)) {
                    $this->handleSuccess($isApi, 'post_category', $id, 'posts/category/' . $id, 'post_category_added');
                } else {
                    $this->handleOperationError($isApi, 'post_category', 'add', 'posts/add_category');
                }
            } else {
                $this->handleInvalidMethod($isApi, 'posts/add_category');
            }
        });
    }

    public function edit_category($id = NULL)
    {
        $this->handleRequest(function($isApi) use ($id) {
            $category = $this->postModel->getPostCategoryById($id);
            if (empty($category)) {
                return $this->handleNotFound($isApi);
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = $this->sanitizeAndValidateData($_POST, [
                    'post_category_name' => ['required' => true],
                    'post_category_status_id' => ['required' => false]
                ], $isApi, 'posts/edit_category');

                if ($data === false) {
                    return; // If data has errors, they are handled by handleValidationError.
                }

                $data['post_category_id'] = $id;

                if ($this->postModel->updatePostCategory($data)) {
                    $this->handleSuccess($isApi, 'post_category', $id, 'posts/category/' . $id, 'post_category_updated');
                } else {
                    $this->handleOperationError($isApi, 'post_category', 'update', 'posts/category/' . $id);
                }
            } else {
                $this->view('posts/edit_category', ['category' => $category]);
            }
        });
    }
}
