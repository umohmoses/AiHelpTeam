<?php
    
    
    class Blog extends Controller
    {
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index($post_slug = NULL)
{
    $this->handleRequest(function($isApi) use ($post_slug) {
        if (isset($post_slug)) {
            $post = $this->postModel->getPostBySlug($post_slug);
            if (empty($post)) {
                return $this->handleNotFound($isApi);
            }
            $data = [
                'post' => $post
            ];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('themes/' . getOption('active_theme') . '/blog/post', $data);
            }
        } else {
            $data = [
                'posts' => posts(2)
            ];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('themes/' . getOption('active_theme') . '/blog/index', $data);
            }
        }
    });
}


public function post_comment($id = null)
{
    $this->handleRequest(function($isApi) use ($id) {
        $post = post($id);

        if (empty($post)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitizeAndValidateData($_POST, [
                'post_comment' => ['required' => true]
            ], $isApi, 'themes/' . getOption('active_theme') . '/blog/' . $post->post_slug);

            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }

            $data['post_id'] = $id;
            $data['post_comment_added_by'] = user_id();

            if ($this->postModel->addComment($data)) {
                $this->handleSuccess($isApi, 'post', $post->post_id, 'blog/' . $post->post_slug, 'post_comment_added');
            } else {
                $this->handleOperationError($isApi, 'post', 'coment', 'blog/' . $post->post_slug);
            }
        } else {
            $this->view('themes/' . getOption('active_theme') . '/blog/' . $post->post_slug, ['post' => $post]);
        }
    });
}



public function post_reply($comment_id = NULL)
{
    $this->handleRequest(function($isApi) use ($comment_id) {
        $reply = $this->postModel->getPostCommentById($comment_id);
        if (empty($reply)) {
            return $this->handleNotFound($isApi);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitizeAndValidateData($_POST, [
                'post_comment' => ['required' => true]
            ], $isApi, 'themes/' . getOption('active_theme') . '/blog/' . $post->post_slug);

            if ($data === false) {
                return; // If data has errors, they are handled by handleValidationError.
            }

            $data['post_id'] = $reply->post_id;
            $data['post_comment_added_by'] = user_id();
            $data['post_comment_parent_id'] = $comment_id;

            if ($this->postModel->addComment($data)) {
                $this->handleSuccess($isApi, 'post', post($reply->post_id)->post_id, 'blog/' . post($reply->post_id)->post_slug, 'comment_reply_added');
            } else {
                $this->handleOperationError($isApi, 'post', 'comment', 'blog/' . post($reply->post_id)->post_slug, 'comment_reply_adding_failed');
            }
        } else {
            $this->view('themes/' . getOption('active_theme') . '/blog/' . post($reply->post_id)->post_slug, $data);
        }
    });
}


        
        public function category($category_slug = NULL)
{
    $this->handleRequest(function($isApi) use ($category_slug) {
        if (isset($category_slug)) {
            $category = $this->postModel->getPostCategoryBySlug($category_slug);
            if (empty($category)) {
                return $this->handleNotFound($isApi);
            }
            $data = [
                'category' => $category,
                'posts' => posts_by_category($category->post_category_id, 2)
            ];
            if ($isApi) {
                $this->jsonResponse($data);
            } else {
                $this->view('themes/' . getOption('active_theme') . '/blog/category', $data);
            }
        } else {
            return $this->handleNotFound($isApi);
        }
    });
}

        
        
    }
