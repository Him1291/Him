<?php
// fb_api.php
// Lightweight Facebook Graph API bridge with mock fallback

header('Content-Type: application/json');

$graphVersion = 'v19.0';
$graphBaseUrl = "https://graph.facebook.com/{$graphVersion}";

$pageId = getenv('FACEBOOK_PAGE_ID') ?: '';
$accessToken = getenv('FACEBOOK_PAGE_ACCESS_TOKEN') ?: '';

$type = isset($_GET['type']) ? $_GET['type'] : 'summary';

function respond($payload, $httpCode = 200) {
    http_response_code($httpCode);
    echo json_encode($payload);
    exit;
}

function isConfigured() {
    global $pageId, $accessToken;
    return !empty($pageId) && !empty($accessToken);
}

function graphGet($path, $params = []) {
    global $graphBaseUrl, $accessToken;

    $params['access_token'] = $accessToken;
    $url = rtrim($graphBaseUrl, '/') . '/' . ltrim($path, '/') . '?' . http_build_query($params);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
        ],
    ]);

    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno) {
        return [null, [
            'type' => 'curl_error',
            'message' => $error,
            'code' => $errno,
        ], $status ?: 0];
    }

    $json = json_decode($raw, true);
    if ($status >= 400 || isset($json['error'])) {
        return [null, $json['error'] ?? ['message' => 'Unknown error', 'type' => 'GraphError'], $status];
    }

    return [$json, null, $status];
}

function mockSummary() {
    return [
        'mock' => true,
        'fan_count' => 12345,
        'followers_count' => 11890,
    ];
}

function mockInsights() {
    $days = 30;
    $today = new DateTime('today');
    $series = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $date = clone $today;
        $date->modify("-{$i} day");
        $series[] = [
            'date' => $date->format('Y-m-d'),
            'impressions' => rand(800, 2000),
            'engaged_users' => rand(120, 600),
        ];
    }
    return [
        'mock' => true,
        'series' => $series,
    ];
}

function mockPosts() {
    $now = new DateTime();
    $posts = [];
    for ($i = 0; $i < 5; $i++) {
        $date = clone $now;
        $date->modify("-" . ($i * 2 + 1) . " days");
        $posts[] = [
            'id' => '123456789_' . (1000 + $i),
            'message' => 'Sample post content #' . ($i + 1) . ' showcasing your brand and updates.',
            'created_time' => $date->format(DateTime::ATOM),
            'permalink_url' => 'https://facebook.com/your-page/posts/' . (1000 + $i),
            'insights' => [
                'post_impressions' => rand(500, 2500),
                'post_engaged_users' => rand(50, 400),
            ],
        ];
    }
    return [
        'mock' => true,
        'data' => $posts,
    ];
}

try {
    if (!isConfigured() || isset($_GET['mock'])) {
        // Serve mock data for easy local development
        if ($type === 'summary') {
            respond(mockSummary());
        } elseif ($type === 'insights') {
            respond(mockInsights());
        } elseif ($type === 'posts') {
            respond(mockPosts());
        } else {
            respond(['mock' => true, 'error' => 'Unknown type'], 400);
        }
    }

    // Live data
    if ($type === 'summary') {
        // fan_count and followers_count (followers_count may not be available in all apps)
        list($pageInfo, $err, $status) = graphGet("{$GLOBALS['pageId']}", [
            'fields' => 'fan_count,followers_count',
        ]);
        if ($err) {
            respond(['error' => $err, 'status' => $status], $status ?: 500);
        }
        respond([
            'fan_count' => $pageInfo['fan_count'] ?? null,
            'followers_count' => $pageInfo['followers_count'] ?? null,
        ]);
    } elseif ($type === 'insights') {
        // Last 30 days of daily impressions and engaged users
        $since = (new DateTime('30 days ago'))->setTime(0,0)->getTimestamp();
        $until = (new DateTime('tomorrow'))->setTime(0,0)->getTimestamp() - 1;
        $metrics = 'page_impressions,page_engaged_users';
        list($insights, $err, $status) = graphGet("{$GLOBALS['pageId']}/insights", [
            'metric' => $metrics,
            'period' => 'day',
            'since' => $since,
            'until' => $until,
        ]);
        if ($err) {
            respond(['error' => $err, 'status' => $status], $status ?: 500);
        }
        // Normalize to series by date
        $byMetric = [];
        foreach (($insights['data'] ?? []) as $metricEntry) {
            $name = $metricEntry['name'];
            foreach ($metricEntry['values'] as $point) {
                $date = $point['end_time']; // ISO date
                $day = substr($date, 0, 10);
                if (!isset($byMetric[$day])) $byMetric[$day] = ['date' => $day];
                $byMetric[$day][$name] = (int)($point['value'] ?? 0);
            }
        }
        ksort($byMetric);
        $series = [];
        foreach ($byMetric as $day => $values) {
            $series[] = [
                'date' => $day,
                'impressions' => (int)($values['page_impressions'] ?? 0),
                'engaged_users' => (int)($values['page_engaged_users'] ?? 0),
            ];
        }
        respond(['series' => $series]);
    } elseif ($type === 'posts') {
        // Recent posts with inline insights metrics
        list($posts, $err, $status) = graphGet("{$GLOBALS['pageId']}/posts", [
            'limit' => 5,
            'fields' => 'id,message,created_time,permalink_url,insights.metric(post_impressions,post_engaged_users).period(lifetime)'
        ]);
        if ($err) {
            respond(['error' => $err, 'status' => $status], $status ?: 500);
        }
        $normalized = [];
        foreach (($posts['data'] ?? []) as $post) {
            $insights = ['post_impressions' => null, 'post_engaged_users' => null];
            if (isset($post['insights']['data'])) {
                foreach ($post['insights']['data'] as $entry) {
                    $metricName = $entry['name'];
                    $value = $entry['values'][0]['value'] ?? null;
                    $insights[$metricName] = is_array($value) ? null : $value;
                }
            }
            $normalized[] = [
                'id' => $post['id'],
                'message' => $post['message'] ?? '',
                'created_time' => $post['created_time'] ?? null,
                'permalink_url' => $post['permalink_url'] ?? null,
                'insights' => $insights,
            ];
        }
        respond(['data' => $normalized]);
    } else {
        respond(['error' => 'Unknown type'], 400);
    }
} catch (Throwable $e) {
    respond(['error' => [
        'type' => 'ServerError',
        'message' => $e->getMessage(),
        'trace' => getenv('APP_DEBUG') ? $e->getTraceAsString() : null,
    ]], 500);
}
