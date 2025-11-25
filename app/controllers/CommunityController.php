<?php
class CommunityController {
    private $post;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        require_once __DIR__ . '/../models/Post.php';
        $this->post = new Post($db);
    }

    public function index() {
        // Get community posts
        $posts = [];
        try {
            $stmt = $this->post->readAll(20);
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Fetch comments for each post
            foreach ($posts as &$post) {
                $post['comments'] = $this->post->getComments($post['id']);
            }
        } catch (Exception $e) {
            $posts = [];
        }

        // Get community stats (mock data for now)
        $total_members = 150;
        $total_posts = count($posts);
        $completed_goals = 42;
        $total_tips = 67;

        include __DIR__ . '/../views/community/index.php';
    }

    public function create() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->post->user_id = $_SESSION['user_id'];
                $this->post->title = !empty($_POST['title']) ? htmlspecialchars($_POST['title']) : null;
                $this->post->content = htmlspecialchars($_POST['content']);
                $this->post->type = $_POST['type'];
                $this->post->is_public = isset($_POST['is_public']) ? 1 : 0;

                if ($this->post->create()) {
                    Helpers::setFlashMessage('success', Language::trans('post_created'));
                    Helpers::redirect('index.php?page=community');
                } else {
                    $error = Language::trans('error');
                }
            } catch (Exception $e) {
                $error = Language::trans('error') . ": " . $e->getMessage();
            }
        }

        include __DIR__ . '/../views/community/create.php';
    }

    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        // Get post details
        $post = $this->post->findById($id);
        
        // Verify ownership
        if (!$post || $post['user_id'] != $_SESSION['user_id']) {
            Helpers::setFlashMessage('error', Language::trans('error'));
            Helpers::redirect('index.php?page=community');
            return;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->post->id = $id;
                $this->post->title = !empty($_POST['title']) ? htmlspecialchars($_POST['title']) : null;
                $this->post->content = htmlspecialchars($_POST['content']);
                // Use posted type, or fallback to existing type
                if (isset($_POST['type']) && !empty($_POST['type'])) {
                    $this->post->type = $_POST['type'];
                } else {
                    $this->post->type = $post['type'];
                }
                $this->post->is_public = isset($_POST['is_public']) ? 1 : 0;

                if ($this->post->update()) {
                    Helpers::setFlashMessage('success', Language::trans('success'));
                    Helpers::redirect('index.php?page=community');
                } else {
                    $error = Language::trans('error');
                }
            } catch (Exception $e) {
                $error = Language::trans('error') . ": " . $e->getMessage();
            }
        }

        include __DIR__ . '/../views/community/edit.php';
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            
            // Get post details to verify ownership
            $post = $this->post->findById($id);
            
            if ($post && $post['user_id'] == $_SESSION['user_id']) {
                $this->post->id = $id;
                if ($this->post->delete()) {
                    Helpers::setFlashMessage('success', Language::trans('success'));
                } else {
                    Helpers::setFlashMessage('error', Language::trans('error'));
                }
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }
        
        Helpers::redirect('index.php?page=community');
    }

    public function like() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
            
            if ($this->post->addLike($post_id, $_SESSION['user_id'])) {
                Helpers::setFlashMessage('success', Language::trans('like'));
            } else {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
        }
        
        Helpers::redirect('index.php?page=community');
    }

    public function addComment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post_id = intval($_POST['post_id']);
            $content = htmlspecialchars(trim($_POST['content']));
            
            if (empty($content)) {
                Helpers::setFlashMessage('error', Language::trans('required_field'));
                Helpers::redirect('index.php?page=community');
                return;
            }
            
            try {
                $stmt = $this->db->prepare("
                    INSERT INTO comments (post_id, user_id, content) 
                    VALUES (:post_id, :user_id, :content)
                ");
                $stmt->execute([
                    ':post_id' => $post_id,
                    ':user_id' => $_SESSION['user_id'],
                    ':content' => $content
                ]);
                
                // Update comments count
                $updateStmt = $this->db->prepare("UPDATE posts SET comments_count = comments_count + 1 WHERE id = :post_id");
                $updateStmt->execute([':post_id' => $post_id]);

                Helpers::setFlashMessage('success', Language::trans('comment_posted'));
            } catch (Exception $e) {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
            
            Helpers::redirect('index.php?page=community');
        }
    }

    public function sharePost() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post_id = intval($_POST['post_id']);
            
            try {
                $stmt = $this->db->prepare("
                    INSERT IGNORE INTO shares (post_id, user_id) 
                    VALUES (:post_id, :user_id)
                ");
                $stmt->execute([
                    ':post_id' => $post_id,
                    ':user_id' => $_SESSION['user_id']
                ]);
                
                Helpers::setFlashMessage('success', Language::trans('post_shared'));
            } catch (Exception $e) {
                Helpers::setFlashMessage('error', Language::trans('error'));
            }
            
            Helpers::redirect('index.php?page=community');
        }
    }
}
?>