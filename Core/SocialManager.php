<?php

namespace Core;

/**
 * Social Features Manager for V3 Features
 * Handles social media integration, user forums, profiles, and community features
 */
class SocialManager
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    
    private function __construct()
    {
        $this->db = Database::getInstance();
        $this->cache = Cache::getInstance();
        $this->config = require __DIR__ . '/../config/app.php';
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Create user profile
     */
    public function createUserProfile($userId, $profileData)
    {
        $data = [
            'user_id' => $userId,
            'bio' => $profileData['bio'] ?? '',
            'avatar' => $profileData['avatar'] ?? null,
            'location' => $profileData['location'] ?? '',
            'website' => $profileData['website'] ?? '',
            'social_links' => json_encode($profileData['social_links'] ?? []),
            'preferences' => json_encode($profileData['preferences'] ?? []),
            'privacy_settings' => json_encode($profileData['privacy_settings'] ?? []),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $this->db->insert('user_profiles', $data);
            return true;
        } catch (\Exception $e) {
            error_log("Profile creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user profile
     */
    public function updateUserProfile($userId, $profileData)
    {
        $data = [
            'bio' => $profileData['bio'] ?? '',
            'avatar' => $profileData['avatar'] ?? null,
            'location' => $profileData['location'] ?? '',
            'website' => $profileData['website'] ?? '',
            'social_links' => json_encode($profileData['social_links'] ?? []),
            'preferences' => json_encode($profileData['preferences'] ?? []),
            'privacy_settings' => json_encode($profileData['privacy_settings'] ?? []),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $this->db->update('user_profiles', $data, ['user_id' => $userId]);
            return true;
        } catch (\Exception $e) {
            error_log("Profile update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user profile
     */
    public function getUserProfile($userId)
    {
        $cacheKey = "user_profile_{$userId}";
        
        return $this->cache->remember($cacheKey, function() use ($userId) {
            $profile = $this->db->fetch(
                "SELECT * FROM user_profiles WHERE user_id = ?",
                [$userId]
            );
            
            if ($profile) {
                $profile['social_links'] = json_decode($profile['social_links'], true) ?? [];
                $profile['preferences'] = json_decode($profile['preferences'], true) ?? [];
                $profile['privacy_settings'] = json_decode($profile['privacy_settings'], true) ?? [];
            }
            
            return $profile;
        }, 1800); // 30 minutes cache
    }
    
    /**
     * Create forum post
     */
    public function createForumPost($userId, $postData)
    {
        $data = [
            'user_id' => $userId,
            'category_id' => $postData['category_id'] ?? null,
            'title' => $postData['title'],
            'content' => $postData['content'],
            'tags' => json_encode($postData['tags'] ?? []),
            'is_pinned' => 0,
            'is_locked' => 0,
            'view_count' => 0,
            'like_count' => 0,
            'reply_count' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $postId = $this->db->insert('forum_posts', $data);
            return $postId;
        } catch (\Exception $e) {
            error_log("Forum post creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get forum posts
     */
    public function getForumPosts($categoryId = null, $limit = 20, $offset = 0)
    {
        $conditions = ['1=1'];
        $params = [];
        
        if ($categoryId) {
            $conditions[] = 'fp.category_id = ?';
            $params[] = $categoryId;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT fp.*, u.name as author_name, u.avatar as author_avatar,
                    fc.name as category_name
             FROM forum_posts fp
             JOIN users u ON fp.user_id = u.id
             LEFT JOIN forum_categories fc ON fp.category_id = fc.id
             WHERE {$whereClause}
             ORDER BY fp.is_pinned DESC, fp.created_at DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Create forum reply
     */
    public function createForumReply($userId, $postId, $content)
    {
        $data = [
            'post_id' => $postId,
            'user_id' => $userId,
            'content' => $content,
            'like_count' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $replyId = $this->db->insert('forum_replies', $data);
            
            // Update post reply count
            $this->db->query(
                "UPDATE forum_posts SET reply_count = reply_count + 1 WHERE id = ?",
                [$postId]
            );
            
            return $replyId;
        } catch (\Exception $e) {
            error_log("Forum reply creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get forum replies
     */
    public function getForumPost($postId)
    {
        return $this->db->fetch(
            "SELECT fp.*, u.name as author_name, up.avatar as author_avatar
             FROM forum_posts fp
             JOIN users u ON fp.user_id = u.id
             LEFT JOIN user_profiles up ON fp.user_id = up.user_id
             WHERE fp.id = ?",
            [$postId]
        );
    }

    public function getForumReplies($postId, $limit = 50, $offset = 0)
    {
        return $this->db->fetchAll(
            "SELECT fr.*, u.name as author_name, up.avatar as author_avatar
             FROM forum_replies fr
             JOIN users u ON fr.user_id = u.id
             LEFT JOIN user_profiles up ON fr.user_id = up.user_id
             WHERE fr.post_id = ?
             ORDER BY fr.created_at ASC
             LIMIT ? OFFSET ?",
            [$postId, $limit, $offset]
        );
    }
    
    /**
     * Like/Unlike forum post
     */
    public function toggleForumPostLike($userId, $postId)
    {
        // Check if already liked
        $existing = $this->db->fetch(
            "SELECT id FROM forum_likes WHERE user_id = ? AND post_id = ? AND type = 'post'",
            [$userId, $postId]
        );
        
        if ($existing) {
            // Unlike
            $this->db->query(
                "DELETE FROM forum_likes WHERE id = ?",
                [$existing['id']]
            );
            
            $this->db->query(
                "UPDATE forum_posts SET like_count = like_count - 1 WHERE id = ?",
                [$postId]
            );
            
            return ['liked' => false];
        } else {
            // Like
            $likeId = $this->db->insert('forum_likes', [
                'user_id' => $userId,
                'post_id' => $postId,
                'reply_id' => null,
                'type' => 'post',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            $this->db->query(
                "UPDATE forum_posts SET like_count = like_count + 1 WHERE id = ?",
                [$postId]
            );
            
            return ['liked' => true];
        }
    }
    
    /**
     * Create pet event
     */
    public function createPetEvent($userId, $eventData)
    {
        $data = [
            'user_id' => $userId,
            'title' => $eventData['title'],
            'description' => $eventData['description'],
            'event_type' => $eventData['event_type'],
            'location' => $eventData['location'],
            'event_date' => $eventData['event_date'],
            'event_time' => $eventData['event_time'],
            'max_attendees' => $eventData['max_attendees'] ?? null,
            'registration_deadline' => $eventData['registration_deadline'] ?? null,
            'contact_info' => $eventData['contact_info'] ?? '',
            'is_public' => $eventData['is_public'] ?? 1,
            'attendee_count' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $eventId = $this->db->insert('pet_events', $data);
            return $eventId;
        } catch (\Exception $e) {
            error_log("Pet event creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get pet events
     */
    public function getPetEvents($limit = 20, $offset = 0, $filters = [])
    {
        $conditions = ['pe.is_public = 1'];
        $params = [];
        
        if (!empty($filters['event_type'])) {
            $conditions[] = 'pe.event_type = ?';
            $params[] = $filters['event_type'];
        }
        
        if (!empty($filters['location'])) {
            $conditions[] = 'pe.location LIKE ?';
            $params[] = "%{$filters['location']}%";
        }
        
        if (!empty($filters['date_from'])) {
            $conditions[] = 'pe.event_date >= ?';
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $conditions[] = 'pe.event_date <= ?';
            $params[] = $filters['date_to'];
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT pe.*, u.name as organizer_name, u.avatar as organizer_avatar
             FROM pet_events pe
             JOIN users u ON pe.user_id = u.id
             WHERE {$whereClause}
             ORDER BY pe.event_date ASC
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Register for pet event
     */
    public function registerForEvent($userId, $eventId)
    {
        // Check if already registered
        $existing = $this->db->fetch(
            "SELECT id FROM event_registrations WHERE user_id = ? AND event_id = ?",
            [$userId, $eventId]
        );
        
        if ($existing) {
            return ['success' => false, 'message' => 'Already registered'];
        }
        
        // Check if event is full
        $event = $this->db->fetch(
            "SELECT max_attendees, attendee_count FROM pet_events WHERE id = ?",
            [$eventId]
        );
        
        if ($event && $event['max_attendees'] && $event['attendee_count'] >= $event['max_attendees']) {
            return ['success' => false, 'message' => 'Event is full'];
        }
        
        try {
            $this->db->insert('event_registrations', [
                'user_id' => $userId,
                'event_id' => $eventId,
                'registered_at' => date('Y-m-d H:i:s')
            ]);
            
            // Update attendee count
            $this->db->query(
                "UPDATE pet_events SET attendee_count = attendee_count + 1 WHERE id = ?",
                [$eventId]
            );
            
            return ['success' => true, 'message' => 'Successfully registered'];
        } catch (\Exception $e) {
            error_log("Event registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }
    
    /**
     * Create user group
     */
    public function createUserGroup($userId, $groupData)
    {
        $data = [
            'name' => $groupData['name'],
            'description' => $groupData['description'],
            'category' => $groupData['category'],
            'location' => $groupData['location'] ?? '',
            'is_public' => $groupData['is_public'] ?? 1,
            'member_count' => 1,
            'created_by' => $userId,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $groupId = $this->db->insert('user_groups', $data);
            
            // Add creator as admin member
            $this->db->insert('group_members', [
                'group_id' => $groupId,
                'user_id' => $userId,
                'role' => 'admin',
                'joined_at' => date('Y-m-d H:i:s')
            ]);
            
            return $groupId;
        } catch (\Exception $e) {
            error_log("User group creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Join user group
     */
    public function joinUserGroup($userId, $groupId)
    {
        // Check if already a member
        $existing = $this->db->fetch(
            "SELECT id FROM group_members WHERE user_id = ? AND group_id = ?",
            [$userId, $groupId]
        );
        
        if ($existing) {
            return ['success' => false, 'message' => 'Already a member'];
        }
        
        try {
            $this->db->insert('group_members', [
                'group_id' => $groupId,
                'user_id' => $userId,
                'role' => 'member',
                'joined_at' => date('Y-m-d H:i:s')
            ]);
            
            // Update member count
            $this->db->query(
                "UPDATE user_groups SET member_count = member_count + 1 WHERE id = ?",
                [$groupId]
            );
            
            return ['success' => true, 'message' => 'Successfully joined group'];
        } catch (\Exception $e) {
            error_log("Group join error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Join failed'];
        }
    }
    
    /**
     * Get user groups
     */
    public function getUserGroups($limit = 20, $offset = 0, $category = null)
    {
        $conditions = ['ug.is_public = 1'];
        $params = [];
        
        if ($category) {
            $conditions[] = 'ug.category = ?';
            $params[] = $category;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT ug.*, u.name as creator_name
             FROM user_groups ug
             JOIN users u ON ug.created_by = u.id
             WHERE {$whereClause}
             ORDER BY ug.member_count DESC, ug.created_at DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Create social media post
     */
    public function createSocialPost($userId, $postData)
    {
        $data = [
            'user_id' => $userId,
            'content' => $postData['content'],
            'type' => $postData['type'] ?? 'text', // text, image, video
            'media_url' => $postData['media_url'] ?? null,
            'tags' => json_encode($postData['tags'] ?? []),
            'location' => $postData['location'] ?? null,
            'is_public' => $postData['is_public'] ?? 1,
            'like_count' => 0,
            'comment_count' => 0,
            'share_count' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $postId = $this->db->insert('social_posts', $data);
            return $postId;
        } catch (\Exception $e) {
            error_log("Social post creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get social feed
     */
    public function getSocialFeed($userId = null, $limit = 20, $offset = 0)
    {
        $conditions = ['sp.is_public = 1'];
        $params = [];
        
        // If user is logged in, show posts from followed users
        if ($userId) {
            $conditions[] = "(sp.user_id IN (
                SELECT followed_id FROM user_follows WHERE follower_id = ?
            ) OR sp.user_id = ?)";
            $params[] = $userId;
            $params[] = $userId;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT sp.*, u.name as author_name, up.avatar as author_avatar,
                    up.bio as author_bio
             FROM social_posts sp
             JOIN users u ON sp.user_id = u.id
             LEFT JOIN user_profiles up ON sp.user_id = up.user_id
             WHERE {$whereClause}
             ORDER BY sp.created_at DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$limit, $offset])
        );
    }
    
    /**
     * Like/Unlike social post
     */
    public function toggleSocialPostLike($userId, $postId)
    {
        // Check if already liked
        $existing = $this->db->fetch(
            "SELECT id FROM social_likes WHERE user_id = ? AND post_id = ?",
            [$userId, $postId]
        );
        
        if ($existing) {
            // Unlike
            $this->db->query(
                "DELETE FROM social_likes WHERE id = ?",
                [$existing['id']]
            );
            
            $this->db->query(
                "UPDATE social_posts SET like_count = like_count - 1 WHERE id = ?",
                [$postId]
            );
            
            return ['liked' => false];
        } else {
            // Like
            $this->db->insert('social_likes', [
                'user_id' => $userId,
                'post_id' => $postId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            $this->db->query(
                "UPDATE social_posts SET like_count = like_count + 1 WHERE id = ?",
                [$postId]
            );
            
            return ['liked' => true];
        }
    }
    
    /**
     * Share social post
     */
    public function shareSocialPost($userId, $postId, $comment = '')
    {
        try {
            $this->db->insert('social_shares', [
                'user_id' => $userId,
                'post_id' => $postId,
                'comment' => $comment,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // Update share count
            $this->db->query(
                "UPDATE social_posts SET share_count = share_count + 1 WHERE id = ?",
                [$postId]
            );
            
            return true;
        } catch (\Exception $e) {
            error_log("Social post share error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user achievements
     */
    public function getUserAchievements($userId)
    {
        $cacheKey = "user_achievements_{$userId}";
        
        return $this->cache->remember($cacheKey, function() use ($userId) {
            $achievements = [];
            
            // Get user stats
            $stats = $this->getUserStats($userId);
            
            // Check for achievements based on stats
            if ($stats['posts_count'] >= 10) {
                $achievements[] = [
                    'id' => 'first_poster',
                    'name' => 'İlk Poster',
                    'description' => '10 adet gönderi paylaştınız',
                    'icon' => '📝',
                    'unlocked_at' => date('Y-m-d H:i:s')
                ];
            }
            
            if ($stats['likes_received'] >= 100) {
                $achievements[] = [
                    'id' => 'popular_poster',
                    'name' => 'Popüler Poster',
                    'description' => '100 beğeni aldınız',
                    'icon' => '❤️',
                    'unlocked_at' => date('Y-m-d H:i:s')
                ];
            }
            
            if ($stats['groups_joined'] >= 5) {
                $achievements[] = [
                    'id' => 'social_butterfly',
                    'name' => 'Sosyal Kelebek',
                    'description' => '5 gruba katıldınız',
                    'icon' => '🦋',
                    'unlocked_at' => date('Y-m-d H:i:s')
                ];
            }
            
            return $achievements;
        }, 3600); // 1 hour cache
    }
    
    /**
     * Get user stats
     */
    private function getUserStats($userId)
    {
        return [
            'posts_count' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM social_posts WHERE user_id = ?",
                [$userId]
            )['count'],
            
            'likes_received' => $this->db->fetch(
                "SELECT SUM(like_count) as total FROM social_posts WHERE user_id = ?",
                [$userId]
            )['total'] ?? 0,
            
            'groups_joined' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM group_members WHERE user_id = ?",
                [$userId]
            )['count'],
            
            'events_attended' => $this->db->fetch(
                "SELECT COUNT(*) as count FROM event_registrations WHERE user_id = ?",
                [$userId]
            )['count']
        ];
    }
    
    /**
     * Get trending topics
     */
    public function getTrendingTopics($limit = 10)
    {
        $cacheKey = "trending_topics";
        
        return $this->cache->remember($cacheKey, function() use ($limit) {
            // Get trending hashtags from social posts
            $trending = $this->db->fetchAll(
                "SELECT tag, COUNT(*) as count
                 FROM (
                     SELECT json_extract(tags, '$[' || key || ']') as tag
                     FROM social_posts, json_each(tags)
                     WHERE created_at >= date('now', '-7 days')
                 ) t
                 WHERE tag IS NOT NULL AND tag != ''
                 GROUP BY tag
                 ORDER BY count DESC
                 LIMIT ?",
                [$limit]
            );
            
            return $trending;
        }, 1800); // 30 minutes cache
    }
    
    /**
     * Get social analytics
     */
    public function getSocialAnalytics($period = '30d')
    {
        $cacheKey = "social_analytics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            return [
                'total_posts' => $this->db->fetch(
                    "SELECT COUNT(*) as count FROM social_posts WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'total_likes' => $this->db->fetch(
                    "SELECT SUM(like_count) as total FROM social_posts WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['total'] ?? 0,
                
                'total_shares' => $this->db->fetch(
                    "SELECT SUM(share_count) as total FROM social_posts WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['total'] ?? 0,
                
                'active_users' => $this->db->fetch(
                    "SELECT COUNT(DISTINCT user_id) as count FROM social_posts WHERE created_at >= ?",
                    [$dateFilter['start']]
                )['count'],
                
                'top_posts' => $this->db->fetchAll(
                    "SELECT sp.*, u.name as author_name
                     FROM social_posts sp
                     JOIN users u ON sp.user_id = u.id
                     WHERE sp.created_at >= ?
                     ORDER BY (sp.like_count + sp.share_count) DESC
                     LIMIT 10",
                    [$dateFilter['start']]
                )
            ];
        }, 3600); // 1 hour cache
    }
    
    /**
     * Get date filter
     */
    private function getDateFilter($period)
    {
        $end = date('Y-m-d H:i:s');
        
        switch ($period) {
            case '7d':
                $start = date('Y-m-d H:i:s', strtotime('-7 days'));
                break;
            case '30d':
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
                break;
            default:
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
        }
        
        return ['start' => $start, 'end' => $end];
    }

    /**
     * Get user's social posts
     */
    public function getUserPosts($userId, $limit = 10, $offset = 0)
    {
        $posts = $this->db->fetchAll(
            "SELECT sp.*, u.name as author_name, u.avatar as author_avatar
             FROM social_posts sp
             JOIN users u ON sp.user_id = u.id
             WHERE sp.user_id = ?
             ORDER BY sp.created_at DESC
             LIMIT ? OFFSET ?",
            [$userId, $limit, $offset]
        );
        return array_map(fn($row) => new SocialPost($row), $posts);
    }

}
