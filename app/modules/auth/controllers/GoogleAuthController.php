<?php
/**
 * GoogleAuthController — Production-Ready Google OAuth 2.0 Integration
 */
class GoogleAuthController
{
    /**
     * GET /auth/google — Initiates Google OAuth 2.0 Login
     */
    public function redirect(): void
    {
        $clientId     = trim(config('services.google.client_id', '') ?: (getenv('GOOGLE_CLIENT_ID') ?: env('GOOGLE_CLIENT_ID', '')));
        $clientSecret = trim(config('services.google.client_secret', '') ?: (getenv('GOOGLE_CLIENT_SECRET') ?: env('GOOGLE_CLIENT_SECRET', '')));
        $redirectUri  = url('/auth/google/callback');

        // If credentials are not configured in .env, show configuration guide
        if (empty($clientId) || empty($clientSecret)) {
            $this->showSetupGuide($redirectUri);
            return;
        }

        // Generate cryptographically secure CSRF state token
        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;

        $params = http_build_query([
            'client_id'             => $clientId,
            'redirect_uri'          => $redirectUri,
            'response_type'         => 'code',
            'scope'                 => 'openid email profile',
            'state'                 => $state,
            'access_type'           => 'online',
            'prompt'                => 'select_account',
            'include_granted_scopes'=> 'true',
        ]);

        $authUrl = "https://accounts.google.com/o/oauth2/v2/auth?" . $params;
        header("Location: {$authUrl}");
        exit;
    }

    /**
     * GET /auth/google/callback — Handles Google OAuth 2.0 Response & Token Exchange
     */
    public function callback(): void
    {
        $code  = $_GET['code'] ?? null;
        $state = $_GET['state'] ?? null;
        $error = $_GET['error'] ?? null;

        if ($error) {
            flash('error', 'Google Sign-In was cancelled: ' . htmlspecialchars($error));
            redirect('/login');
        }

        if (!$code) {
            flash('error', 'No authorization code received from Google.');
            redirect('/login');
        }

        // CSRF state verification
        $savedState = $_SESSION['google_oauth_state'] ?? null;
        unset($_SESSION['google_oauth_state']);

        if (!$savedState || !hash_equals($savedState, (string) $state)) {
            flash('error', 'Invalid Google OAuth security state. Please try logging in again.');
            redirect('/login');
        }

        $clientId     = trim(config('services.google.client_id', '') ?: (getenv('GOOGLE_CLIENT_ID') ?: env('GOOGLE_CLIENT_ID', '')));
        $clientSecret = trim(config('services.google.client_secret', '') ?: (getenv('GOOGLE_CLIENT_SECRET') ?: env('GOOGLE_CLIENT_SECRET', '')));
        $redirectUri  = url('/auth/google/callback');

        try {
            // Exchange authorization code for access token with Google
            $tokenUrl = 'https://oauth2.googleapis.com/token';
            $postData = [
                'code'          => $code,
                'client_id'     => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri'  => $redirectUri,
                'grant_type'    => 'authorization_code',
            ];

            $tokenResponse = $this->httpPost($tokenUrl, $postData);
            $tokenData = json_decode($tokenResponse, true);

            if (empty($tokenData['access_token'])) {
                $errDetail = $tokenData['error_description'] ?? $tokenData['error'] ?? 'Token exchange failed';
                error_log("Google OAuth token exchange error: " . $errDetail);
                flash('error', 'Google authorization failed: ' . htmlspecialchars($errDetail));
                redirect('/login');
            }

            $accessToken = $tokenData['access_token'];

            // Fetch authenticated user's profile from Google
            $userInfoUrl = 'https://www.googleapis.com/oauth2/v3/userinfo';
            $userResponse = $this->httpGet($userInfoUrl, ["Authorization: Bearer {$accessToken}"]);
            $googleUser = json_decode($userResponse, true);

            if (empty($googleUser['email'])) {
                flash('error', 'Unable to retrieve your email address from your Google account.');
                redirect('/login');
            }

            $email    = strtolower(trim($googleUser['email']));
            $name     = trim($googleUser['name'] ?? 'Candidate');
            $googleId = trim($googleUser['sub'] ?? '');

            $this->loginOrCreateUser($email, $name, $googleId);

        } catch (Throwable $e) {
            error_log("Google OAuth Critical Error: " . $e->getMessage());
            flash('error', 'Google Sign-In service error. Please try standard login or contact support.');
            redirect('/login');
        }
    }

