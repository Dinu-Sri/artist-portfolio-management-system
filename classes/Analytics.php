<?php
/**
 * Analytics Tracking System
 * Tracks user visits, engagement, and provides insights
 */

class Analytics {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Track a page visit
     */
    public function trackVisit($artist_id = null, $visit_type = 'page_view') {
        try {
            $visitor_data = $this->getVisitorData();
            $session_id = $this->getOrCreateSession($visitor_data);

            // Insert visit record
            $sql = "INSERT INTO analytics_visits (
                artist_id, visit_type, visitor_ip, visitor_hash, user_agent,
                referer, country, city, age_range, gender, consent_given, device_type, browser
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $this->db->query($sql, [
                $artist_id,
                $visit_type,
                $visitor_data['ip'],
                $visitor_data['hash'],
                $visitor_data['user_agent'],
                $visitor_data['referrer'],
                $visitor_data['country'],
                $visitor_data['city'],
                $visitor_data['age_range'] ?? null,
                $visitor_data['gender'] ?? null,
                $visitor_data['consent_given'] ?? false,
                $visitor_data['device_type'],
                $visitor_data['browser']
            ]);
            
            // Update session
            $this->updateSession($session_id, $artist_id);
            
            // Update artist stats if artist page
            if ($artist_id) {
                $this->updateArtistStats($artist_id);
            }
            
            // Track traffic source
            $this->trackTrafficSource($visitor_data['referrer']);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Analytics tracking error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get visitor data from request
     */
    private function getVisitorData() {
        $ip = $this->getClientIP();
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $referrer = $_SERVER['HTTP_REFERER'] ?? '';
        
        return [
            'ip' => $ip,
            'hash' => hash('sha256', $ip . $user_agent . date('Y-m-d')), // Daily unique hash
            'user_agent' => $user_agent,
            'referrer' => $referrer,
            'country' => $this->getCountryFromIP($ip),
            'city' => $this->getCityFromIP($ip),
            'device_type' => $this->getDeviceType($user_agent),
            'browser' => $this->getBrowser($user_agent)
        ];
    }
    
    /**
     * Get or create user session
     */
    private function getOrCreateSession($visitor_data) {
        if (!session_id()) {
            session_start();
        }
        
        $session_id = session_id();
        
        // Check if session exists
        $stmt = $this->db->query("SELECT id FROM analytics_sessions WHERE session_id = ?", [$session_id]);
        
        if (!$stmt->fetch()) {
            // Create new session
            $sql = "INSERT INTO analytics_sessions (
                session_id, visitor_hash, device_type, browser, country
            ) VALUES (?, ?, ?, ?, ?)";
            
            $this->db->query($sql, [
                $session_id,
                $visitor_data['hash'],
                $visitor_data['device_type'],
                $visitor_data['browser'],
                $visitor_data['country']
            ]);
        }
        
        return $session_id;
    }
    
    /**
     * Update session data
     */
    private function updateSession($session_id, $artist_id = null) {
        $sql = "UPDATE analytics_sessions SET 
                pages_viewed = pages_viewed + 1,
                end_time = NOW()";
        
        $params = [$session_id];
        
        if ($artist_id) {
            $sql .= ", artists_viewed = artists_viewed + 1";
        }
        
        $sql .= " WHERE session_id = ?";
        
        $this->db->query($sql, $params);
    }
    
    /**
     * Update artist statistics
     */
    private function updateArtistStats($artist_id) {
        $sql = "INSERT INTO analytics_artist_stats (artist_id, total_views, unique_visitors) 
                VALUES (?, 1, 1)
                ON DUPLICATE KEY UPDATE 
                total_views = total_views + 1,
                unique_visitors = (
                    SELECT COUNT(DISTINCT visitor_hash) 
                    FROM analytics_visits 
                    WHERE artist_id = ?
                )";
        
        $this->db->query($sql, [$artist_id, $artist_id]);
    }
    
    /**
     * Track traffic source
     */
    private function trackTrafficSource($referrer) {
        if (empty($referrer)) {
            $source_type = 'direct';
            $source_domain = null;
        } else {
            $parsed = parse_url($referrer);
            $source_domain = $parsed['host'] ?? null;
            $source_type = $this->categorizeTrafficSource($source_domain);
        }
        
        $sql = "INSERT INTO analytics_traffic_sources (source_type, source_domain, source_url, visit_count, unique_visitors) 
                VALUES (?, ?, ?, 1, 1)
                ON DUPLICATE KEY UPDATE 
                visit_count = visit_count + 1,
                unique_visitors = unique_visitors + 1";
        
        $this->db->query($sql, [$source_type, $source_domain, $referrer]);
    }
    
    /**
     * Get client IP address
     */
    private function getClientIP() {
        $ip_keys = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];
        
        foreach ($ip_keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = trim(explode(',', $_SERVER[$key])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
    
    /**
     * Get country from IP using free IP geolocation service
     */
    private function getCountryFromIP($ip) {
        // Check for local/private IPs
        if ($ip === '127.0.0.1' || $ip === '::1' || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0) {
            return 'Local';
        }

        try {
            // Use free IP geolocation service (ip-api.com)
            $url = "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,region,regionName,city,timezone";
            $context = stream_context_create([
                'http' => [
                    'timeout' => 3, // 3 second timeout
                    'user_agent' => 'Artist Portfolio Analytics/1.0'
                ]
            ]);

            $response = @file_get_contents($url, false, $context);
            if ($response) {
                $data = json_decode($response, true);
                if ($data && $data['status'] === 'success') {
                    // Store additional location data in session for future use
                    if (!session_id()) session_start();
                    $_SESSION['geo_data'] = $data;

                    return $data['country'] ?? 'Unknown';
                }
            }
        } catch (Exception $e) {
            error_log("Geolocation error: " . $e->getMessage());
        }

        return 'Unknown';
    }

    /**
     * Get city from IP using cached geo data or API
     */
    private function getCityFromIP($ip) {
        // Check for local/private IPs
        if ($ip === '127.0.0.1' || $ip === '::1' || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0) {
            return 'Local';
        }

        // Check if we have cached geo data from country lookup
        if (!session_id()) session_start();
        if (isset($_SESSION['geo_data']) && $_SESSION['geo_data']['status'] === 'success') {
            return $_SESSION['geo_data']['city'] ?? 'Unknown';
        }

        return 'Unknown';
    }
    
    /**
     * Detect device type from user agent
     */
    private function getDeviceType($user_agent) {
        if (preg_match('/Mobile|Android|iPhone|iPad/', $user_agent)) {
            if (preg_match('/iPad/', $user_agent)) {
                return 'Tablet';
            }
            return 'Mobile';
        }
        return 'Desktop';
    }
    
    /**
     * Detect browser from user agent
     */
    private function getBrowser($user_agent) {
        if (preg_match('/Chrome/', $user_agent)) return 'Chrome';
        if (preg_match('/Firefox/', $user_agent)) return 'Firefox';
        if (preg_match('/Safari/', $user_agent)) return 'Safari';
        if (preg_match('/Edge/', $user_agent)) return 'Edge';
        if (preg_match('/Opera/', $user_agent)) return 'Opera';
        return 'Other';
    }
    
    /**
     * Categorize traffic source
     */
    private function categorizeTrafficSource($domain) {
        if (!$domain) return 'direct';
        
        $social_domains = ['facebook.com', 'instagram.com', 'twitter.com', 'linkedin.com', 'pinterest.com'];
        $search_domains = ['google.com', 'bing.com', 'yahoo.com', 'duckduckgo.com'];
        
        foreach ($social_domains as $social) {
            if (strpos($domain, $social) !== false) return 'social';
        }
        
        foreach ($search_domains as $search) {
            if (strpos($domain, $search) !== false) return 'search';
        }
        
        return 'referral';
    }

    /**
     * Update visitor demographics with consent
     */
    public function updateDemographics($visitor_hash, $age_range, $gender, $consent = true) {
        try {
            $sql = "UPDATE analytics_visits
                    SET age_range = ?, gender = ?, consent_given = ?
                    WHERE visitor_hash = ? AND visited_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)";

            $this->db->query($sql, [$age_range, $gender, $consent, $visitor_hash]);

            return true;
        } catch (Exception $e) {
            error_log("Demographics update error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get enhanced analytics with demographics
     */
    public function getDemographicsStats($date_from, $date_to) {
        try {
            $stats = [];

            // Age range distribution
            $stmt = $this->db->query("
                SELECT age_range, COUNT(*) as count
                FROM analytics_visits
                WHERE visited_at BETWEEN ? AND ?
                AND age_range IS NOT NULL
                AND consent_given = 1
                GROUP BY age_range
                ORDER BY count DESC
            ", [$date_from . ' 00:00:00', $date_to . ' 23:59:59']);
            $stats['age_ranges'] = $stmt->fetchAll() ?: [];

            // Gender distribution
            $stmt = $this->db->query("
                SELECT gender, COUNT(*) as count
                FROM analytics_visits
                WHERE visited_at BETWEEN ? AND ?
                AND gender IS NOT NULL
                AND consent_given = 1
                GROUP BY gender
                ORDER BY count DESC
            ", [$date_from . ' 00:00:00', $date_to . ' 23:59:59']);
            $stats['genders'] = $stmt->fetchAll() ?: [];

            // Location with demographics
            $stmt = $this->db->query("
                SELECT country, city, age_range, gender, COUNT(*) as count
                FROM analytics_visits
                WHERE visited_at BETWEEN ? AND ?
                AND country IS NOT NULL
                AND consent_given = 1
                GROUP BY country, city, age_range, gender
                ORDER BY count DESC
                LIMIT 20
            ", [$date_from . ' 00:00:00', $date_to . ' 23:59:59']);
            $stats['location_demographics'] = $stmt->fetchAll() ?: [];

            return $stats;
        } catch (Exception $e) {
            error_log("Demographics stats error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Track user journey step
     */
    public function trackJourneyStep($page_url, $page_title = null, $artist_id = null) {
        try {
            if (!session_id()) session_start();
            $session_id = session_id();

            $visitor_data = $this->getVisitorData();

            // Update previous step's exit time
            $sql = "UPDATE analytics_user_journeys
                    SET exit_time = NOW(),
                        time_spent = TIMESTAMPDIFF(SECOND, entry_time, NOW())
                    WHERE session_id = ? AND exit_time IS NULL";
            $this->db->query($sql, [$session_id]);

            // Insert new journey step
            $sql = "INSERT INTO analytics_user_journeys
                    (session_id, visitor_hash, page_url, page_title, artist_id, referrer)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $this->db->query($sql, [
                $session_id,
                $visitor_data['hash'],
                $page_url,
                $page_title,
                $artist_id,
                $_SERVER['HTTP_REFERER'] ?? null
            ]);

            return true;
        } catch (Exception $e) {
            error_log("Journey tracking error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Track gallery interaction
     */
    public function trackGalleryInteraction($artist_id, $interaction_type, $gallery_image_id = null, $x = null, $y = null, $data = null) {
        try {
            if (!session_id()) session_start();
            $session_id = session_id();

            $visitor_data = $this->getVisitorData();

            $sql = "INSERT INTO analytics_gallery_interactions
                    (session_id, visitor_hash, artist_id, gallery_image_id, interaction_type,
                     interaction_data, x_coordinate, y_coordinate)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $this->db->query($sql, [
                $session_id,
                $visitor_data['hash'],
                $artist_id,
                $gallery_image_id,
                $interaction_type,
                $data ? json_encode($data) : null,
                $x,
                $y
            ]);

            return true;
        } catch (Exception $e) {
            error_log("Gallery interaction tracking error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Track social media click
     */
    public function trackSocialClick($artist_id, $platform, $url, $position = null) {
        try {
            if (!session_id()) session_start();
            $session_id = session_id();

            $visitor_data = $this->getVisitorData();

            $sql = "INSERT INTO analytics_social_clicks
                    (session_id, visitor_hash, artist_id, social_platform, click_url, click_position)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $this->db->query($sql, [
                $session_id,
                $visitor_data['hash'],
                $artist_id,
                $platform,
                $url,
                $position
            ]);

            return true;
        } catch (Exception $e) {
            error_log("Social click tracking error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Track conversion funnel step
     */
    public function trackConversionStep($step, $artist_id = null, $data = null) {
        try {
            if (!session_id()) session_start();
            $session_id = session_id();

            $visitor_data = $this->getVisitorData();

            $sql = "INSERT INTO analytics_conversion_funnels
                    (session_id, visitor_hash, artist_id, funnel_step, step_data)
                    VALUES (?, ?, ?, ?, ?)";

            $this->db->query($sql, [
                $session_id,
                $visitor_data['hash'],
                $artist_id,
                $step,
                $data ? json_encode($data) : null
            ]);

            return true;
        } catch (Exception $e) {
            error_log("Conversion tracking error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Track heatmap interaction
     */
    public function trackHeatmapData($page_url, $element_selector, $interaction_type, $x, $y, $viewport_width, $viewport_height, $artist_id = null) {
        try {
            if (!session_id()) session_start();
            $session_id = session_id();

            $visitor_data = $this->getVisitorData();

            $sql = "INSERT INTO analytics_heatmap_data
                    (session_id, visitor_hash, page_url, artist_id, element_selector,
                     interaction_type, x_coordinate, y_coordinate, viewport_width, viewport_height)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $this->db->query($sql, [
                $session_id,
                $visitor_data['hash'],
                $page_url,
                $artist_id,
                $element_selector,
                $interaction_type,
                $x,
                $y,
                $viewport_width,
                $viewport_height
            ]);

            return true;
        } catch (Exception $e) {
            error_log("Heatmap tracking error: " . $e->getMessage());
            return false;
        }
    }
}
