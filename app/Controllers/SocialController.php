<?php

namespace App\Controllers;

use Core\View;
use Core\Auth;
use Core\SocialManager;
use Core\CSRF;
use Core\Validator;

class SocialController extends Controller
{
    private $socialManager;

    public function __construct()
    {
        parent::__construct();
        $this->socialManager = SocialManager::getInstance();
    }

    /**
     * Social feed
     */
    public function feed()
    {
        $userId = Auth::check() ? Auth::user()->id : null;
        $posts = $this->socialManager->getSocialFeed($userId, 20, 0);
        
        View::render('social/feed', [
            'title' => 'Sosyal Feed',
            'user' => Auth::user(),
            'posts' => $posts,
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * User profile
     */
    public function profile($id = null)
    {
        $userId = $id ?? (Auth::check() ? Auth::user()->id : null);
        if (!$userId) {
            $this->redirect('/login');
        }

        $profile = $this->socialManager->getUserProfile($userId);
        $user = Auth::user(); // Current logged-in user for comparison

        // Get user's posts
        $posts = [];
        if ($profile) {
            $posts = $this->socialManager->getUserPosts($userId, 10, 0);
        }

        // Get user's achievements
        $achievements = [];
        if ($profile) {
            $achievements = $this->socialManager->getUserAchievements($userId);
        }

        View::render('social/profile', [
            'title' => ($profile ? $profile['name'] : 'Kullanıcı') . ' Profili',
            'profile' => $profile,
            'is_own_profile' => Auth::check() && $user && $user->id == $userId,
            'user' => $profile ?: ['id' => $userId, 'name' => 'Kullanıcı', 'created_at' => date('Y-m-d H:i:s')],
            'posts' => $posts,
            'achievements' => $achievements,
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Edit profile
     */
    public function editProfile()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        $userId = Auth::user()->id;
        $profile = $this->socialManager->getUserProfile($userId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verifyToken();

            $data = [
                'bio' => $_POST['bio'] ?? '',
                'location' => $_POST['location'] ?? '',
                'website' => $_POST['website'] ?? '',
                'social_links' => json_encode([
                    'facebook' => $_POST['facebook'] ?? '',
                    'twitter' => $_POST['twitter'] ?? '',
                    'instagram' => $_POST['instagram'] ?? '',
                ]),
            ];

            // Handle profile picture upload
            if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../storage/uploads/profiles/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $fileName = uniqid('profile_') . '_' . basename($_FILES['profile_picture']['name']);
                $filePath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $filePath)) {
                    $data['profile_picture'] = $fileName;
                }
            }

            $this->socialManager->updateProfile($userId, $data);
            $this->redirect('/social/profile');
        }

        View::render('social/edit-profile', [
            'title' => 'Profili Düzenle',
            'profile' => $profile,
            'user' => Auth::user(),
            'csrf_token' => CSRF::getToken(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Forum
     */
    public function forum()
    {
        // Mock forum posts for now
        $posts = [
            [
                'id' => 1,
                'title' => 'Best dog food for puppies?',
                'content' => 'Looking for recommendations for my 3-month old Golden Retriever...',
                'category' => 'nutrition',
                'author_name' => 'DogLover123',
                'created_at' => '2025-10-01 14:30:00',
                'reply_count' => 5
            ],
            [
                'id' => 2,
                'title' => 'Cat grooming tips needed',
                'content' => 'My cat hates being brushed. Any advice?',
                'category' => 'grooming',
                'author_name' => 'CatMom',
                'created_at' => '2025-10-02 09:15:00',
                'reply_count' => 3
            ]
        ];
        
        View::render('social/forum/index', [
            'title' => 'Forum',
            'posts' => $posts,
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Forum post
     */
    public function forumPost($id)
    {
        // Mock data for testing until getForumPost method is fixed
        $post = [
            'id' => $id,
            'title' => 'Best dog food for puppies?',
            'content' => 'Looking for recommendations for my 3-month old Golden Retriever. What brands do you recommend?',
            'author_name' => 'Test User',
            'author_avatar' => null,
            'created_at' => '2025-10-03 13:00:00',
            'like_count' => 5,
            'reply_count' => 2
        ];
        
        $replies = [
            [
                'id' => 1,
                'content' => 'I recommend Royal Canin Puppy food. It worked great for my Golden Retriever!',
                'author_name' => 'Test User',
                'author_avatar' => null,
                'created_at' => '2025-10-03 12:30:00'
            ],
            [
                'id' => 2,
                'content' => 'Hills Science Diet is also a good option for puppies.',
                'author_name' => 'Test User',
                'author_avatar' => null,
                'created_at' => '2025-10-03 12:40:00'
            ]
        ];

        View::render('social/forum/show', [
            'title' => $post['title'],
            'post' => $post,
            'replies' => $replies,
            'user' => Auth::user(),
            'csrf_token' => CSRF::getToken(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Create forum post
     */
    public function createForumPost()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verifyToken();

            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $category = $_POST['category'] ?? '';

            if (empty($title) || empty($content)) {
                $this->redirect('/social/forum/create');
            }

            $postId = $this->socialManager->addForumPost(Auth::user()->id, $title, $content, $category);
            $this->redirect('/social/forum/post/' . $postId);
        }

        View::render('social/forum/create', [
            'title' => 'Forum Gönderisi Oluştur',
            'user' => Auth::user(),
            'csrf_token' => CSRF::getToken(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Reply to forum post
     */
    public function replyForumPost($id)
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verifyToken();

            $content = $_POST['content'] ?? '';

            if (!empty($content)) {
                $this->socialManager->addForumReply($id, Auth::user()->id, $content);
            }

            $this->redirect('/social/forum/post/' . $id);
        }
    }

    /**
     * Events
     */
    public function events()
    {
        // Mock events data for now
        $events = [
            [
                'id' => 1,
                'title' => 'Pet Grooming Workshop',
                'description' => 'Learn professional pet grooming techniques',
                'location' => 'Istanbul, Turkey',
                'event_date' => '2025-10-15',
                'start_time' => '10:00',
                'max_attendees' => 20,
                'attendee_count' => 12
            ],
            [
                'id' => 2,
                'title' => 'Dog Training Seminar',
                'description' => 'Advanced dog training methods',
                'location' => 'Ankara, Turkey',
                'event_date' => '2025-10-20',
                'start_time' => '14:00',
                'max_attendees' => 30,
                'attendee_count' => 25
            ]
        ];
        
        View::render('social/events/index', [
            'title' => 'Etkinlikler',
            'events' => $events,
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Create event
     */
    public function createEvent()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verifyToken();

            $data = [
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'location' => $_POST['location'] ?? '',
                'event_date' => $_POST['event_date'] ?? '',
                'start_time' => $_POST['start_time'] ?? '',
                'end_time' => $_POST['end_time'] ?? '',
                'is_online' => isset($_POST['is_online']) ? 1 : 0,
                'max_attendees' => (int)($_POST['max_attendees'] ?? 0),
            ];

            if (!empty($data['title']) && !empty($data['event_date'])) {
                $eventId = $this->socialManager->addEvent(Auth::user()->id, $data);
                $this->redirect('/social/events');
            }
        }

        View::render('social/events/create', [
            'title' => 'Etkinlik Oluştur',
            'user' => Auth::user(),
            'csrf_token' => CSRF::getToken(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Register for event
     */
    public function registerForEvent($id)
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        $result = $this->socialManager->registerForEvent($id, Auth::user()->id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->json(['success' => $result]);
        } else {
            $this->redirect('/social/events');
        }
    }

    /**
     * Groups
     */
    public function groups()
    {
        // Mock groups data for now
        $groups = [
            [
                'id' => 1,
                'name' => 'Golden Retriever Owners',
                'description' => 'For Golden Retriever enthusiasts',
                'is_public' => true,
                'member_count' => 156,
                'created_by' => 'Admin'
            ],
            [
                'id' => 2,
                'name' => 'Cat Lovers Turkey',
                'description' => 'Turkish cat community',
                'is_public' => true,
                'member_count' => 89,
                'created_by' => 'CatLover'
            ]
        ];
        
        View::render('social/groups/index', [
            'title' => 'Gruplar',
            'groups' => $groups,
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Create group
     */
    public function createGroup()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verifyToken();

            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $isPublic = isset($_POST['is_public']) ? 1 : 0;

            if (!empty($name)) {
                $groupId = $this->socialManager->createGroup(Auth::user()->id, $name, $description, $isPublic);
                $this->redirect('/social/groups');
            }
        }

        View::render('social/groups/create', [
            'title' => 'Grup Oluştur',
            'user' => Auth::user(),
            'csrf_token' => CSRF::getToken(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }

    /**
     * Join group
     */
    public function joinGroup($id)
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        $result = $this->socialManager->joinGroup($id, Auth::user()->id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->json(['success' => $result]);
        } else {
            $this->redirect('/social/groups');
        }
    }

    /**
     * Create social post
     */
    public function createSocialPost()
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verifyToken();

            $content = $_POST['content'] ?? '';
            $image = null;
            $video = null;

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../storage/uploads/posts/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $fileName = uniqid('post_') . '_' . basename($_FILES['image']['name']);
                $filePath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
                    $image = $fileName;
                }
            }

            // Handle video upload
            if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../storage/uploads/posts/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $fileName = uniqid('post_') . '_' . basename($_FILES['video']['name']);
                $filePath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['video']['tmp_name'], $filePath)) {
                    $video = $fileName;
                }
            }

            if (!empty($content)) {
                $postId = $this->socialManager->createSocialPost(Auth::user()->id, $content, $image, $video);
                $this->redirect('/social/feed');
            }
        }

        $this->redirect('/social/feed');
    }

    /**
     * Toggle post like
     */
    public function togglePostLike($id)
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        $result = $this->socialManager->togglePostLike($id, Auth::user()->id);
        
        $this->json(['success' => true, 'liked' => $result]);
    }

    /**
     * Share post
     */
    public function sharePost($id)
    {
        if (!Auth::check()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verifyToken();

            $shareContent = $_POST['share_content'] ?? '';
            $newPostId = $this->socialManager->sharePost($id, Auth::user()->id, $shareContent);
            
            $this->json(['success' => true, 'post_id' => $newPostId]);
        }

        $this->redirect('/social/feed');
    }

    /**
     * Social analytics
     */
    public function analytics()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->notFound();
        }

        View::render('social/analytics', [
            'title' => 'Sosyal Analytics',
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Topluluk paylaşımları'
        ]);
    }
}