    /**
     * Authenticate existing user or register new candidate via Google profile.
     */
    private function loginOrCreateUser(string $email, string $name, string $googleId): void
    {
        $db = db();

        // 1. Check if user exists by email
        $user = $db->fetch("SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ? LIMIT 1", [$email]);

        if ($user) {
            // Ensure email verified flag is set
            if (empty($user['is_email_verified'])) {
                $db->update('users', ['is_email_verified' => 1], 'id = ?', [$user['id']]);
                $user['is_email_verified'] = 1;
            }

            Auth::loginUser($user);
            flash('success', "Welcome back, " . $user['name'] . "!");
            redirect($user['role_name'] === 'student' ? '/student/dashboard' : '/' . $user['role_name'] . '/dashboard');
            return;
        }

        // 2. Register new student / candidate
        $studentRole = $db->fetch("SELECT * FROM roles WHERE name = 'student' LIMIT 1");
        $roleId = $studentRole['id'] ?? 1;

        $db->beginTransaction();
        try {
            $randomPass = bin2hex(random_bytes(16));

            $userId = $db->insert('users', [
                'name'              => $name,
                'email'             => $email,
                'password_hash'     => Auth::hashPassword($randomPass),
                'role_id'           => (int) $roleId,
                'status'            => 'active',
                'is_email_verified' => 1,
            ]);

            // Create initial student profile
            $db->insert('student_profiles', [
                'user_id' => $userId,
            ]);

            $db->commit();

            $newUser = $db->fetch("SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?", [$userId]);
            Auth::loginUser($newUser);

            flash('success', "Welcome to Brimwing, {$name}! Complete your career profile to get discovered by top hiring partners.");
            redirect('/student/profile');

        } catch (Throwable $e) {
            $db->rollBack();
            error_log("Google registration database error: " . $e->getMessage());
            flash('error', 'Failed to initialize your account. Please try again.');
            redirect('/login');
        }
    }

    /**
     * HTTP POST Helper (cURL or stream fallback)
     */
    private function httpPost(string $url, array $data): string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query($data),
                CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false, // Ensure local/Windows compatibility
            ]);
            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($response === false) {
                throw new Exception("cURL POST error: " . $err);
            }
            return $response;
        }

        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($data),
                'timeout' => 15,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $res = @file_get_contents($url, false, $context);
        if ($res === false) {
            throw new Exception("file_get_contents POST error");
        }
        return $res;
    }

    /**
     * HTTP GET Helper (cURL or stream fallback)
     */
    private function httpGet(string $url, array $headers = []): string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => $headers,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($response === false) {
                throw new Exception("cURL GET error: " . $err);
            }
            return $response;
        }

        $headerString = implode("\r\n", $headers) . "\r\n";
        $context = stream_context_create([
            'http' => [
                'method'  => 'GET',
                'header'  => $headerString,
                'timeout' => 15,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $res = @file_get_contents($url, false, $context);
        if ($res === false) {
            throw new Exception("file_get_contents GET error");
        }
        return $res;
    }

    /**
     * Setup Guide Screen shown if GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET are empty.
     */
    private function showSetupGuide(string $redirectUri): void
    {
        $pageTitle = 'Google OAuth Configuration Required';
        include BASE_PATH . '/app/shared/layouts/header.php';
        ?>
        <main class="flex-1 bg-gray-50 flex items-center justify-center py-12 px-4">
            <div class="max-w-2xl w-full bg-white rounded-3xl border border-gray-200 p-8 shadow-xl space-y-6">
                <div class="flex items-center gap-4 border-b border-gray-100 pb-5">
                    <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center font-black text-xl">
                        G
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-gray-900">Google OAuth 2.0 Credentials Required</h1>
                        <p class="text-xs text-gray-500">Genuine Google Sign-In requires your Google Cloud OAuth Client ID &amp; Secret</p>
                    </div>
                </div>

                <div class="space-y-4 text-xs text-gray-700 leading-relaxed">
                    <p class="font-bold text-gray-900 text-sm">Follow these 3 quick steps to enable real Google Sign-In:</p>
                    
                    <ol class="list-decimal pl-5 space-y-3">
                        <li>
                            Go to <a href="https://console.cloud.google.com/apis/credentials" target="_blank" class="text-primary-600 font-bold underline">Google Cloud Console &rarr; APIs &amp; Services &rarr; Credentials</a>.
                        </li>
                        <li>
                            Create an <strong>OAuth 2.0 Client ID</strong> (Web application) and add this exact URL under <strong>Authorised redirect URIs</strong>:
                            <div class="mt-1.5 p-3 bg-gray-100 font-mono text-gray-900 rounded-xl border border-gray-200 select-all">
                                <?= e($redirectUri) ?>
                            </div>
                        </li>
                        <li>
                            Open your project's <code class="bg-gray-100 px-2 py-0.5 rounded font-mono text-purple-700">.env</code> file and paste your credentials:
                            <pre class="mt-1.5 p-3 bg-slate-900 text-emerald-400 font-mono rounded-xl text-[11px] overflow-x-auto">
GOOGLE_CLIENT_ID=your-client-id-here.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-client-secret-here
GOOGLE_REDIRECT_URI=<?= e($redirectUri) ?>
</pre>
                        </li>
                    </ol>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <a href="/login" class="text-xs font-bold text-gray-500 hover:text-gray-900">&larr; Back to Login</a>
                    <a href="/auth/google" class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 text-white font-bold text-xs rounded-xl shadow">
                        I Added the Credentials &rarr; Retry
                    </a>
                </div>
            </div>
        </main>
        <?php
        include BASE_PATH . '/app/shared/layouts/footer.php';
        exit;
    }
}
