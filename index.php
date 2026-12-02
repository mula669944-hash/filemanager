<?php
//Default Configuration
$CONFIG = '{"lang":"en","error_reporting":false,"show_hidden":false,"hide_Cols":false,"theme":"light"}';

/**
 * Liquid Glass File Manager (Single-File PHP)
 * Full-featured premium glassmorphic file manager
 */

// Version & Title
define('VERSION', '2.6-LG');
define('APP_TITLE', 'Glass File Manager');

// --- CONFIGURATION ---

// Auth with login/password
$use_auth = true;

// Login username => password_hash
// Default: admin => admin@123, user => 12345
$auth_users = array(
    'admin' => '$2y$10$/K.hjNr84lLNDt8fTXjoI.DBp6PpeyoJ.mGwrrLuCZfAwfSAGqhOW',
    'user'  => '$2y$10$Fg6Dz8oH9fPoZ2jJan5tZuv6Z4Kp7avtQ9bDfrdRntXtPeiMAZyGO'
);

// Readonly users
$readonly_users = array(
    'user'
);

// Global readonly
$global_readonly = false;

// User specific directories: array('Username' => '/path/to/dir')
$directories_users = array();

// Highlight.js on view page
$use_highlightjs = true;
$highlightjs_style = 'atom-one-dark';

// Enable Ace.js editor
$edit_files = true;

// Default timezone
$default_timezone = 'Etc/UTC';

// Root path & URL
$root_path = $_SERVER['DOCUMENT_ROOT'];
$root_url = '';
$http_host = $_SERVER['HTTP_HOST'];

// Encoding & Date format
$iconv_input_encoding = 'UTF-8';
$datetime_format = 'm/d/Y g:i A';

// Path display mode: 'full', 'relative', 'host'
$path_display_mode = 'full';

// Allowed extensions (comma-separated, empty = all)
$allowed_file_extensions = '';
$allowed_upload_extensions = '';

// Favicon path
$favicon_path = '';

// Excluded items
$exclude_items = array();

// Online office viewer: 'google', 'microsoft', or false
$online_viewer = 'google';

// Sticky navbar
$sticky_navbar = true;

// Upload size & chunk size
$max_upload_size_bytes = 5000000000; // ~5GB
$upload_chunk_size_bytes = 2000000;  // ~2MB

// IP Ruleset: 'OFF', 'AND', 'OR'
$ip_ruleset = 'OFF';
$ip_silent = true;
$ip_whitelist = array('127.0.0.1', '::1');
$ip_blacklist = array('0.0.0.0', '::');

// Ace Editor extension map
$ext_language = array(
    'js' => 'javascript', 'ts' => 'typescript', 'py' => 'python',
    'c' => 'c_cpp', 'h' => 'c_cpp', 'cpp' => 'c_cpp', 'hpp' => 'c_cpp',
    'rs' => 'rust', 'yml' => 'yaml', 'bat' => 'batchfile', 'go' => 'golang',
    'md' => 'markdown', 'hbs' => 'handlebars', 'cs' => 'csharp',
    'ps1' => 'powershell', 'htm' => 'html', 'htaccess' => 'apache_conf',
);

// External config override
$config_file = __DIR__ . '/config.php';
if (is_readable($config_file)) {
    @include($config_file);
}

define('ACE_FONTSIZE', isset($ace_fontsize) ? $ace_fontsize : 13);
define('ACE_THEME', isset($ace_theme) ? $ace_theme : 'tomorrow_night');

// External CDN resources
$external = array(
    'css-bootstrap' => '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">',
    'css-dropzone' => '<link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" rel="stylesheet">',
    'css-font-awesome' => '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" crossorigin="anonymous">',
    'css-highlightjs' => '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/' . $highlightjs_style . '.min.css">',
    'js-ace' => '<script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.2/ace.js"></script>',
    'js-bootstrap' => '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>',
    'js-dropzone' => '<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>',
    'js-jquery' => '<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>',
    'js-jquery-datatables' => '<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js" crossorigin="anonymous" defer></script>',
    'js-highlightjs' => '<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>',
    'pre-jsdelivr' => '<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin/><link rel="dns-prefetch" href="https://cdn.jsdelivr.net"/>',
    'pre-cloudflare' => '<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/><link rel="dns-prefetch" href="https://cdnjs.cloudflare.com"/>'
);

// --- CORE INIT ---
define('MAX_UPLOAD_SIZE', $max_upload_size_bytes);
define('UPLOAD_CHUNK_SIZE', $upload_chunk_size_bytes);

if (!defined('FM_SESSION_ID')) {
    define('FM_SESSION_ID', 'filemanager');
}

$cfg = new FM_Config();
$lang = isset($cfg->data['lang']) ? $cfg->data['lang'] : 'en';
$show_hidden_files = isset($cfg->data['show_hidden']) ? $cfg->data['show_hidden'] : true;
$report_errors = isset($cfg->data['error_reporting']) ? $cfg->data['error_reporting'] : true;
$hide_Cols = isset($cfg->data['hide_Cols']) ? $cfg->data['hide_Cols'] : true;
$theme = isset($cfg->data['theme']) ? $cfg->data['theme'] : 'light';
define('FM_THEME', $theme);

$lang_list = array('en' => 'English');

if ($report_errors == true) {
    @ini_set('error_reporting', E_ALL);
    @ini_set('display_errors', 1);
} else {
    @ini_set('error_reporting', E_ALL);
    @ini_set('display_errors', 0);
}

if (defined('FM_EMBED')) {
    $use_auth = false;
    $sticky_navbar = false;
} else {
    @set_time_limit(600);
    date_default_timezone_set($default_timezone);
    ini_set('default_charset', 'UTF-8');
    if (version_compare(PHP_VERSION, '5.6.0', '<') && function_exists('mb_internal_encoding')) {
        mb_internal_encoding('UTF-8');
    }
    if (function_exists('mb_regex_encoding')) {
        mb_regex_encoding('UTF-8');
    }

    session_cache_limiter('nocache');
    session_name(FM_SESSION_ID);
    function session_error_handling_function($code, $msg, $file, $line)
    {
        if ($code == 2) {
            session_abort();
            session_id(session_create_id());
            @session_start();
        }
    }
    set_error_handler('session_error_handling_function');
    session_start();
    restore_error_handler();
}

// CSRF Token
if (empty($_SESSION['token'])) {
    if (function_exists('random_bytes')) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    } else {
        $_SESSION['token'] = bin2hex(openssl_random_pseudo_bytes(32));
    }
}

if (empty($auth_users)) {
    $use_auth = false;
}

$is_https = isset($_SERVER['HTTPS']) && (strtolower($_SERVER['HTTPS']) == 'on' || $_SERVER['HTTPS'] == 1)
    || isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https';

if (isset($_SESSION[FM_SESSION_ID]['logged']) && !empty($directories_users[$_SESSION[FM_SESSION_ID]['logged']])) {
    $wd = fm_clean_path(dirname($_SERVER['PHP_SELF']));
    $root_url = $root_url . $wd . DIRECTORY_SEPARATOR . $directories_users[$_SESSION[FM_SESSION_ID]['logged']];
}
$root_url = fm_clean_path($root_url);

defined('FM_ROOT_URL') || define('FM_ROOT_URL', ($is_https ? 'https' : 'http') . '://' . $http_host . (!empty($root_url) ? '/' . $root_url : ''));
defined('FM_SELF_URL') || define('FM_SELF_URL', ($is_https ? 'https' : 'http') . '://' . $http_host . $_SERVER['PHP_SELF']);

// Logout
if (isset($_GET['logout'])) {
    unset($_SESSION[FM_SESSION_ID]['logged']);
    unset($_SESSION['token']);
    fm_redirect(FM_SELF_URL);
}

// IP Check
if ($ip_ruleset != 'OFF') {
    function getClientIP()
    {
        if (array_key_exists('HTTP_CF_CONNECTING_IP', $_SERVER)) return $_SERVER["HTTP_CF_CONNECTING_IP"];
        if (array_key_exists('HTTP_X_FORWARDED_FOR', $_SERVER)) return $_SERVER["HTTP_X_FORWARDED_FOR"];
        if (array_key_exists('REMOTE_ADDR', $_SERVER)) return $_SERVER['REMOTE_ADDR'];
        if (array_key_exists('HTTP_CLIENT_IP', $_SERVER)) return $_SERVER['HTTP_CLIENT_IP'];
        return '';
    }
    $clientIp = getClientIP();
    $proceed = false;
    $whitelisted = in_array($clientIp, $ip_whitelist);
    $blacklisted = in_array($clientIp, $ip_blacklist);

    if ($ip_ruleset == 'AND' && $whitelisted == true && $blacklisted == false) $proceed = true;
    elseif ($ip_ruleset == 'OR' && ($whitelisted == true || $blacklisted == false)) $proceed = true;

    if ($proceed == false) {
        trigger_error('User connection denied from: ' . $clientIp, E_USER_WARNING);
        if ($ip_silent == false) {
            fm_set_msg(lng('Access denied. IP restriction applicable'), 'error');
            fm_show_header_login();
            fm_show_message();
        }
        exit();
    }
}

// Auth Gate
if ($use_auth) {
    if (isset($_SESSION[FM_SESSION_ID]['logged'], $auth_users[$_SESSION[FM_SESSION_ID]['logged']])) {
        // Logged in
    } elseif (isset($_POST['fm_usr'], $_POST['fm_pwd'], $_POST['token'])) {
        sleep(1);
        if (function_exists('password_verify')) {
            if (isset($auth_users[$_POST['fm_usr']]) && isset($_POST['fm_pwd']) && password_verify($_POST['fm_pwd'], $auth_users[$_POST['fm_usr']]) && verifyToken($_POST['token'])) {
                $_SESSION[FM_SESSION_ID]['logged'] = $_POST['fm_usr'];
                fm_set_msg(lng('You are logged in'));
                fm_redirect(FM_SELF_URL);
            } else {
                unset($_SESSION[FM_SESSION_ID]['logged']);
                fm_set_msg(lng('Login failed. Invalid username or password'), 'error');
                fm_redirect(FM_SELF_URL);
            }
        } else {
            fm_set_msg(lng('password_hash not supported, Upgrade PHP version'), 'error');
        }
    } else {
        unset($_SESSION[FM_SESSION_ID]['logged']);
        fm_show_header_login();
?>
        <div class="login-viewport">
            <div class="glass-card login-glass-card">
                <div class="login-brand">
                    <div class="brand-orb">
                        <i class="fa fa-folder-open-o" aria-hidden="true"></i>
                    </div>
                    <h1 class="login-title"><?php echo fm_enc(APP_TITLE); ?></h1>
                    <p class="login-subtitle">Secure Workspace Access</p>
                </div>

                <?php fm_show_message(); ?>

                <form class="form-signin" action="" method="post" autocomplete="off">
                    <div class="mb-3">
                        <label for="fm_usr" class="form-label glass-label"><?php echo lng('Username'); ?></label>
                        <div class="glass-input-group">
                            <span class="input-icon"><i class="fa fa-user-o"></i></span>
                            <input type="text" class="form-control glass-input" id="fm_usr" name="fm_usr" placeholder="Enter username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="fm_pwd" class="form-label glass-label"><?php echo lng('Password'); ?></label>
                        <div class="glass-input-group">
                            <span class="input-icon"><i class="fa fa-lock"></i></span>
                            <input type="password" class="form-control glass-input" id="fm_pwd" name="fm_pwd" placeholder="••••••••" required>
                        </div>
                    </div>

                    <input type="hidden" name="token" value="<?php echo htmlentities($_SESSION['token']); ?>" />
                    <button type="submit" class="btn glass-btn-primary w-100 py-2">
                        <span><?php echo lng('Login'); ?></span>
                        <i class="fa fa-arrow-right ms-2"></i>
                    </button>
                </form>

                <div class="login-footer">
                    <span>Liquid Glass Edition &bull; v<?php echo VERSION; ?></span>
                </div>
            </div>
        </div>
<?php
        fm_show_footer_login();
        exit;
    }
}

// Update root path for logged user
if ($use_auth && isset($_SESSION[FM_SESSION_ID]['logged'])) {
    $root_path = isset($directories_users[$_SESSION[FM_SESSION_ID]['logged']]) ? $directories_users[$_SESSION[FM_SESSION_ID]['logged']] : $root_path;
}

$root_path = rtrim($root_path, '\\/');
$root_path = str_replace('\\', '/', $root_path);
if (!@is_dir($root_path)) {
    echo "<h1>" . lng('Root path') . " \"{$root_path}\" " . lng('not found!') . " </h1>";
    exit;
}

defined('FM_SHOW_HIDDEN') || define('FM_SHOW_HIDDEN', $show_hidden_files);
defined('FM_ROOT_PATH') || define('FM_ROOT_PATH', $root_path);
defined('FM_LANG') || define('FM_LANG', $lang);
defined('FM_FILE_EXTENSION') || define('FM_FILE_EXTENSION', $allowed_file_extensions);
defined('FM_UPLOAD_EXTENSION') || define('FM_UPLOAD_EXTENSION', $allowed_upload_extensions);
defined('FM_EXCLUDE_ITEMS') || define('FM_EXCLUDE_ITEMS', (version_compare(PHP_VERSION, '7.0.0', '<') ? serialize($exclude_items) : $exclude_items));
defined('FM_DOC_VIEWER') || define('FM_DOC_VIEWER', $online_viewer);
define('FM_READONLY', $global_readonly || ($use_auth && !empty($readonly_users) && isset($_SESSION[FM_SESSION_ID]['logged']) && in_array($_SESSION[FM_SESSION_ID]['logged'], $readonly_users)));
define('FM_IS_WIN', DIRECTORY_SEPARATOR == '\\');

if (!isset($_GET['p']) && empty($_FILES)) {
    fm_redirect(FM_SELF_URL . '?p=');
}

$p = isset($_GET['p']) ? $_GET['p'] : (isset($_POST['p']) ? $_POST['p'] : '');
$p = fm_clean_path($p);

$input = file_get_contents('php://input');
$_POST = (strpos($input, 'ajax') != FALSE && strpos($input, 'save') != FALSE) ? json_decode($input, true) : $_POST;

define('FM_PATH', $p);
define('FM_USE_AUTH', $use_auth);
define('FM_EDIT_FILE', $edit_files);
defined('FM_ICONV_INPUT_ENC') || define('FM_ICONV_INPUT_ENC', $iconv_input_encoding);
defined('FM_USE_HIGHLIGHTJS') || define('FM_USE_HIGHLIGHTJS', $use_highlightjs);
defined('FM_HIGHLIGHTJS_STYLE') || define('FM_HIGHLIGHTJS_STYLE', $highlightjs_style);
defined('FM_DATETIME_FORMAT') || define('FM_DATETIME_FORMAT', $datetime_format);

unset($p, $use_auth, $iconv_input_encoding, $use_highlightjs, $highlightjs_style);

$editFile = '';

/*************************** AJAX ACTIONS ***************************/
if ((isset($_SESSION[FM_SESSION_ID]['logged'], $auth_users[$_SESSION[FM_SESSION_ID]['logged']]) || !FM_USE_AUTH) && isset($_POST['ajax'], $_POST['token'])) {
    if (!verifyToken($_POST['token'])) {
        header('HTTP/1.0 401 Unauthorized');
        die("Invalid Token.");
    }

    // Search
    if (isset($_POST['type']) && $_POST['type'] == "search") {
        $dir = $_POST['path'] == "." ? '' : $_POST['path'];
        $response = scan(fm_clean_path($dir), $_POST['content']);
        echo json_encode($response);
        exit();
    }

    if (FM_READONLY) {
        exit();
    }

    // Save editor file
    if (isset($_POST['type']) && $_POST['type'] == "save") {
        $path = FM_ROOT_PATH;
        if (FM_PATH != '') $path .= '/' . FM_PATH;
        if (!is_dir($path)) fm_redirect(FM_SELF_URL . '?p=');
        $file = $_GET['edit'];
        $file = fm_clean_path($file);
        $file = str_replace('/', '', $file);
        if ($file == '' || !is_file($path . '/' . $file)) {
            fm_set_msg(lng('File not found'), 'error');
            fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
        }
        header('X-XSS-Protection:0');
        $file_path = $path . '/' . $file;
        $writedata = $_POST['content'];
        $fd = fopen($file_path, "w");
        $write_results = @fwrite($fd, $writedata);
        fclose($fd);
        if ($write_results === false) {
            header("HTTP/1.1 500 Internal Server Error");
            die("Could Not Write File! - Check Permissions / Ownership");
        }
        die(true);
    }

    // Backup files
    if (isset($_POST['type']) && $_POST['type'] == "backup" && !empty($_POST['file'])) {
        $fileName = fm_clean_path($_POST['file']);
        $fullPath = FM_ROOT_PATH . '/';
        if (!empty($_POST['path'])) {
            $relativeDirPath = fm_clean_path($_POST['path']);
            $fullPath .= "{$relativeDirPath}/";
        }
        $date = date("dMy-His");
        $newFileName = "{$fileName}-{$date}.bak";
        $fullyQualifiedFileName = $fullPath . $fileName;
        try {
            if (!file_exists($fullyQualifiedFileName)) throw new Exception("File {$fileName} not found");
            if (copy($fullyQualifiedFileName, $fullPath . $newFileName)) {
                echo "Backup {$newFileName} created";
            } else {
                throw new Exception("Could not copy file {$fileName}");
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }

    // Save Config
    if (isset($_POST['type']) && $_POST['type'] == "settings") {
        global $cfg, $lang, $report_errors, $show_hidden_files, $lang_list, $hide_Cols, $theme;
        $newLng = $_POST['js-language'];
        fm_get_translations([]);
        if (!array_key_exists($newLng, $lang_list)) $newLng = 'en';

        $erp = isset($_POST['js-error-report']) && $_POST['js-error-report'] == "true" ? true : false;
        $shf = isset($_POST['js-show-hidden']) && $_POST['js-show-hidden'] == "true" ? true : false;
        $hco = isset($_POST['js-hide-cols']) && $_POST['js-hide-cols'] == "true" ? true : false;
        $te3 = ($_POST['js-theme-3'] === 'dark') ? 'dark' : 'light';

        $cfg->data['lang'] = $newLng; $lang = $newLng;
        $cfg->data['error_reporting'] = $erp; $report_errors = $erp;
        $cfg->data['show_hidden'] = $shf; $show_hidden_files = $shf;
        $cfg->data['hide_Cols'] = $hco; $hide_Cols = $hco;
        $cfg->data['theme'] = $te3; $theme = $te3;

        $cfg->save();
        echo true;
    }

    // New password hash
    if (isset($_POST['type']) && $_POST['type'] == "pwdhash") {
        $res = isset($_POST['inputPassword2']) && !empty($_POST['inputPassword2']) ? password_hash($_POST['inputPassword2'], PASSWORD_DEFAULT) : '';
        echo $res;
    }

    // Upload using URL
    if (isset($_POST['type']) && $_POST['type'] == "upload" && !empty($_REQUEST["uploadurl"])) {
        $path = FM_ROOT_PATH;
        if (FM_PATH != '') $path .= '/' . FM_PATH;

        function event_callback($message)
        {
            echo json_encode($message);
        }

        function get_file_path()
        {
            global $path, $fileinfo;
            return $path . "/" . basename($fileinfo->name);
        }

        $url = !empty($_REQUEST["uploadurl"]) && preg_match("|^http(s)?://.+$|", stripslashes($_REQUEST["uploadurl"])) ? stripslashes($_REQUEST["uploadurl"]) : null;
        $domain = parse_url($url, PHP_URL_HOST);
        $port = parse_url($url, PHP_URL_PORT);
        $knownPorts = [22, 23, 25, 3306];

        if (preg_match("/^localhost$|^127(?:\.[0-9]+){0,2}\.[0-9]+$|^(?:0*\:)*?:?0*1$/i", $domain) || in_array($port, $knownPorts)) {
            event_callback(array("fail" => array("message" => "URL is not allowed")));
            exit();
        }

        $use_curl = false;
        $temp_file = tempnam(sys_get_temp_dir(), "upload-");
        $fileinfo = new stdClass();
        $fileinfo->name = trim(urldecode(basename($url)), ".\x00..\x20");

        $allowed = (FM_UPLOAD_EXTENSION) ? explode(',', FM_UPLOAD_EXTENSION) : false;
        $ext = strtolower(pathinfo($fileinfo->name, PATHINFO_EXTENSION));
        $isFileAllowed = ($allowed) ? in_array($ext, $allowed) : true;
        $err = false;

        if (!$isFileAllowed) {
            event_callback(array("fail" => array("message" => "File extension is not allowed")));
            exit();
        }

        if (!$url) {
            $success = false;
        } else {
            $ctx = stream_context_create();
            @$success = copy($url, $temp_file, $ctx);
            if (!$success) $err = error_get_last();
        }

        if ($success) {
            $success = rename($temp_file, strtok(get_file_path(), '?'));
        }

        if ($success) {
            event_callback(array("done" => $fileinfo));
        } else {
            @unlink($temp_file);
            if (!$err) $err = array("message" => "Invalid url parameter");
            event_callback(array("fail" => $err));
        }
    }
    exit();
}

/*************************** POST/GET ACTIONS ***************************/

// Delete file / folder
if (isset($_GET['del'], $_POST['token']) && !FM_READONLY) {
    $del = str_replace('/', '', fm_clean_path($_GET['del']));
    if ($del != '' && $del != '..' && $del != '.' && verifyToken($_POST['token'])) {
        $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
        $is_dir = is_dir($path . '/' . $del);
        if (fm_rdelete($path . '/' . $del)) {
            $msg = $is_dir ? lng('Folder') . ' <b>%s</b> ' . lng('Deleted') : lng('File') . ' <b>%s</b> ' . lng('Deleted');
            fm_set_msg(sprintf($msg, fm_enc($del)));
        } else {
            $msg = $is_dir ? lng('Folder') . ' <b>%s</b> ' . lng('not deleted') : lng('File') . ' <b>%s</b> ' . lng('not deleted');
            fm_set_msg(sprintf($msg, fm_enc($del)), 'error');
        }
    } else {
        fm_set_msg(lng('Invalid file or folder name'), 'error');
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Create new file / folder
if (isset($_POST['newfilename'], $_POST['newfile'], $_POST['token']) && !FM_READONLY) {
    $type = urldecode($_POST['newfile']);
    $new = str_replace('/', '', fm_clean_path(strip_tags($_POST['newfilename'])));
    if (fm_isvalid_filename($new) && $new != '' && $new != '..' && $new != '.' && verifyToken($_POST['token'])) {
        $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
        if ($type == "file") {
            if (!file_exists($path . '/' . $new)) {
                if (fm_is_valid_ext($new)) {
                    @fopen($path . '/' . $new, 'w') or die('Cannot open file:  ' . $new);
                    fm_set_msg(sprintf(lng('File') . ' <b>%s</b> ' . lng('Created'), fm_enc($new)));
                } else {
                    fm_set_msg(lng('File extension is not allowed'), 'error');
                }
            } else {
                fm_set_msg(sprintf(lng('File') . ' <b>%s</b> ' . lng('already exists'), fm_enc($new)), 'alert');
            }
        } else {
            $mk = fm_mkdir($path . '/' . $new, false);
            if ($mk === true) {
                fm_set_msg(sprintf(lng('Folder') . ' <b>%s</b> ' . lng('Created'), fm_enc($new)));
            } elseif ($mk === $path . '/' . $new) {
                fm_set_msg(sprintf(lng('Folder') . ' <b>%s</b> ' . lng('already exists'), fm_enc($new)), 'alert');
            } else {
                fm_set_msg(sprintf(lng('Folder') . ' <b>%s</b> ' . lng('not created'), fm_enc($new)), 'error');
            }
        }
    } else {
        fm_set_msg(lng('Invalid characters in file or folder name'), 'error');
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Single Copy / Move / Duplicate
if (isset($_GET['copy'], $_GET['finish']) && !FM_READONLY) {
    $copy = fm_clean_path(urldecode($_GET['copy']));
    if ($copy == '') {
        fm_set_msg(lng('Source path not defined'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
    $from = FM_ROOT_PATH . '/' . $copy;
    $dest = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '') . '/' . basename($from);
    $move = isset($_GET['move']) ? fm_clean_path(urldecode($_GET['move'])) : false;

    if ($from != $dest) {
        $msg_from = trim(FM_PATH . '/' . basename($from), '/');
        if ($move) {
            $rename = fm_rename($from, $dest);
            if ($rename) fm_set_msg(sprintf(lng('Moved from') . ' <b>%s</b> ' . lng('to') . ' <b>%s</b>', fm_enc($copy), fm_enc($msg_from)));
            elseif ($rename === null) fm_set_msg(lng('File or folder with this path already exists'), 'alert');
            else fm_set_msg(sprintf(lng('Error while moving from') . ' <b>%s</b> ' . lng('to') . ' <b>%s</b>', fm_enc($copy), fm_enc($msg_from)), 'error');
        } else {
            if (fm_rcopy($from, $dest)) fm_set_msg(sprintf(lng('Copied from') . ' <b>%s</b> ' . lng('to') . ' <b>%s</b>', fm_enc($copy), fm_enc($msg_from)));
            else fm_set_msg(sprintf(lng('Error while copying from') . ' <b>%s</b> ' . lng('to') . ' <b>%s</b>', fm_enc($copy), fm_enc($msg_from)), 'error');
        }
    } else {
        if (!$move) {
            $fn_parts = pathinfo($from);
            $extension_suffix = (!is_dir($from) && isset($fn_parts['extension'])) ? '.' . $fn_parts['extension'] : '';
            $fn_duplicate = $fn_parts['dirname'] . '/' . $fn_parts['filename'] . '-' . date('YmdHis') . $extension_suffix;
            $loop_count = 0;
            while (file_exists($fn_duplicate) && $loop_count < 1000) {
                $fn_parts = pathinfo($fn_duplicate);
                $fn_duplicate = $fn_parts['dirname'] . '/' . $fn_parts['filename'] . '-copy' . $extension_suffix;
                $loop_count++;
            }
            if (fm_rcopy($from, $fn_duplicate, false)) fm_set_msg(sprintf('Copied from <b>%s</b> to <b>%s</b>', fm_enc($copy), fm_enc($fn_duplicate)));
            else fm_set_msg(sprintf('Error while copying from <b>%s</b> to <b>%s</b>', fm_enc($copy), fm_enc($fn_duplicate)), 'error');
        } else {
            fm_set_msg(lng('Paths must be not equal'), 'alert');
        }
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Mass Copy / Move
if (isset($_POST['file'], $_POST['copy_to'], $_POST['finish'], $_POST['token']) && !FM_READONLY) {
    if (!verifyToken($_POST['token'])) {
        fm_set_msg(lng('Invalid Token.'), 'error');
        die("Invalid Token.");
    }
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
    $copy_to = fm_clean_path($_POST['copy_to']);
    $copy_to_path = FM_ROOT_PATH . ($copy_to != '' ? '/' . $copy_to : '');

    if ($path == $copy_to_path) {
        fm_set_msg(lng('Paths must be not equal'), 'alert');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
    if (!is_dir($copy_to_path) && !fm_mkdir($copy_to_path, true)) {
        fm_set_msg(lng('Unable to create destination folder'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
    $move = isset($_POST['move']);
    $errors = 0;
    $files = $_POST['file'];
    if (is_array($files) && count($files)) {
        foreach ($files as $f) {
            if ($f != '') {
                $f = fm_clean_path($f);
                $from = $path . '/' . $f;
                $dest = $copy_to_path . '/' . $f;
                if ($move) {
                    if (fm_rename($from, $dest) === false) $errors++;
                } else {
                    if (!fm_rcopy($from, $dest)) $errors++;
                }
            }
        }
        if ($errors == 0) fm_set_msg($move ? lng('Selected files and folders moved') : lng('Selected files and folders copied'));
        else fm_set_msg($move ? lng('Error while moving items') : lng('Error while copying items'), 'error');
    } else {
        fm_set_msg(lng('Nothing selected'), 'alert');
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Rename
if (isset($_POST['rename_from'], $_POST['rename_to'], $_POST['token']) && !FM_READONLY) {
    if (!verifyToken($_POST['token'])) {
        fm_set_msg(lng("Invalid Token."), 'error');
        die("Invalid Token.");
    }
    $old = str_replace('/', '', fm_clean_path(urldecode($_POST['rename_from'])));
    $new = str_replace('/', '', fm_clean_path(strip_tags(urldecode($_POST['rename_to']))));
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');

    if (fm_isvalid_filename($new) && $old != '' && $new != '') {
        if (fm_rename($path . '/' . $old, $path . '/' . $new)) {
            fm_set_msg(sprintf(lng('Renamed from') . ' <b>%s</b> ' . lng('to') . ' <b>%s</b>', fm_enc($old), fm_enc($new)));
        } else {
            fm_set_msg(sprintf(lng('Error while renaming from') . ' <b>%s</b> ' . lng('to') . ' <b>%s</b>', fm_enc($old), fm_enc($new)), 'error');
        }
    } else {
        fm_set_msg(lng('Invalid characters in file name'), 'error');
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Download
if (isset($_GET['dl'], $_POST['token'])) {
    if (!verifyToken($_POST['token'])) {
        fm_set_msg(lng("Invalid Token."), 'error');
        exit;
    }
    $dl = str_replace('/', '', fm_clean_path(urldecode($_GET['dl'])));
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');

    if ($dl != '' && is_file($path . '/' . $dl)) {
        if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
        fm_download_file($path . '/' . $dl, $dl, 1024);
        exit;
    } else {
        fm_set_msg(lng('File not found'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
}

// Upload (Dropzone)
if (!empty($_FILES) && !FM_READONLY) {
    if (!isset($_POST['token']) || !verifyToken($_POST['token'])) {
        echo json_encode(array('status' => 'error', 'info' => isset($_POST['token']) ? lng("Invalid Token.") : "Token Missing."));
        exit();
    }

    $chunkIndex = isset($_POST['dzchunkindex']) ? $_POST['dzchunkindex'] : 0;
    $chunkTotal = isset($_POST['dztotalchunkcount']) ? $_POST['dztotalchunkcount'] : 0;
    $fullPathInput = fm_clean_path(isset($_REQUEST['fullpath']) ? $_REQUEST['fullpath'] : $_FILES['file']['name']);

    $f = $_FILES;
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
    $ds = DIRECTORY_SEPARATOR;

    $allowed = (FM_UPLOAD_EXTENSION) ? explode(',', FM_UPLOAD_EXTENSION) : false;
    $response = array('status' => 'error', 'info' => 'Oops! Try again');

    $filename = $f['file']['name'];
    $tmp_name = $f['file']['tmp_name'];
    $ext = pathinfo($filename, PATHINFO_FILENAME) != '' ? strtolower(pathinfo($filename, PATHINFO_EXTENSION)) : '';
    $isFileAllowed = ($allowed) ? in_array($ext, $allowed) : true;

    if (!fm_isvalid_filename($filename) && !fm_isvalid_filename($fullPathInput)) {
        echo json_encode(array('status' => 'error', 'info' => "Invalid File name!"));
        exit();
    }

    $targetPath = $path . $ds;
    if (is_writable($targetPath)) {
        $fullPath = $path . '/' . $fullPathInput;
        $folder = substr($fullPath, 0, strrpos($fullPath, "/"));
        if (!is_dir($folder)) {
            $old = umask(0);
            mkdir($folder, 0777, true);
            umask($old);
        }

        if (empty($f['file']['error']) && !empty($tmp_name) && $tmp_name != 'none' && $isFileAllowed) {
            if ($chunkTotal) {
                $out = @fopen("{$fullPath}.part", $chunkIndex == 0 ? "wb" : "ab");
                if ($out) {
                    $in = @fopen($tmp_name, "rb");
                    if ($in) {
                        if (PHP_VERSION_ID < 80009) {
                            do {
                                for (;;) {
                                    $buff = fread($in, 4096);
                                    if ($buff === false || $buff === '') break;
                                    fwrite($out, $buff);
                                }
                            } while (!feof($in));
                        } else {
                            stream_copy_to_stream($in, $out);
                        }
                        $response = array('status' => 'success', 'info' => "file upload successful");
                    } else {
                        $response = array('status' => 'error', 'info' => "failed to open input stream", 'errorDetails' => error_get_last());
                    }
                    @fclose($in);
                    @fclose($out);
                    @unlink($tmp_name);
                } else {
                    $response = array('status' => 'error', 'info' => "failed to open output stream");
                }

                if ($chunkIndex == $chunkTotal - 1) {
                    if (file_exists($fullPath)) {
                        $ext_1 = $ext ? '.' . $ext : '';
                        $fullPathTarget = $path . '/' . basename($fullPathInput, $ext_1) . '_' . date('ymdHis') . $ext_1;
                    } else {
                        $fullPathTarget = $fullPath;
                    }
                    rename("{$fullPath}.part", $fullPathTarget);
                }
            } else if (move_uploaded_file($tmp_name, $fullPath)) {
                $response = file_exists($fullPath)
                    ? array('status' => 'success', 'info' => "file upload successful")
                    : array('status' => 'error', 'info' => 'Couldn\'t upload the requested file.');
            } else {
                $response = array('status' => 'error', 'info' => "Error while uploading files.");
            }
        }
    } else {
        $response = array('status' => 'error', 'info' => 'The specified folder for upload isn\'t writeable.');
    }
    echo json_encode($response);
    exit();
}

// Mass Delete
if (isset($_POST['group'], $_POST['delete'], $_POST['token']) && !FM_READONLY) {
    if (!verifyToken($_POST['token'])) {
        fm_set_msg(lng("Invalid Token."), 'error');
        die("Invalid Token.");
    }
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
    $errors = 0;
    $files = isset($_POST['file']) ? $_POST['file'] : [];
    if (is_array($files) && count($files)) {
        foreach ($files as $f) {
            if ($f != '' && !fm_rdelete($path . '/' . fm_clean_path($f))) $errors++;
        }
        fm_set_msg($errors == 0 ? lng('Selected files and folder deleted') : lng('Error while deleting items'), $errors == 0 ? 'ok' : 'error');
    } else {
        fm_set_msg(lng('Nothing selected'), 'alert');
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Pack zip / tar
if (isset($_POST['group'], $_POST['token']) && (isset($_POST['zip']) || isset($_POST['tar'])) && !FM_READONLY) {
    if (!verifyToken($_POST['token'])) {
        fm_set_msg(lng("Invalid Token."), 'error');
        die("Invalid Token.");
    }
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
    $ext = isset($_POST['tar']) ? 'tar' : 'zip';

    if (($ext == "zip" && !class_exists('ZipArchive')) || ($ext == "tar" && !class_exists('PharData'))) {
        fm_set_msg(lng('Operations with archives are not available'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }

    $files = isset($_POST['file']) ? $_POST['file'] : [];
    $sanitized_files = array();
    foreach ($files as $file) {
        $sanitized_files[] = fm_clean_path($file);
    }
    $files = $sanitized_files;

    if (!empty($files)) {
        chdir($path);
        if (count($files) == 1) {
            $one_file = basename(reset($files));
            $zipname = $one_file . '_' . date('ymd_His') . '.' . $ext;
        } else {
            $zipname = 'archive_' . date('ymd_His') . '.' . $ext;
        }

        if ($ext == 'zip') {
            $zipper = new FM_Zipper();
            $res = $zipper->create($zipname, $files);
        } else {
            $tar = new FM_Zipper_Tar();
            $res = $tar->create($zipname, $files);
        }

        fm_set_msg($res ? sprintf(lng('Archive') . ' <b>%s</b> ' . lng('Created'), fm_enc($zipname)) : lng('Archive not created'), $res ? 'ok' : 'error');
    } else {
        fm_set_msg(lng('Nothing selected'), 'alert');
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Unpack zip / tar
if (isset($_POST['unzip'], $_POST['token']) && !FM_READONLY) {
    if (!verifyToken($_POST['token'])) {
        fm_set_msg(lng("Invalid Token."), 'error');
        die("Invalid Token.");
    }
    $unzip = str_replace('/', '', fm_clean_path(urldecode($_POST['unzip'])));
    $isValid = false;
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
    $ext = '';

    if ($unzip != '' && is_file($path . '/' . $unzip)) {
        $zip_path = $path . '/' . $unzip;
        $ext = strtolower(pathinfo($zip_path, PATHINFO_EXTENSION));
        $isValid = true;
    } else {
        fm_set_msg(lng('File not found'), 'error');
    }

    if (($ext == "zip" && !class_exists('ZipArchive')) || ($ext == "tar" && !class_exists('PharData'))) {
        fm_set_msg(lng('Operations with archives are not available'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }

    if ($isValid) {
        if (isset($_POST['tofolder'])) {
            $tofolder = pathinfo($zip_path, PATHINFO_FILENAME);
            if (fm_mkdir($path . '/' . $tofolder, true)) $path .= '/' . $tofolder;
        }
        $res = false;
        if ($ext == "zip") {
            $zipper = new FM_Zipper();
            $res = $zipper->unzip($zip_path, $path);
        } elseif ($ext == "tar") {
            try {
                $gzipper = new PharData($zip_path);
                $res = @$gzipper->extractTo($path, null, true) ? true : false;
            } catch (Exception $e) {
                $res = true;
            }
        }
        fm_set_msg($res ? lng('Archive unpacked') : lng('Archive not unpacked'), $res ? 'ok' : 'error');
    }
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

// Change Perms
if (isset($_POST['chmod'], $_POST['token']) && !FM_READONLY && !FM_IS_WIN) {
    if (!verifyToken($_POST['token'])) {
        fm_set_msg(lng("Invalid Token."), 'error');
        die("Invalid Token.");
    }
    $path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
    $file = str_replace('/', '', fm_clean_path($_POST['chmod']));
    if ($file == '' || (!is_file($path . '/' . $file) && !is_dir($path . '/' . $file))) {
        fm_set_msg(lng('File not found'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }

    $mode = 0;
    if (!empty($_POST['ur'])) $mode |= 0400;
    if (!empty($_POST['uw'])) $mode |= 0200;
    if (!empty($_POST['ux'])) $mode |= 0100;
    if (!empty($_POST['gr'])) $mode |= 0040;
    if (!empty($_POST['gw'])) $mode |= 0020;
    if (!empty($_POST['gx'])) $mode |= 0010;
    if (!empty($_POST['or'])) $mode |= 0004;
    if (!empty($_POST['ow'])) $mode |= 0002;
    if (!empty($_POST['ox'])) $mode |= 0001;

    fm_set_msg(@chmod($path . '/' . $file, $mode) ? lng('Permissions changed') : lng('Permissions not changed'), @chmod($path . '/' . $file, $mode) ? 'ok' : 'error');
    fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
}

/*************************** CURRENT DIRECTORY SCAN ***************************/
$path = FM_ROOT_PATH . (FM_PATH != '' ? '/' . FM_PATH : '');
if (!is_dir($path)) {
    fm_redirect(FM_SELF_URL . '?p=');
}

$parent = fm_get_parent_path(FM_PATH);
$objects = is_readable($path) ? scandir($path) : array();
$folders = array();
$files = array();
$current_path = array_slice(explode("/", $path), -1)[0];

if (is_array($objects) && fm_is_exclude_items($current_path, $path)) {
    foreach ($objects as $file) {
        if ($file == '.' || $file == '..') continue;
        if (!FM_SHOW_HIDDEN && substr($file, 0, 1) === '.') continue;
        $new_path = $path . '/' . $file;
        if (@is_file($new_path) && fm_is_exclude_items($file, $new_path)) {
            $files[] = $file;
        } elseif (@is_dir($new_path) && fm_is_exclude_items($file, $new_path)) {
            $folders[] = $file;
        }
    }
}
if (!empty($files)) natcasesort($files);
if (!empty($folders)) natcasesort($folders);

/*************************** SUB-PAGES ***************************/

// 1. UPLOAD VIEW
if (isset($_GET['upload']) && !FM_READONLY) {
    fm_show_header();
    fm_show_nav_path(FM_PATH);
    function getUploadExt()
    {
        $extArr = explode(',', FM_UPLOAD_EXTENSION);
        if (FM_UPLOAD_EXTENSION && $extArr) {
            array_walk($extArr, function (&$x) { $x = ".$x"; });
            return implode(',', $extArr);
        }
        return '';
    }
    print_external('css-dropzone');
?>
    <div class="container-xl pb-4">
        <div class="glass-card p-4 fm-upload-wrapper">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <ul class="nav nav-pills glass-tabs card-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" href="#fileUploader" data-target="#fileUploader"><i class="fa fa-cloud-upload me-1"></i> <?php echo lng('UploadingFiles') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link js-url-upload" href="#urlUploader" data-target="#urlUploader"><i class="fa fa-link me-1"></i> <?php echo lng('Upload from URL') ?></a>
                    </li>
                </ul>
                <a href="?p=<?php echo urlencode(FM_PATH) ?>" class="btn glass-btn btn-sm"><i class="fa fa-chevron-left me-1"></i> <?php echo lng('Back') ?></a>
            </div>

            <div class="glass-pill-info mb-3">
                <i class="fa fa-folder-open-o me-2"></i>
                <strong><?php echo lng('DestinationFolder') ?>:</strong>
                <span>/<?php echo fm_enc(fm_convert_win(FM_PATH)) ?></span>
            </div>

            <form action="<?php echo htmlspecialchars(FM_SELF_URL) . '?p=' . fm_enc(FM_PATH) ?>" class="dropzone glass-dropzone card-tabs-container" id="fileUploader" enctype="multipart/form-data">
                <input type="hidden" name="p" value="<?php echo fm_enc(FM_PATH) ?>">
                <input type="hidden" name="fullpath" id="fullpath" value="<?php echo fm_enc(FM_PATH) ?>">
                <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                <div class="dz-message needsclick">
                    <div class="dz-icon-wrap"><i class="fa fa-cloud-upload"></i></div>
                    <h5>Drop files or folders here to upload</h5>
                    <span class="text-muted small">Chunked & resumable upload up to <?php echo fm_get_filesize(MAX_UPLOAD_SIZE); ?></span>
                </div>
                <div class="fallback"><input name="file" type="file" multiple /></div>
            </form>

            <div class="upload-url-wrapper card-tabs-container hidden" id="urlUploader">
                <form id="js-form-url-upload" class="d-flex flex-wrap gap-2 align-items-center" onsubmit="return upload_from_url(this);" method="POST" action="">
                    <input type="hidden" name="type" value="upload">
                    <input type="url" placeholder="https://example.com/file.zip" name="uploadurl" required class="form-control glass-input flex-grow-1">
                    <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                    <button type="submit" class="btn glass-btn-primary px-4"><i class="fa fa-download me-1"></i> <?php echo lng('Upload') ?></button>
                    <div class="lds-facebook"><div></div><div></div><div></div></div>
                </form>
                <div id="js-url-upload__list" class="mt-3"></div>
            </div>
        </div>
    </div>
    <?php print_external('js-dropzone'); ?>
    <script>
        Dropzone.options.fileUploader = {
            chunking: true,
            chunkSize: <?php echo UPLOAD_CHUNK_SIZE; ?>,
            forceChunking: true,
            retryChunks: true,
            retryChunksLimit: 3,
            parallelUploads: 1,
            parallelChunkUploads: false,
            timeout: 120000,
            maxFilesize: "<?php echo MAX_UPLOAD_SIZE; ?>",
            acceptedFiles: "<?php echo getUploadExt() ?>",
            init: function() {
                this.on("sending", function(file, xhr, formData) {
                    let _path = (file.fullPath) ? file.fullPath : file.name;
                    document.getElementById("fullpath").value = _path;
                    xhr.ontimeout = (function() { toast('Error: Server Timeout'); });
                }).on("success", function(res) {
                    try {
                        let _response = JSON.parse(res.xhr.response);
                        if (_response.status == "error") toast(_response.info);
                    } catch (e) { toast("Error: Invalid JSON response"); }
                }).on("error", function(file, response) {
                    toast(response);
                });
            }
        }
    </script>
<?php
    fm_show_footer();
    exit;
}

// 2. MASS COPY POST FORM
if (isset($_POST['copy']) && !FM_READONLY) {
    $copy_files = isset($_POST['file']) ? $_POST['file'] : null;
    if (!is_array($copy_files) || empty($copy_files)) {
        fm_set_msg(lng('Nothing selected'), 'alert');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
    fm_show_header();
    fm_show_nav_path(FM_PATH);
?>
    <div class="container-xl pb-4">
        <div class="glass-card p-4">
            <h5 class="mb-3"><i class="fa fa-files-o me-2"></i><?php echo lng('Copying') ?></h5>
            <form action="" method="post">
                <input type="hidden" name="p" value="<?php echo fm_enc(FM_PATH) ?>">
                <input type="hidden" name="finish" value="1">
                <?php foreach ($copy_files as $cf) echo '<input type="hidden" name="file[]" value="' . fm_enc($cf) . '">' . PHP_EOL; ?>
                <div class="mb-3">
                    <strong><?php echo lng('Files') ?>:</strong>
                    <div class="d-flex flex-wrap gap-1 mt-1">
                        <?php foreach ($copy_files as $cf) echo '<span class="glass-badge">' . fm_enc($cf) . '</span>'; ?>
                    </div>
                </div>
                <p><strong><?php echo lng('SourceFolder') ?>:</strong> <?php echo fm_enc(fm_convert_win(FM_ROOT_PATH . '/' . FM_PATH)) ?></p>
                <div class="mb-3">
                    <label for="inp_copy_to" class="form-label"><strong><?php echo lng('DestinationFolder') ?>:</strong></label>
                    <div class="input-group">
                        <span class="input-group-text glass-addon"><?php echo fm_enc(FM_ROOT_PATH) ?>/</span>
                        <input type="text" class="form-control glass-input" name="copy_to" id="inp_copy_to" value="<?php echo fm_enc(FM_PATH) ?>">
                    </div>
                </div>
                <div class="form-check form-switch mb-4">
                    <input type="checkbox" name="move" value="1" id="js-move-files" class="form-check-input">
                    <label for="js-move-files" class="form-check-label"><?php echo lng('Move') ?></label>
                </div>
                <div class="d-flex gap-2">
                    <a href="?p=<?php echo urlencode(FM_PATH) ?>" class="btn glass-btn"><i class="fa fa-times-circle me-1"></i> <?php echo lng('Cancel') ?></a>
                    <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                    <button type="submit" class="btn glass-btn-primary"><i class="fa fa-check-circle me-1"></i> <?php echo lng('Copy') ?></button>
                </div>
            </form>
        </div>
    </div>
<?php
    fm_show_footer();
    exit;
}

// 3. SINGLE COPY FORM
if (isset($_GET['copy']) && !isset($_GET['finish']) && !FM_READONLY) {
    $copy = fm_clean_path($_GET['copy']);
    if ($copy == '' || !file_exists(FM_ROOT_PATH . '/' . $copy)) {
        fm_set_msg(lng('File not found'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
    fm_show_header();
    fm_show_nav_path(FM_PATH);
?>
    <div class="container-xl pb-4">
        <div class="glass-card p-4">
            <h5 class="mb-3"><i class="fa fa-files-o me-2"></i><?php echo lng('Copying') ?></h5>
            <div class="glass-pill-info mb-3">
                <div><strong>Source:</strong> <?php echo fm_enc(fm_convert_win(FM_ROOT_PATH . '/' . $copy)) ?></div>
                <div><strong>Destination:</strong> <?php echo fm_enc(fm_convert_win(FM_ROOT_PATH . '/' . FM_PATH)) ?></div>
            </div>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a class="btn glass-btn-primary" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;copy=<?php echo urlencode($copy) ?>&amp;finish=1"><i class="fa fa-copy me-1"></i> Copy Here</a>
                <a class="btn glass-btn-accent" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;copy=<?php echo urlencode($copy) ?>&amp;finish=1&amp;move=1"><i class="fa fa-scissors me-1"></i> Move Here</a>
                <a class="btn glass-btn text-danger" href="?p=<?php echo urlencode(FM_PATH) ?>"><i class="fa fa-times-circle me-1"></i> Cancel</a>
            </div>
            <p class="small text-muted mb-2"><i class="fa fa-info-circle me-1"></i> <?php echo lng('Select folder') ?>:</p>
            <ul class="list-group glass-list">
                <?php if ($parent !== false) { ?>
                    <li class="list-group-item"><a href="?p=<?php echo urlencode($parent) ?>&amp;copy=<?php echo urlencode($copy) ?>"><i class="fa fa-level-up me-2"></i> ..</a></li>
                <?php } ?>
                <?php foreach ($folders as $f) { ?>
                    <li class="list-group-item"><a href="?p=<?php echo urlencode(trim(FM_PATH . '/' . $f, '/')) ?>&amp;copy=<?php echo urlencode($copy) ?>"><i class="fa fa-folder-o me-2"></i> <?php echo fm_enc(fm_convert_win($f)) ?></a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
<?php
    fm_show_footer();
    exit;
}

// 4. SETTINGS VIEW
if (isset($_GET['settings']) && !FM_READONLY) {
    fm_show_header();
    fm_show_nav_path(FM_PATH);
    global $cfg, $lang, $lang_list;
?>
    <div class="container-md pb-4">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0"><i class="fa fa-cog me-2"></i> <?php echo lng('Settings') ?></h5>
                <a href="?p=<?php echo urlencode(FM_PATH) ?>" class="btn glass-btn btn-sm"><i class="fa fa-times me-1"></i> <?php echo lng('Cancel') ?></a>
            </div>
            <form id="js-settings-form" action="" method="post" data-type="ajax" onsubmit="return save_settings(this)">
                <input type="hidden" name="type" value="settings">
                <div class="row mb-3 align-items-center">
                    <label for="js-language" class="col-sm-4 col-form-label"><?php echo lng('Language') ?></label>
                    <div class="col-sm-6">
                        <select class="form-select glass-input" id="js-language" name="js-language">
                            <?php
                            foreach ($lang_list as $k => $v) {
                                $sel = ($lang == $k) ? 'selected' : '';
                                echo "<option value='$k' $sel>$v</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <label for="js-error-report" class="col-sm-4 col-form-label"><?php echo lng('ErrorReporting') ?></label>
                    <div class="col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="js-error-report" name="js-error-report" value="true" <?php echo $report_errors ? 'checked' : ''; ?> />
                        </div>
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <label for="js-show-hidden" class="col-sm-4 col-form-label"><?php echo lng('ShowHiddenFiles') ?></label>
                    <div class="col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="js-show-hidden" name="js-show-hidden" value="true" <?php echo $show_hidden_files ? 'checked' : ''; ?> />
                        </div>
                    </div>
                </div>
                <div class="row mb-3 align-items-center">
                    <label for="js-hide-cols" class="col-sm-4 col-form-label"><?php echo lng('HideColumns') ?></label>
                    <div class="col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="js-hide-cols" name="js-hide-cols" value="true" <?php echo $hide_Cols ? 'checked' : ''; ?> />
                        </div>
                    </div>
                </div>
                <div class="row mb-4 align-items-center">
                    <label for="js-3-0" class="col-sm-4 col-form-label"><?php echo lng('Theme') ?></label>
                    <div class="col-sm-6">
                        <select class="form-select glass-input text-capitalize" id="js-3-0" name="js-theme-3">
                            <option value='light' <?php echo ($theme == "light") ? "selected" : ""; ?>><?php echo lng('light') ?> (Frosted Daylight)</option>
                            <option value='dark' <?php echo ($theme == "dark") ? "selected" : ""; ?>><?php echo lng('dark') ?> (Midnight Aurora)</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn glass-btn-primary px-4"><i class="fa fa-check-circle me-1"></i> <?php echo lng('Save'); ?></button>
                <div class="mt-3 small text-muted">* <?php echo lng('Sometimes the save action may not work on the first try, so please attempt it again') ?>.</div>
            </form>
        </div>
    </div>
<?php
    fm_show_footer();
    exit;
}

// 5. HELP VIEW
if (isset($_GET['help'])) {
    fm_show_header();
    fm_show_nav_path(FM_PATH);
?>
    <div class="container-md pb-4">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0"><i class="fa fa-info-circle me-2"></i> <?php echo lng('Help') ?></h5>
                <a href="?p=<?php echo urlencode(FM_PATH) ?>" class="btn glass-btn btn-sm"><i class="fa fa-times me-1"></i> <?php echo lng('Cancel') ?></a>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <h4 class="fw-bold mb-2"><?php echo fm_enc(APP_TITLE) . ' <span class="glass-badge">' . VERSION . '</span>'; ?></h4>
                    <p class="text-muted">A liquid glass single-file PHP file manager supporting upload, edit, compress, permissions, and instant preview.</p>
                </div>
                <div class="col-md-6">
                    <div class="list-group glass-list">
                        <a class="list-group-item list-group-item-action" href="https://github.com/prasathmani/tinyfilemanager/wiki" target="_blank"><i class="fa fa-question-circle me-2"></i> <?php echo lng('Help Documents') ?></a>
                        <a class="list-group-item list-group-item-action" href="https://github.com/prasathmani/tinyfilemanager/issues" target="_blank"><i class="fa fa-bug me-2"></i> <?php echo lng('Report Issue') ?></a>
                        <?php if (!FM_READONLY) { ?>
                            <a class="list-group-item list-group-item-action" href="javascript:show_new_pwd();"><i class="fa fa-lock me-2"></i> <?php echo lng('Generate new password hash') ?></a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="row js-new-pwd hidden mt-4">
                <div class="col-12">
                    <div class="glass-pill-info p-3">
                        <form class="d-flex flex-wrap gap-2 align-items-center mb-2" onsubmit="return new_password_hash(this)" method="POST" action="">
                            <input type="hidden" name="type" value="pwdhash">
                            <input type="text" class="form-control glass-input flex-grow-1" id="inputPassword2" name="inputPassword2" placeholder="Enter password to hash" required>
                            <button type="submit" class="btn glass-btn-primary"><?php echo lng('Generate') ?></button>
                        </form>
                        <textarea class="form-control glass-input font-monospace" rows="2" readonly id="js-pwd-result" placeholder="Generated bcrypt hash will appear here..."></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
    fm_show_footer();
    exit;
}

// 6. FILE VIEWER
if (isset($_GET['view'])) {
    $file = str_replace('/', '', fm_clean_path($_GET['view'], false));
    if ($file == '' || !is_file($path . '/' . $file) || !fm_is_exclude_items($file, $path . '/' . $file)) {
        fm_set_msg(lng('File not found'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }

    fm_show_header();
    fm_show_nav_path(FM_PATH);

    $file_url = FM_ROOT_URL . fm_convert_win((FM_PATH != '' ? '/' . FM_PATH : '') . '/' . $file);
    $file_path = $path . '/' . $file;
    $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    $mime_type = fm_get_mime_type($file_path);
    $filesize_raw = fm_get_size($file_path);
    $filesize = fm_get_filesize($filesize_raw);

    $is_zip = false; $is_image = false; $is_audio = false; $is_video = false; $is_text = false; $is_onlineViewer = false;
    $view_title = 'File';
    $filenames = false;
    $content = '';
    $online_viewer = strtolower(FM_DOC_VIEWER);

    if ($online_viewer && $online_viewer !== 'false' && in_array($ext, fm_get_onlineViewer_exts())) {
        $is_onlineViewer = true;
    } elseif ($ext == 'zip' || $ext == 'tar') {
        $is_zip = true; $view_title = 'Archive';
        $filenames = fm_get_zip_info($file_path, $ext);
    } elseif (in_array($ext, fm_get_image_exts())) {
        $is_image = true; $view_title = 'Image';
    } elseif (in_array($ext, fm_get_audio_exts())) {
        $is_audio = true; $view_title = 'Audio';
    } elseif (in_array($ext, fm_get_video_exts())) {
        $is_video = true; $view_title = 'Video';
    } elseif (in_array($ext, fm_get_text_exts()) || substr($mime_type, 0, 4) == 'text' || in_array($mime_type, fm_get_text_mimes())) {
        $is_text = true;
        $content = file_get_contents($file_path);
    }
?>
    <div class="container-xl pb-4">
        <div class="glass-card p-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <span class="glass-badge mb-1"><?php echo lng($view_title) ?></span>
                    <h4 class="mb-0 fw-bold"><?php echo fm_enc(fm_convert_win($file)) ?></h4>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <form method="post" class="d-inline" action="?p=<?php echo urlencode(FM_PATH) ?>&amp;dl=<?php echo urlencode($file) ?>">
                        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                        <button type="submit" class="btn glass-btn-primary btn-sm"><i class="fa fa-cloud-download me-1"></i> <?php echo lng('Download') ?></button>
                    </form>
                    <?php if (!FM_READONLY): ?>
                        <a class="btn glass-btn btn-sm text-danger" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;del=<?php echo urlencode($file) ?>" onclick="confirmDialog(event, 1209, '<?php echo lng('Delete') . ' ' . lng('File'); ?>','<?php echo urlencode($file); ?>', this.href);"><i class="fa fa-trash me-1"></i> <?php echo lng('Delete') ?></a>
                    <?php endif; ?>
                    <a class="btn glass-btn btn-sm" href="<?php echo fm_enc($file_url) ?>" target="_blank"><i class="fa fa-external-link me-1"></i> <?php echo lng('Open') ?></a>
                    <?php if (!FM_READONLY && $is_zip && $filenames !== false): $zip_name = pathinfo($file_path, PATHINFO_FILENAME); ?>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                            <input type="hidden" name="unzip" value="<?php echo urlencode($file); ?>">
                            <button type="submit" class="btn glass-btn btn-sm"><i class="fa fa-folder-open me-1"></i> <?php echo lng('UnZip') ?></button>
                        </form>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                            <input type="hidden" name="unzip" value="<?php echo urlencode($file); ?>">
                            <input type="hidden" name="tofolder" value="1">
                            <button type="submit" class="btn glass-btn btn-sm" title="UnZip to <?php echo fm_enc($zip_name) ?>"><i class="fa fa-folder me-1"></i> <?php echo lng('UnZipToFolder') ?></button>
                        </form>
                    <?php endif; ?>
                    <?php if ($is_text && !FM_READONLY): ?>
                        <a class="btn glass-btn btn-sm" href="?p=<?php echo urlencode(trim(FM_PATH)) ?>&amp;edit=<?php echo urlencode($file) ?>"><i class="fa fa-pencil me-1"></i> <?php echo lng('Edit') ?></a>
                        <a class="btn glass-btn-accent btn-sm" href="?p=<?php echo urlencode(trim(FM_PATH)) ?>&amp;edit=<?php echo urlencode($file) ?>&env=ace"><i class="fa fa-code me-1"></i> <?php echo lng('AdvancedEditor') ?></a>
                    <?php endif; ?>
                    <a class="btn glass-btn btn-sm" href="?p=<?php echo urlencode(FM_PATH) ?>"><i class="fa fa-chevron-left me-1"></i> <?php echo lng('Back') ?></a>
                </div>
            </div>

            <div class="row g-2 meta-grid">
                <?php $display_path = fm_get_display_path($file_path); ?>
                <div class="col-md-6"><div class="glass-meta-item"><span><?php echo $display_path['label']; ?></span><strong><?php echo $display_path['path']; ?></strong></div></div>
                <div class="col-md-3"><div class="glass-meta-item"><span><?php echo lng('Date Modified') ?></span><strong><?php echo date(FM_DATETIME_FORMAT, filemtime($file_path)); ?></strong></div></div>
                <div class="col-md-3"><div class="glass-meta-item"><span><?php echo lng('File size') ?></span><strong><?php echo ($filesize_raw <= 1000) ? "$filesize_raw bytes" : $filesize; ?></strong></div></div>
                <div class="col-md-4"><div class="glass-meta-item"><span><?php echo lng('MIME-type') ?></span><strong><?php echo fm_enc($mime_type) ?></strong></div></div>
                <?php
                if ($is_zip && $filenames !== false) {
                    $total_files = 0; $total_comp = 0; $total_uncomp = 0;
                    foreach ($filenames as $fn) {
                        if (!$fn['folder']) $total_files++;
                        $total_comp += $fn['compressed_size'];
                        $total_uncomp += $fn['filesize'];
                    }
                    echo '<div class="col-md-4"><div class="glass-meta-item"><span>' . lng('Files in archive') . '</span><strong>' . $total_files . ' (' . fm_get_filesize($total_uncomp) . ' / ' . round(($total_comp / max($total_uncomp, 1)) * 100) . '%)</strong></div></div>';
                }
                if ($is_image) {
                    $image_size = @getimagesize($file_path);
                    echo '<div class="col-md-4"><div class="glass-meta-item"><span>' . lng('Image size') . '</span><strong>' . (isset($image_size[0]) ? $image_size[0] : '0') . ' x ' . (isset($image_size[1]) ? $image_size[1] : '0') . '</strong></div></div>';
                }
                if ($is_text) {
                    $is_utf8 = fm_is_utf8($content);
                    if (function_exists('iconv') && !$is_utf8) $content = iconv(FM_ICONV_INPUT_ENC, 'UTF-8//IGNORE', $content);
                    echo '<div class="col-md-4"><div class="glass-meta-item"><span>' . lng('Charset') . '</span><strong>' . ($is_utf8 ? 'UTF-8' : '8 bit') . '</strong></div></div>';
                }
                ?>
            </div>
        </div>

        <div class="glass-card p-3 preview-surface">
            <?php
            if ($is_onlineViewer) {
                $src = ($online_viewer == 'google')
                    ? 'https://docs.google.com/viewer?embedded=true&hl=en&url=' . fm_enc($file_url)
                    : 'https://view.officeapps.live.com/op/embed.aspx?src=' . fm_enc($file_url);
                echo '<iframe src="' . $src . '" frameborder="no" style="width:100%;min-height:520px;border-radius:14px;"></iframe>';
            } elseif ($is_zip) {
                if ($filenames !== false) {
                    echo '<div class="archive-list maxheight">';
                    foreach ($filenames as $fn) {
                        if ($fn['folder']) echo '<div><i class="fa fa-folder-o me-2"></i><b>' . fm_enc($fn['name']) . '</b></div>';
                        else echo '<div><i class="fa fa-file-o me-2"></i>' . fm_enc($fn['name']) . ' <span class="text-muted small">(' . fm_get_filesize($fn['filesize']) . ')</span></div>';
                    }
                    echo '</div>';
                } else {
                    echo '<p>' . lng('Error while fetching archive info') . '</p>';
                }
            } elseif ($is_image) {
                if (in_array($ext, array('gif', 'jpg', 'jpeg', 'png', 'bmp', 'ico', 'svg', 'webp', 'avif'))) {
                    echo '<div class="text-center"><input type="checkbox" id="preview-img-zoomCheck"><label for="preview-img-zoomCheck"><img src="' . fm_enc($file_url) . '" alt="image" class="preview-img rounded-3"></label></div>';
                }
            } elseif ($is_audio) {
                echo '<div class="p-3 text-center"><audio src="' . fm_enc($file_url) . '" controls preload="metadata" class="w-100"></audio></div>';
            } elseif ($is_video) {
                echo '<div class="preview-video"><video src="' . fm_enc($file_url) . '" controls preload="metadata" class="rounded-3"></video></div>';
            } elseif ($is_text) {
                if (FM_USE_HIGHLIGHTJS) {
                    $hljs_classes = array('shtml' => 'xml', 'htaccess' => 'apache', 'phtml' => 'php', 'lock' => 'json', 'svg' => 'xml');
                    $hljs_class = isset($hljs_classes[$ext]) ? 'lang-' . $hljs_classes[$ext] : 'lang-' . $ext;
                    if (empty($ext) || in_array(strtolower($file), fm_get_text_names()) || preg_match('#\.min\.(css|js)$#i', $file)) {
                        $hljs_class = 'nohighlight';
                    }
                    echo '<pre class="with-hljs rounded-3 mb-0"><code class="' . $hljs_class . '">' . fm_enc($content) . '</code></pre>';
                } elseif (in_array($ext, array('php', 'php4', 'php5', 'phtml', 'phps'))) {
                    echo highlight_string($content, true);
                } else {
                    echo '<pre class="mb-0">' . fm_enc($content) . '</pre>';
                }
            } else {
                echo '<div class="text-center py-5 text-muted"><i class="fa fa-eye-slash fa-2x mb-2 d-block"></i>Preview not available for this file type.</div>';
            }
            ?>
        </div>
    </div>
<?php
    fm_show_footer();
    exit;
}

// 7. FILE EDITOR
if (isset($_GET['edit']) && !FM_READONLY) {
    $file = str_replace('/', '', fm_clean_path($_GET['edit'], false));
    if ($file == '' || !is_file($path . '/' . $file) || !fm_is_exclude_items($file, $path . '/' . $file)) {
        fm_set_msg(lng('File not found'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
    $editFile = ' <i class="bread-crumb">/</i> <span class="glass-badge">' . fm_enc($file) . '</span>';
    header('X-XSS-Protection:0');
    fm_show_header();
    fm_show_nav_path(FM_PATH);

    $file_url = FM_ROOT_URL . fm_convert_win((FM_PATH != '' ? '/' . FM_PATH : '') . '/' . $file);
    $file_path = $path . '/' . $file;
    $isNormalEditor = !(isset($_GET['env']) && $_GET['env'] == "ace");

    if (isset($_POST['savedata'])) {
        $fd = fopen($file_path, "w");
        @fwrite($fd, $_POST['savedata']);
        fclose($fd);
        fm_set_msg(lng('File Saved Successfully'));
    }

    $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    $mime_type = fm_get_mime_type($file_path);
    $is_text = false;
    $content = '';
    if (in_array($ext, fm_get_text_exts()) || substr($mime_type, 0, 4) == 'text' || in_array($mime_type, fm_get_text_mimes())) {
        $is_text = true;
        $content = file_get_contents($file_path);
    }
?>
    <div class="container-fluid px-3 pb-4">
        <div class="glass-card p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="btn-toolbar">
                    <?php if (!$isNormalEditor) { ?>
                        <div class="btn-group js-ace-toolbar">
                            <button data-cmd="none" data-option="fullscreen" class="btn btn-sm glass-btn" id="js-ace-fullscreen" title="<?php echo lng('Fullscreen') ?>"><i class="fa fa-expand"></i></button>
                            <button data-cmd="find" class="btn btn-sm glass-btn" id="js-ace-search" title="<?php echo lng('Search') ?>"><i class="fa fa-search"></i></button>
                            <button data-cmd="undo" class="btn btn-sm glass-btn" id="js-ace-undo" title="<?php echo lng('Undo') ?>"><i class="fa fa-undo"></i></button>
                            <button data-cmd="redo" class="btn btn-sm glass-btn" id="js-ace-redo" title="<?php echo lng('Redo') ?>"><i class="fa fa-repeat"></i></button>
                            <button data-cmd="none" data-option="wrap" class="btn btn-sm glass-btn" id="js-ace-wordWrap" title="<?php echo lng('Word Wrap') ?>"><i class="fa fa-text-width"></i></button>
                            <select id="js-ace-mode" data-type="mode" class="form-select form-select-sm glass-input ms-2 d-none d-md-block" style="width:auto"></select>
                            <select id="js-ace-theme" data-type="theme" class="form-select form-select-sm glass-input ms-1 d-none d-lg-block" style="width:auto"></select>
                            <select id="js-ace-fontSize" data-type="fontSize" class="form-select form-select-sm glass-input ms-1 d-none d-lg-block" style="width:auto"></select>
                        </div>
                    <?php } ?>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-sm glass-btn" href="?p=<?php echo urlencode(trim(FM_PATH)) ?>&amp;view=<?php echo urlencode($file) ?>"><i class="fa fa-reply me-1"></i> <?php echo lng('Back') ?></a>
                    <a class="btn btn-sm glass-btn" href="javascript:void(0);" onclick="backup('<?php echo urlencode(trim(FM_PATH)) ?>','<?php echo urlencode($file) ?>')"><i class="fa fa-database me-1"></i> <?php echo lng('BackUp') ?></a>
                    <?php if ($is_text) { ?>
                        <?php if ($isNormalEditor) { ?>
                            <a class="btn btn-sm glass-btn" href="?p=<?php echo urlencode(trim(FM_PATH)) ?>&amp;edit=<?php echo urlencode($file) ?>&amp;env=ace"><i class="fa fa-code me-1"></i> <?php echo lng('AdvancedEditor') ?></a>
                            <button type="button" class="btn btn-sm glass-btn-primary" name="Save" data-url="<?php echo fm_enc($file_url) ?>" onclick="edit_save(this,'nrl')"><i class="fa fa-floppy-o me-1"></i> <?php echo lng('Save') ?></button>
                        <?php } else { ?>
                            <a class="btn btn-sm glass-btn" href="?p=<?php echo urlencode(trim(FM_PATH)) ?>&amp;edit=<?php echo urlencode($file) ?>"><i class="fa fa-text-height me-1"></i> <?php echo lng('NormalEditor') ?></a>
                            <button type="button" class="btn btn-sm glass-btn-primary" name="Save" data-url="<?php echo fm_enc($file_url) ?>" onclick="edit_save(this,'ace')"><i class="fa fa-floppy-o me-1"></i> <?php echo lng('Save') ?></button>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>

            <?php
            if ($is_text && $isNormalEditor) {
                echo '<textarea class="form-control glass-input font-monospace" id="normal-editor" rows="28">' . htmlspecialchars($content) . '</textarea>';
                echo '<script>document.addEventListener("keydown", function(e) {if ((window.navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey) && e.keyCode == 83) { e.preventDefault();edit_save(this,"nrl");}}, false);</script>';
            } elseif ($is_text) {
                echo '<div class="ace-wrapper"><div id="editor" contenteditable="true">' . htmlspecialchars($content) . '</div></div>';
            } else {
                fm_set_msg(lng('FILE EXTENSION IS NOT SUPPORTED'), 'error');
            }
            ?>
        </div>
    </div>
<?php
    fm_show_footer();
    exit;
}

// 8. CHMOD VIEW
if (isset($_GET['chmod']) && !FM_READONLY && !FM_IS_WIN) {
    $file = str_replace('/', '', fm_clean_path($_GET['chmod']));
    if ($file == '' || (!is_file($path . '/' . $file) && !is_dir($path . '/' . $file))) {
        fm_set_msg(lng('File not found'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
    }
    fm_show_header();
    fm_show_nav_path(FM_PATH);
    $file_path = $path . '/' . $file;
    $mode = fileperms($file_path);
    $display_path = fm_get_display_path($file_path);
?>
    <div class="container-md pb-4">
        <div class="glass-card p-4">
            <h5 class="mb-3"><i class="fa fa-key me-2"></i><?php echo lng('ChangePermissions') ?></h5>
            <div class="glass-pill-info mb-4"><?php echo $display_path['label']; ?>: <strong><?php echo $display_path['path']; ?></strong></div>
            <form action="" method="post">
                <input type="hidden" name="p" value="<?php echo fm_enc(FM_PATH) ?>">
                <input type="hidden" name="chmod" value="<?php echo fm_enc($file) ?>">
                <div class="table-responsive mb-4">
                    <table class="table glass-table text-center align-middle">
                        <thead>
                            <tr><th></th><th><?php echo lng('Owner') ?></th><th><?php echo lng('Group') ?></th><th><?php echo lng('Other') ?></th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-end fw-bold"><?php echo lng('Read') ?></td>
                                <td><input class="form-check-input" type="checkbox" name="ur" value="1" <?php echo ($mode & 00400) ? 'checked' : '' ?>></td>
                                <td><input class="form-check-input" type="checkbox" name="gr" value="1" <?php echo ($mode & 00040) ? 'checked' : '' ?>></td>
                                <td><input class="form-check-input" type="checkbox" name="or" value="1" <?php echo ($mode & 00004) ? 'checked' : '' ?>></td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold"><?php echo lng('Write') ?></td>
                                <td><input class="form-check-input" type="checkbox" name="uw" value="1" <?php echo ($mode & 00200) ? 'checked' : '' ?>></td>
                                <td><input class="form-check-input" type="checkbox" name="gw" value="1" <?php echo ($mode & 00020) ? 'checked' : '' ?>></td>
                                <td><input class="form-check-input" type="checkbox" name="ow" value="1" <?php echo ($mode & 00002) ? 'checked' : '' ?>></td>
                            </tr>
                            <tr>
                                <td class="text-end fw-bold"><?php echo lng('Execute') ?></td>
                                <td><input class="form-check-input" type="checkbox" name="ux" value="1" <?php echo ($mode & 00100) ? 'checked' : '' ?>></td>
                                <td><input class="form-check-input" type="checkbox" name="gx" value="1" <?php echo ($mode & 00010) ? 'checked' : '' ?>></td>
                                <td><input class="form-check-input" type="checkbox" name="ox" value="1" <?php echo ($mode & 00001) ? 'checked' : '' ?>></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                <div class="d-flex gap-2">
                    <a href="?p=<?php echo urlencode(FM_PATH) ?>" class="btn glass-btn"><i class="fa fa-times-circle me-1"></i> <?php echo lng('Cancel') ?></a>
                    <button type="submit" class="btn glass-btn-primary"><i class="fa fa-check-circle me-1"></i> <?php echo lng('Change') ?></button>
                </div>
            </form>
        </div>
    </div>
<?php
    fm_show_footer();
    exit;
}

/*************************** MAIN LISTING VIEW ***************************/
fm_show_header();
fm_show_nav_path(FM_PATH);

$num_files = count($files);
$num_folders = count($folders);
$all_files_size = 0;
?>
<div class="container-fluid px-3 px-lg-4 pb-5">
    <?php fm_show_message(); ?>

    <form action="" method="post">
        <input type="hidden" name="p" value="<?php echo fm_enc(FM_PATH) ?>">
        <input type="hidden" name="group" value="1">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

        <div class="glass-card p-2 p-md-3 mb-3">
            <div class="table-responsive">
                <table class="table glass-table table-hover align-middle mb-0" id="main-table">
                    <thead>
                        <tr>
                            <?php if (!FM_READONLY): ?>
                                <th style="width:36px" class="custom-checkbox-header text-center">
                                    <input type="checkbox" class="form-check-input" id="js-select-all-items" onclick="checkbox_toggle()">
                                </th>
                            <?php endif; ?>
                            <th><?php echo lng('Name') ?></th>
                            <th><?php echo lng('Size') ?></th>
                            <th><?php echo lng('Modified') ?></th>
                            <?php if (!FM_IS_WIN && !$hide_Cols): ?>
                                <th><?php echo lng('Perms') ?></th>
                                <th><?php echo lng('Owner') ?></th>
                            <?php endif; ?>
                            <th class="text-end"><?php echo lng('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($parent !== false): ?>
                            <tr class="parent-row">
                                <?php if (!FM_READONLY): ?><td class="nosort"></td><?php endif; ?>
                                <td data-sort=""><a class="item-link" href="?p=<?php echo urlencode($parent) ?>"><span class="icon-chip chip-back"><i class="fa fa-level-up"></i></span> ..</a></td>
                                <td data-order=""></td>
                                <td data-order=""></td>
                                <?php if (!FM_IS_WIN && !$hide_Cols): ?><td></td><td></td><?php endif; ?>
                                <td></td>
                            </tr>
                        <?php endif; ?>

                        <?php
                        $ii = 3399;
                        foreach ($folders as $f) {
                            $is_link = is_link($path . '/' . $f);
                            $modif_raw = filemtime($path . '/' . $f);
                            $modif = date(FM_DATETIME_FORMAT, $modif_raw);
                            $date_sorting = strtotime(date("F d Y H:i:s.", $modif_raw));
                            $filesize = lng('Folder');
                            $perms = substr(decoct(fileperms($path . '/' . $f)), -4);
                            $owner = array('name' => '?'); $group = array('name' => '?');
                            if (function_exists('posix_getpwuid') && function_exists('posix_getgrgid')) {
                                try {
                                    $owner_id = fileowner($path . '/' . $f);
                                    if ($owner_id != 0 && ($oi = posix_getpwuid($owner_id))) $owner = $oi;
                                    $group_id = filegroup($path . '/' . $f);
                                    if ($gi = posix_getgrgid($group_id)) $group = $gi;
                                } catch (Exception $e) {}
                            }
                        ?>
                            <tr>
                                <?php if (!FM_READONLY): ?>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input" id="<?php echo $ii ?>" name="file[]" value="<?php echo fm_enc($f) ?>">
                                    </td>
                                <?php endif; ?>
                                <td data-sort="<?php echo fm_convert_win(fm_enc($f)) ?>">
                                    <div class="filename">
                                        <a class="item-link fw-medium" href="?p=<?php echo urlencode(trim(FM_PATH . '/' . $f, '/')) ?>">
                                            <span class="icon-chip chip-folder"><i class="fa <?php echo $is_link ? 'fa-share-square-o' : 'fa-folder-o' ?>"></i></span>
                                            <?php echo fm_convert_win(fm_enc($f)) ?>
                                        </a>
                                        <?php echo ($is_link ? '<span class="small text-muted ms-1">&rarr; <i>' . fm_enc(readlink($path . '/' . $f)) . '</i></span>' : '') ?>
                                    </div>
                                </td>
                                <td data-order="a-<?php echo str_pad('', 18, "0", STR_PAD_LEFT); ?>"><span class="text-muted small"><?php echo $filesize; ?></span></td>
                                <td data-order="a-<?php echo $date_sorting; ?>"><span class="text-muted small"><?php echo $modif ?></span></td>
                                <?php if (!FM_IS_WIN && !$hide_Cols): ?>
                                    <td>
                                        <?php if (!FM_READONLY): ?>
                                            <a class="glass-badge" title="Change Permissions" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;chmod=<?php echo urlencode($f) ?>"><?php echo $perms ?></a>
                                        <?php else: ?><span class="glass-badge"><?php echo $perms ?></span><?php endif; ?>
                                    </td>
                                    <td class="small text-muted"><?php echo fm_enc($owner['name'] . ':' . $group['name']) ?></td>
                                <?php endif; ?>
                                <td class="inline-actions text-end">
                                    <?php if (!FM_READONLY): ?>
                                        <a title="<?php echo lng('Delete') ?>" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;del=<?php echo urlencode($f) ?>" onclick="confirmDialog(event, '1028','<?php echo lng('Delete') . ' ' . lng('Folder'); ?>','<?php echo urlencode($f) ?>', this.href);"><i class="fa fa-trash-o"></i></a>
                                        <a title="<?php echo lng('Rename') ?>" href="#" onclick="rename('<?php echo fm_enc(addslashes(FM_PATH)) ?>', '<?php echo fm_enc(addslashes($f)) ?>');return false;"><i class="fa fa-pencil-square-o"></i></a>
                                        <a title="<?php echo lng('CopyTo') ?>..." href="?p=&amp;copy=<?php echo urlencode(trim(FM_PATH . '/' . $f, '/')) ?>"><i class="fa fa-files-o"></i></a>
                                    <?php endif; ?>
                                    <a title="<?php echo lng('DirectLink') ?>" href="<?php echo fm_enc(FM_ROOT_URL . (FM_PATH != '' ? '/' . FM_PATH : '') . '/' . $f . '/') ?>" target="_blank"><i class="fa fa-link"></i></a>
                                </td>
                            </tr>
                        <?php
                            flush();
                            $ii++;
                        }

                        $ik = 8002;
                        foreach ($files as $f) {
                            $is_link = is_link($path . '/' . $f);
                            $img = $is_link ? 'fa fa-file-text-o' : fm_get_file_icon_class($path . '/' . $f);
                            $modif_raw = filemtime($path . '/' . $f);
                            $modif = date(FM_DATETIME_FORMAT, $modif_raw);
                            $date_sorting = strtotime(date("F d Y H:i:s.", $modif_raw));
                            $filesize_raw = fm_get_size($path . '/' . $f);
                            $filesize = fm_get_filesize($filesize_raw);
                            $filelink = '?p=' . urlencode(FM_PATH) . '&amp;view=' . urlencode($f);
                            $all_files_size += $filesize_raw;
                            $perms = substr(decoct(fileperms($path . '/' . $f)), -4);
                            $owner = array('name' => '?'); $group = array('name' => '?');
                            if (function_exists('posix_getpwuid') && function_exists('posix_getgrgid')) {
                                try {
                                    $owner_id = fileowner($path . '/' . $f);
                                    if ($owner_id != 0 && ($oi = posix_getpwuid($owner_id))) $owner = $oi;
                                    $group_id = filegroup($path . '/' . $f);
                                    if ($gi = posix_getgrgid($group_id)) $group = $gi;
                                } catch (Exception $e) {}
                            }
                            $is_img_ext = in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), array('gif', 'jpg', 'jpeg', 'png', 'bmp', 'ico', 'svg', 'webp', 'avif'));
                        ?>
                            <tr>
                                <?php if (!FM_READONLY): ?>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input" id="<?php echo $ik ?>" name="file[]" value="<?php echo fm_enc($f) ?>">
                                    </td>
                                <?php endif; ?>
                                <td data-sort="<?php echo fm_enc($f) ?>">
                                    <div class="filename">
                                        <?php if ($is_img_ext):
                                            $imagePreview = fm_enc(FM_ROOT_URL . (FM_PATH != '' ? '/' . FM_PATH : '') . '/' . $f); ?>
                                            <a class="item-link" href="<?php echo $filelink ?>" data-preview-image="<?php echo $imagePreview ?>" title="<?php echo fm_enc($f) ?>">
                                        <?php else: ?>
                                            <a class="item-link" href="<?php echo $filelink ?>" title="<?php echo fm_enc($f) ?>">
                                        <?php endif; ?>
                                            <span class="icon-chip"><i class="<?php echo $img ?>"></i></span>
                                            <?php echo fm_convert_win(fm_enc($f)) ?>
                                        </a>
                                        <?php echo ($is_link ? '<span class="small text-muted ms-1">&rarr; <i>' . fm_enc(readlink($path . '/' . $f)) . '</i></span>' : '') ?>
                                    </div>
                                </td>
                                <td data-order="b-<?php echo str_pad($filesize_raw, 18, "0", STR_PAD_LEFT); ?>"><span class="text-muted small" title="<?php printf('%s bytes', $filesize_raw) ?>"><?php echo $filesize; ?></span></td>
                                <td data-order="b-<?php echo $date_sorting; ?>"><span class="text-muted small"><?php echo $modif ?></span></td>
                                <?php if (!FM_IS_WIN && !$hide_Cols): ?>
                                    <td>
                                        <?php if (!FM_READONLY): ?>
                                            <a class="glass-badge" title="Change Permissions" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;chmod=<?php echo urlencode($f) ?>"><?php echo $perms ?></a>
                                        <?php else: ?><span class="glass-badge"><?php echo $perms ?></span><?php endif; ?>
                                    </td>
                                    <td class="small text-muted"><?php echo fm_enc($owner['name'] . ':' . $group['name']) ?></td>
                                <?php endif; ?>
                                <td class="inline-actions text-end">
                                    <?php if (!FM_READONLY): ?>
                                        <a title="<?php echo lng('Delete') ?>" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;del=<?php echo urlencode($f) ?>" onclick="confirmDialog(event, 1209, '<?php echo lng('Delete') . ' ' . lng('File'); ?>','<?php echo urlencode($f); ?>', this.href);"><i class="fa fa-trash-o"></i></a>
                                        <a title="<?php echo lng('Rename') ?>" href="#" onclick="rename('<?php echo fm_enc(addslashes(FM_PATH)) ?>', '<?php echo fm_enc(addslashes($f)) ?>');return false;"><i class="fa fa-pencil-square-o"></i></a>
                                        <a title="<?php echo lng('CopyTo') ?>..." href="?p=<?php echo urlencode(FM_PATH) ?>&amp;copy=<?php echo urlencode(trim(FM_PATH . '/' . $f, '/')) ?>"><i class="fa fa-files-o"></i></a>
                                    <?php endif; ?>
                                    <a title="<?php echo lng('DirectLink') ?>" href="<?php echo fm_enc(FM_ROOT_URL . (FM_PATH != '' ? '/' . FM_PATH : '') . '/' . $f) ?>" target="_blank"><i class="fa fa-link"></i></a>
                                    <a title="<?php echo lng('Download') ?>" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;dl=<?php echo urlencode($f) ?>" onclick="confirmDialog(event, 1211, '<?php echo lng('Download'); ?>','<?php echo urlencode($f); ?>', this.href);"><i class="fa fa-download"></i></a>
                                </td>
                            </tr>
                        <?php
                            flush();
                            $ik++;
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <?php if (empty($folders) && empty($files)) { ?>
                            <tr>
                                <?php if (!FM_READONLY): ?><td></td><?php endif; ?>
                                <td colspan="<?php echo (!FM_IS_WIN && !$hide_Cols) ? '6' : '4' ?>" class="text-center py-4 text-muted">
                                    <i class="fa fa-folder-open-o fa-2x d-block mb-2 opacity-50"></i>
                                    <em><?php echo lng('Folder is empty') ?></em>
                                </td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td class="py-3" colspan="<?php echo (!FM_IS_WIN && !$hide_Cols) ? (FM_READONLY ? '6' : '7') : (FM_READONLY ? '4' : '5') ?>">
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        <span class="glass-stat"><i class="fa fa-hdd-o me-1"></i> <?php echo lng('FullSize') ?>: <b><?php echo fm_get_filesize($all_files_size) ?></b></span>
                                        <span class="glass-stat"><i class="fa fa-file-o me-1"></i> <?php echo lng('File') ?>: <b><?php echo $num_files ?></b></span>
                                        <span class="glass-stat"><i class="fa fa-folder-o me-1"></i> <?php echo lng('Folder') ?>: <b><?php echo $num_folders ?></b></span>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="glass-card p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <?php if (!FM_READONLY): ?>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#/select-all" class="btn btn-sm glass-btn" onclick="select_all();return false;"><i class="fa fa-check-square-o me-1"></i> <?php echo lng('SelectAll') ?></a>
                    <a href="#/unselect-all" class="btn btn-sm glass-btn" onclick="unselect_all();return false;"><i class="fa fa-square-o me-1"></i> <?php echo lng('UnSelectAll') ?></a>
                    <a href="#/invert-all" class="btn btn-sm glass-btn" onclick="invert_all();return false;"><i class="fa fa-exchange me-1"></i> <?php echo lng('InvertSelection') ?></a>

                    <input type="submit" class="hidden" name="delete" id="a-delete" value="Delete" onclick="return confirm('<?php echo lng('Delete selected files and folders?'); ?>')">
                    <a href="javascript:document.getElementById('a-delete').click();" class="btn btn-sm glass-btn text-danger"><i class="fa fa-trash me-1"></i> <?php echo lng('Delete') ?></a>

                    <input type="submit" class="hidden" name="zip" id="a-zip" value="zip" onclick="return confirm('<?php echo lng('Create archive?'); ?>')">
                    <a href="javascript:document.getElementById('a-zip').click();" class="btn btn-sm glass-btn"><i class="fa fa-file-archive-o me-1"></i> <?php echo lng('Zip') ?></a>

                    <input type="submit" class="hidden" name="tar" id="a-tar" value="tar" onclick="return confirm('<?php echo lng('Create archive?'); ?>')">
                    <a href="javascript:document.getElementById('a-tar').click();" class="btn btn-sm glass-btn"><i class="fa fa-file-archive-o me-1"></i> <?php echo lng('Tar') ?></a>

                    <input type="submit" class="hidden" name="copy" id="a-copy" value="Copy">
                    <a href="javascript:document.getElementById('a-copy').click();" class="btn btn-sm glass-btn-primary"><i class="fa fa-files-o me-1"></i> <?php echo lng('Copy') ?></a>
                </div>
            <?php endif; ?>
            <div class="small text-muted ms-auto">
                <?php echo fm_enc(APP_TITLE) . ' &bull; v' . VERSION; ?>
            </div>
        </div>
    </form>
</div>

<?php
fm_show_footer();

/*************************** HELPER FUNCTIONS ***************************/

function print_external($key)
{
    global $external;
    echo array_key_exists($key, $external) ? $external[$key] : "<!-- EXTERNAL: MISSING KEY $key -->";
}

function verifyToken($token)
{
    return hash_equals($_SESSION['token'], $token);
}

function fm_rdelete($path)
{
    if (is_link($path)) return unlink($path);
    if (is_dir($path)) {
        $objects = scandir($path);
        $ok = true;
        if (is_array($objects)) {
            foreach ($objects as $file) {
                if ($file != '.' && $file != '..' && !fm_rdelete($path . '/' . $file)) $ok = false;
            }
        }
        return ($ok) ? rmdir($path) : false;
    }
    if (is_file($path)) return unlink($path);
    return false;
}

function fm_rchmod($path, $filemode, $dirmode)
{
    if (is_dir($path)) {
        if (!chmod($path, $dirmode)) return false;
        $objects = scandir($path);
        if (is_array($objects)) {
            foreach ($objects as $file) {
                if ($file != '.' && $file != '..' && !fm_rchmod($path . '/' . $file, $filemode, $dirmode)) return false;
            }
        }
        return true;
    } elseif (is_link($path)) return true;
    elseif (is_file($path)) return chmod($path, $filemode);
    return false;
}

function fm_is_valid_ext($filename)
{
    $allowed = (FM_FILE_EXTENSION) ? explode(',', FM_FILE_EXTENSION) : false;
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    return ($allowed) ? in_array($ext, $allowed) : true;
}

function fm_rename($old, $new)
{
    if (!is_dir($old) && !fm_is_valid_ext($new)) return false;
    return (!file_exists($new) && file_exists($old)) ? rename($old, $new) : null;
}

function fm_rcopy($path, $dest, $upd = true, $force = true)
{
    if (!is_dir($path) && !is_file($path)) return false;
    if (is_dir($path)) {
        if (!fm_mkdir($dest, $force)) return false;
        foreach (array_diff(scandir($path), ['.', '..']) as $file) {
            if (!fm_rcopy("$path/$file", "$dest/$file", $upd, $force)) return false;
        }
        return true;
    }
    return fm_copy($path, $dest, $upd);
}

function fm_mkdir($dir, $force)
{
    if (file_exists($dir)) {
        if (is_dir($dir)) return $dir;
        elseif (!$force) return false;
        unlink($dir);
    }
    return mkdir($dir, 0777, true);
}

function fm_copy($f1, $f2, $upd)
{
    $time1 = filemtime($f1);
    if (file_exists($f2) && filemtime($f2) >= $time1 && $upd) return false;
    $ok = copy($f1, $f2);
    if ($ok) touch($f2, $time1);
    return $ok;
}

function fm_get_mime_type($file_path)
{
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file_path);
        if (\PHP_VERSION_ID < 80000) finfo_close($finfo);
        return $mime;
    } elseif (function_exists('mime_content_type')) {
        return mime_content_type($file_path);
    } elseif (!stristr(ini_get('disable_functions'), 'shell_exec')) {
        return shell_exec('file -bi ' . escapeshellarg($file_path));
    }
    return '--';
}

function fm_redirect($url, $code = 302)
{
    header('Location: ' . $url, true, $code);
    exit;
}

function get_absolute_path($path)
{
    $path = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $path);
    $parts = array_filter(explode(DIRECTORY_SEPARATOR, $path), 'strlen');
    $absolutes = array();
    foreach ($parts as $part) {
        if ('.' == $part) continue;
        if ('..' == $part) array_pop($absolutes);
        else $absolutes[] = $part;
    }
    return implode(DIRECTORY_SEPARATOR, $absolutes);
}

function fm_clean_path($path, $trim = true)
{
    $path = $trim ? trim($path) : $path;
    $path = trim($path, '\\/');
    $path = str_replace(array('../', '..\\'), '', $path);
    $path = get_absolute_path($path);
    if ($path == '..') $path = '';
    return str_replace('\\', '/', $path);
}

function fm_get_parent_path($path)
{
    $path = fm_clean_path($path);
    if ($path != '') {
        $array = explode('/', $path);
        if (count($array) > 1) return implode('/', array_slice($array, 0, -1));
        return '';
    }
    return false;
}

function fm_get_display_path($file_path)
{
    global $path_display_mode, $root_path, $root_url;
    switch ($path_display_mode) {
        case 'relative':
            return array('label' => 'Path', 'path' => fm_enc(fm_convert_win(str_replace($root_path, '', $file_path))));
        case 'host':
            $relative_path = str_replace($root_path, '', $file_path);
            return array('label' => 'Host Path', 'path' => fm_enc(fm_convert_win('/' . $root_url . '/' . ltrim(str_replace('\\', '/', $relative_path), '/'))));
        default:
            return array('label' => 'Full Path', 'path' => fm_enc(fm_convert_win($file_path)));
    }
}

function fm_is_exclude_items($name, $path)
{
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $exclude_items = FM_EXCLUDE_ITEMS;
    if (version_compare(PHP_VERSION, '7.0.0', '<')) $exclude_items = unserialize($exclude_items);
    return (!in_array($name, $exclude_items) && !in_array("*.$ext", $exclude_items) && !in_array($path, $exclude_items));
}

function fm_get_translations($tr)
{
    try {
        static $content = null;
        if ($content === null) $content = @file_get_contents('translation.json');
        if ($content !== FALSE) {
            $lng = json_decode($content, TRUE);
            global $lang_list;
            foreach ($lng["language"] as $value) {
                $code = $value["code"];
                $lang_list[$code] = $value["name"];
                if ($tr) $tr[$code] = $value["translation"];
            }
            return $tr;
        }
    } catch (Exception $e) {}
}

function fm_get_size($file)
{
    static $iswin = null, $isdarwin = null, $exec_works = null;
    if ($iswin === null) {
        $iswin = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        $isdarwin = strtoupper(PHP_OS) === 'DARWIN';
        $exec_works = function_exists('exec') && !ini_get('safe_mode') && @exec('echo EXEC') === 'EXEC';
    }
    if ($exec_works) {
        $arg = escapeshellarg($file);
        $cmd = $iswin ? "for %F in (\"$file\") do @echo %~zF" : ($isdarwin ? "stat -f%z $arg" : "stat -c%s $arg");
        @exec($cmd, $output);
        if (!empty($output) && ctype_digit($size = trim(implode("\n", $output)))) return $size;
    }
    if ($iswin && class_exists('COM')) {
        try {
            $fsobj = new COM('Scripting.FileSystemObject');
            $f = $fsobj->GetFile(realpath($file));
            if (ctype_digit($size = $f->Size)) return $size;
        } catch (Exception $e) {}
    }
    return filesize($file);
}

function fm_get_filesize($size)
{
    $size = (float)$size;
    $units = array('B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB');
    $power = ($size > 0) ? floor(log($size, 1024)) : 0;
    $power = ($power > (count($units) - 1)) ? (count($units) - 1) : $power;
    return sprintf('%s %s', round($size / pow(1024, $power), 2), $units[$power]);
}

function fm_get_zip_info($path, $ext)
{
    if ($ext == 'zip' && function_exists('zip_open')) {
        $arch = @zip_open($path);
        if ($arch) {
            $filenames = array();
            while ($zip_entry = @zip_read($arch)) {
                $zip_name = @zip_entry_name($zip_entry);
                $filenames[] = array(
                    'name' => $zip_name,
                    'filesize' => @zip_entry_filesize($zip_entry),
                    'compressed_size' => @zip_entry_compressedsize($zip_entry),
                    'folder' => substr($zip_name, -1) == '/'
                );
            }
            @zip_close($arch);
            return $filenames;
        }
    } elseif ($ext == 'tar' && class_exists('PharData')) {
        $archive = new PharData($path);
        $filenames = array();
        foreach (new RecursiveIteratorIterator($archive) as $file) {
            $parent_info = $file->getPathInfo();
            $zip_name = str_replace("phar://" . $path, '', $file->getPathName());
            $zip_name = substr($zip_name, ($pos = strpos($zip_name, '/')) !== false ? $pos + 1 : 0);
            $zip_info = new SplFileInfo($file);
            $filenames[] = array(
                'name' => $zip_name,
                'filesize' => $zip_info->getSize(),
                'compressed_size' => $file->getCompressedSize(),
                'folder' => $parent_info->getFileName()
            );
        }
        return $filenames;
    }
    return false;
}

function fm_enc($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function fm_isvalid_filename($text)
{
    return (strpbrk($text, '/?%*:|"<>' . chr(0)) === FALSE);
}

function fm_set_msg($msg, $status = 'ok')
{
    $_SESSION[FM_SESSION_ID]['message'] = $msg;
    $_SESSION[FM_SESSION_ID]['status'] = $status;
}

function fm_is_utf8($string)
{
    return preg_match('//u', $string);
}

function fm_convert_win($filename)
{
    if (FM_IS_WIN && function_exists('iconv')) {
        $filename = iconv(FM_ICONV_INPUT_ENC, 'UTF-8//IGNORE', $filename);
    }
    return $filename;
}

function fm_object_to_array($obj)
{
    if (!is_object($obj) && !is_array($obj)) return $obj;
    if (is_object($obj)) $obj = get_object_vars($obj);
    return array_map('fm_object_to_array', $obj);
}

function fm_get_file_icon_class($path)
{
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    switch ($ext) {
        case 'ico': case 'gif': case 'jpg': case 'jpeg': case 'jpc': case 'jp2': case 'jpx':
        case 'xbm': case 'wbmp': case 'png': case 'bmp': case 'tif': case 'tiff': case 'webp': case 'avif': case 'svg':
            return 'fa fa-picture-o';
        case 'passwd': case 'ftpquota': case 'sql': case 'js': case 'ts': case 'jsx': case 'tsx': case 'hbs':
        case 'json': case 'sh': case 'config': case 'twig': case 'tpl': case 'md': case 'gitignore':
        case 'c': case 'cpp': case 'h': case 'hpp': case 'cs': case 'py': case 'rs': case 'map': case 'lock': case 'dtd': case 'ps1':
            return 'fa fa-file-code-o';
        case 'txt': case 'ini': case 'conf': case 'log': case 'htaccess': case 'yaml': case 'yml': case 'toml':
        case 'tmp': case 'top': case 'bot': case 'dat': case 'htpasswd': case 'pl': case 'csv':
            return 'fa fa-file-text-o';
        case 'css': case 'less': case 'sass': case 'scss':
            return 'fa fa-css3';
        case 'bz2': case 'tbz2': case 'tbz': case 'zip': case 'rar': case 'gz': case 'tgz': case 'tar':
        case '7z': case 'xz': case 'txz': case 'zst': case 'tzst':
            return 'fa fa-file-archive-o';
        case 'php': case 'php4': case 'php5': case 'phps': case 'phtml':
            return 'fa fa-code';
        case 'htm': case 'html': case 'shtml': case 'xhtml':
            return 'fa fa-html5';
        case 'xml': case 'xsl': case 'xls': case 'xlsx': case 'ods':
            return 'fa fa-file-excel-o';
        case 'wav': case 'mp3': case 'mp2': case 'm4a': case 'aac': case 'ogg': case 'oga': case 'wma': case 'mka': case 'flac': case 'ac3': case 'tds':
            return 'fa fa-music';
        case 'm3u': case 'm3u8': case 'pls': case 'cue': case 'xspf':
            return 'fa fa-headphones';
        case 'avi': case 'mpg': case 'mpeg': case 'mp4': case 'm4v': case 'flv': case 'f4v': case 'ogm': case 'ogv': case 'mov': case 'mkv': case '3gp': case 'asf': case 'wmv': case 'webm':
            return 'fa fa-file-video-o';
        case 'eml': case 'msg':
            return 'fa fa-envelope-o';
        case 'bak': case 'swp':
            return 'fa fa-clipboard';
        case 'doc': case 'docx': case 'odt':
            return 'fa fa-file-word-o';
        case 'ppt': case 'pptx':
            return 'fa fa-file-powerpoint-o';
        case 'ttf': case 'ttc': case 'otf': case 'woff': case 'woff2': case 'eot': case 'fon':
            return 'fa fa-font';
        case 'pdf':
            return 'fa fa-file-pdf-o';
        case 'psd': case 'ai': case 'eps': case 'fla': case 'swf':
            return 'fa fa-file-image-o';
        case 'exe': case 'msi':
            return 'fa fa-file-o';
        case 'bat':
            return 'fa fa-terminal';
        default:
            return 'fa fa-file-o';
    }
}

function fm_get_image_exts() { return array('ico', 'gif', 'jpg', 'jpeg', 'jpc', 'jp2', 'jpx', 'xbm', 'wbmp', 'png', 'bmp', 'tif', 'tiff', 'psd', 'svg', 'webp', 'avif'); }
function fm_get_video_exts() { return array('avi', 'webm', 'wmv', 'mp4', 'm4v', 'ogm', 'ogv', 'mov', 'mkv'); }
function fm_get_audio_exts() { return array('wav', 'mp3', 'ogg', 'm4a'); }
function fm_get_text_exts() {
    return array('txt','css','ini','conf','log','htaccess','passwd','ftpquota','sql','js','ts','jsx','tsx','mjs','json','sh','config','php','php4','php5','phps','phtml','htm','html','shtml','xhtml','xml','xsl','m3u','m3u8','pls','cue','bash','vue','eml','msg','csv','bat','twig','tpl','md','gitignore','less','sass','scss','c','cpp','h','hpp','cs','py','go','zsh','swift','map','lock','dtd','svg','asp','aspx','asx','asmx','ashx','jsp','jspx','cgi','dockerfile','ruby','yml','yaml','toml','vhost','scpt','applescript','csx','cshtml','c++','coffee','cfm','rb','graphql','mustache','jinja','http','handlebars','java','es','es6','markdown','wiki','tmp','top','bot','dat','bak','htpasswd','pl','ps1');
}
function fm_get_text_mimes() { return array('application/xml','application/javascript','application/x-javascript','image/svg+xml','message/rfc822','application/json'); }
function fm_get_text_names() { return array('license','readme','authors','contributors','changelog'); }
function fm_get_onlineViewer_exts() { return array('doc','docx','xls','xlsx','pdf','ppt','pptx','ai','psd','dxf','xps','rar','odt','ods'); }

function fm_get_file_mimes($extension)
{
    $fileTypes = [
        'swf' => 'application/x-shockwave-flash', 'pdf' => 'application/pdf', 'exe' => 'application/octet-stream',
        'zip' => 'application/zip', 'doc' => 'application/msword', 'xls' => 'application/vnd.ms-excel',
        'ppt' => 'application/vnd.ms-powerpoint', 'gif' => 'image/gif', 'png' => 'image/png',
        'jpeg' => 'image/jpg', 'jpg' => 'image/jpg', 'webp' => 'image/webp', 'avif' => 'image/avif',
        'rar' => 'application/rar', 'ra' => 'audio/x-pn-realaudio', 'ram' => 'audio/x-pn-realaudio',
        'ogg' => 'audio/x-pn-realaudio', 'wav' => 'video/x-msvideo', 'wmv' => 'video/x-msvideo',
        'avi' => 'video/x-msvideo', 'asf' => 'video/x-msvideo', 'divx' => 'video/x-msvideo',
        'mp3' => 'audio/mpeg', 'mp4' => 'video/mp4', 'mpeg' => 'video/mpeg', 'mpg' => 'video/mpeg',
        'mpe' => 'video/mpeg', 'mov' => 'video/quicktime', '3gp' => 'video/quicktime',
        'm4a' => 'video/quicktime', 'aac' => 'video/quicktime', 'm3u' => 'video/quicktime',
        'php' => ['application/x-php'], 'html' => ['text/html'], 'txt' => ['text/plain']
    ];
    return empty($fileTypes[$extension]) ? ['application/octet-stream'] : $fileTypes[$extension];
}

function scan($dir = '', $filter = '')
{
    $path = FM_ROOT_PATH . '/' . $dir;
    if ($path && is_dir($path)) {
        $ite = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
        $rii = new RegexIterator($ite, "/(" . preg_quote($filter, '/') . ")/i");
        $files = array();
        foreach ($rii as $file) {
            if (!$file->isDir()) {
                $location = str_replace(FM_ROOT_PATH, '', $file->getPath());
                $files[] = array("name" => $file->getFilename(), "type" => "file", "path" => $location);
            }
        }
        return $files;
    }
    return array();
}

function fm_download_file($fileLocation, $fileName, $chunkSize = 1024)
{
    if (connection_status() != 0) return false;
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    $contentType = fm_get_file_mimes($extension);
    if (is_array($contentType)) $contentType = implode(' ', $contentType);

    $size = filesize($fileLocation);
    if ($size == 0) {
        fm_set_msg(lng('Zero byte file! Aborting download'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
        return false;
    }

    @ini_set('magic_quotes_runtime', 0);
    $fp = fopen("$fileLocation", "rb");
    if ($fp === false) {
        fm_set_msg(lng('Cannot open file! Aborting download'), 'error');
        fm_redirect(FM_SELF_URL . '?p=' . urlencode(FM_PATH));
        return false;
    }

    header('Content-Description: File Transfer');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header("Content-Transfer-Encoding: binary");
    header("Content-Type: $contentType");

    if (strstr($_SERVER['HTTP_USER_AGENT'], "MSIE")) {
        $fileName = preg_replace('/\./', '%2e', $fileName, substr_count($fileName, '.') - 1);
    }
    header("Content-Disposition: attachment;filename=\"$fileName\"");
    header("Accept-Ranges: bytes");

    if (isset($_SERVER['HTTP_RANGE'])) {
        list($a, $range) = explode("=", $_SERVER['HTTP_RANGE']);
        $range = intval($range);
        $size2 = $size - 1;
        $new_length = $size - $range;
        header("HTTP/1.1 206 Partial Content");
        header("Content-Length: $new_length");
        header("Content-Range: bytes $range-$size2/$size");
    } else {
        $size2 = $size - 1;
        header("Content-Range: bytes 0-$size2/$size");
        header("Content-Length: " . $size);
    }
    $fileLocation = realpath($fileLocation);
    while (ob_get_level()) ob_end_clean();
    readfile($fileLocation);
    fclose($fp);
    return (connection_status() == 0 && !connection_aborted());
}

class FM_Zipper
{
    private $zip;
    public function __construct() { $this->zip = new ZipArchive(); }
    public function create($filename, $files)
    {
        if ($this->zip->open($filename, ZipArchive::CREATE) !== true) return false;
        if (is_array($files)) {
            foreach ($files as $f) {
                if (!$this->addFileOrDir(fm_clean_path($f))) { $this->zip->close(); return false; }
            }
            $this->zip->close();
            return true;
        }
        if ($this->addFileOrDir($files)) { $this->zip->close(); return true; }
        return false;
    }
    public function unzip($filename, $path)
    {
        if ($this->zip->open($filename) !== true) return false;
        if ($this->zip->extractTo($path)) { $this->zip->close(); return true; }
        return false;
    }
    private function addFileOrDir($filename)
    {
        if (is_file($filename)) return $this->zip->addFile($filename);
        elseif (is_dir($filename)) return $this->addDir($filename);
        return false;
    }
    private function addDir($path)
    {
        if (!$this->zip->addEmptyDir($path)) return false;
        $objects = scandir($path);
        if (is_array($objects)) {
            foreach ($objects as $file) {
                if ($file != '.' && $file != '..') {
                    if (is_dir($path . '/' . $file) && !$this->addDir($path . '/' . $file)) return false;
                    elseif (is_file($path . '/' . $file) && !$this->zip->addFile($path . '/' . $file)) return false;
                }
            }
            return true;
        }
        return false;
    }
}

class FM_Zipper_Tar
{
    private $tar = null;
    public function create($filename, $files)
    {
        $this->tar = new PharData($filename);
        if (is_array($files)) {
            foreach ($files as $f) {
                if (!$this->addFileOrDir(fm_clean_path($f))) return false;
            }
            return true;
        }
        return $this->addFileOrDir($files);
    }
    private function addFileOrDir($filename)
    {
        if (is_file($filename)) {
            try { $this->tar->addFile($filename); return true; } catch (Exception $e) { return false; }
        } elseif (is_dir($filename)) {
            return $this->addDir($filename);
        }
        return false;
    }
    private function addDir($path)
    {
        $objects = scandir($path);
        if (is_array($objects)) {
            foreach ($objects as $file) {
                if ($file != '.' && $file != '..') {
                    if (is_dir($path . '/' . $file) && !$this->addDir($path . '/' . $file)) return false;
                    elseif (is_file($path . '/' . $file)) {
                        try { $this->tar->addFile($path . '/' . $file); } catch (Exception $e) { return false; }
                    }
                }
            }
            return true;
        }
        return false;
    }
}

class FM_Config
{
    var $data;
    function __construct()
    {
        global $root_url, $CONFIG;
        $fm_url = $root_url . $_SERVER["PHP_SELF"];
        $this->data = array('lang' => 'en', 'error_reporting' => true, 'show_hidden' => true);
        if (strlen($CONFIG)) {
            $data = fm_object_to_array(json_decode($CONFIG));
        } else {
            die(lng("AppName") . '<br>Error: Cannot load configuration');
        }
        if (is_array($data) && count($data)) $this->data = $data;
        else $this->save();
    }
    function save()
    {
        global $config_file;
        $fm_file = is_readable($config_file) ? $config_file : __FILE__;
        $var_name = '$CONFIG';
        $var_value = var_export(json_encode($this->data), true);
        $config_string = "<?php" . chr(13) . chr(10) . "//Default Configuration" . chr(13) . chr(10) . "$var_name = $var_value;" . chr(13) . chr(10);
        if (is_writable($fm_file)) {
            $lines = file($fm_file);
            if ($fh = @fopen($fm_file, "w")) {
                @fputs($fh, $config_string, strlen($config_string));
                for ($x = 3; $x < count($lines); $x++) @fputs($fh, $lines[$x], strlen($lines[$x]));
                @fclose($fh);
            }
        }
    }
}

/*************************** LIQUID GLASS UI TEMPLATES ***************************/

function fm_liquid_glass_css()
{
    ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --lg-font: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --lg-bg-gradient: radial-gradient(circle at 12% 18%, rgba(99, 179, 237, 0.42) 0%, transparent 45%),
                              radial-gradient(circle at 86% 14%, rgba(167, 139, 250, 0.38) 0%, transparent 45%),
                              radial-gradient(circle at 50% 88%, rgba(52, 211, 153, 0.30) 0%, transparent 50%),
                              linear-gradient(135deg, #eef2f9 0%, #e0e7f5 50%, #edf5f9 100%);
            --lg-glass: rgba(255, 255, 255, 0.56);
            --lg-glass-strong: rgba(255, 255, 255, 0.78);
            --lg-glass-subtle: rgba(255, 255, 255, 0.35);
            --lg-border: rgba(255, 255, 255, 0.72);
            --lg-border-soft: rgba(15, 23, 42, 0.08);
            --lg-text: #0f172a;
            --lg-text-muted: #475569;
            --lg-accent: #2563eb;
            --lg-accent-2: #7c3aed;
            --lg-shadow: 0 18px 45px rgba(15, 23, 42, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.85);
            --lg-shadow-sm: 0 6px 20px rgba(15, 23, 42, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.75);
            --lg-row-hover: rgba(255, 255, 255, 0.65);
        }

        [data-bs-theme="dark"], body.theme-dark {
            --lg-bg-gradient: radial-gradient(circle at 15% 15%, rgba(56, 189, 248, 0.20) 0%, transparent 42%),
                              radial-gradient(circle at 85% 20%, rgba(139, 92, 246, 0.22) 0%, transparent 45%),
                              radial-gradient(circle at 50% 90%, rgba(16, 185, 129, 0.16) 0%, transparent 48%),
                              linear-gradient(135deg, #070b14 0%, #0f172a 55%, #09111e 100%);
            --lg-glass: rgba(17, 25, 40, 0.58);
            --lg-glass-strong: rgba(22, 31, 48, 0.84);
            --lg-glass-subtle: rgba(255, 255, 255, 0.05);
            --lg-border: rgba(255, 255, 255, 0.14);
            --lg-border-soft: rgba(255, 255, 255, 0.08);
            --lg-text: #f1f5f9;
            --lg-text-muted: #94a3b8;
            --lg-accent: #38bdf8;
            --lg-accent-2: #a78bfa;
            --lg-shadow: 0 22px 50px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.14);
            --lg-shadow-sm: 0 8px 24px rgba(0, 0, 0, 0.30), inset 0 1px 0 rgba(255, 255, 255, 0.10);
            --lg-row-hover: rgba(255, 255, 255, 0.07);
        }

        html, body {
            min-height: 100%;
            font-family: var(--lg-font);
            color: var(--lg-text);
            background: var(--lg-bg-gradient) fixed;
            background-size: cover;
            -webkit-font-smoothing: antialiased;
        }

        body.navbar-fixed {
            padding-top: 86px;
        }

        a { text-decoration: none !important; color: var(--lg-accent); }
        a:hover { opacity: 0.88; }

        /* Ambient Floating Orbs */
        .ambient-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }
        .ambient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.45;
            animation: floatOrb 18s ease-in-out infinite alternate;
        }
        .orb-1 { width: 380px; height: 380px; background: #60a5fa; top: -80px; left: -60px; }
        .orb-2 { width: 340px; height: 340px; background: #a78bfa; top: 20%; right: -80px; animation-delay: -5s; }
        .orb-3 { width: 320px; height: 320px; background: #34d399; bottom: -90px; left: 35%; animation-delay: -10s; }
        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(35px, -25px) scale(1.08); }
        }

        /* Glass Surfaces */
        .glass-card {
            background: var(--lg-glass);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--lg-border);
            border-radius: 22px;
            box-shadow: var(--lg-shadow);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .glass-nav-wrap {
            padding: 12px 16px 0;
            z-index: 1030;
        }
        .glass-nav-wrap.fixed-top {
            position: fixed;
            top: 0; left: 0; right: 0;
        }
        .glass-navbar {
            background: var(--lg-glass-strong);
            backdrop-filter: blur(28px) saturate(200%);
            -webkit-backdrop-filter: blur(28px) saturate(200%);
            border: 1px solid var(--lg-border);
            border-radius: 20px;
            box-shadow: var(--lg-shadow-sm);
            padding: 10px 18px;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1rem;
            color: var(--lg-text);
            letter-spacing: -0.02em;
        }
        .brand-icon {
            width: 34px; height: 34px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--lg-accent), var(--lg-accent-2));
            color: #fff;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }

        /* Breadcrumbs */
        .glass-breadcrumb {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border-soft);
            border-radius: 12px;
            padding: 5px 12px;
            font-size: 0.88rem;
        }
        .glass-breadcrumb a {
            color: var(--lg-text);
            font-weight: 500;
            padding: 2px 6px;
            border-radius: 7px;
            transition: background 0.15s;
        }
        .glass-breadcrumb a:hover { background: var(--lg-row-hover); }
        .bread-crumb { color: var(--lg-text-muted); font-style: normal; opacity: 0.6; }

        /* Inputs & Buttons */
        .glass-input {
            background: var(--lg-glass-subtle) !important;
            border: 1px solid var(--lg-border) !important;
            color: var(--lg-text) !important;
            border-radius: 13px !important;
            backdrop-filter: blur(10px);
            transition: all 0.2s ease;
        }
        .glass-input:focus {
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25) !important;
            border-color: var(--lg-accent) !important;
        }
        .glass-addon {
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border);
            color: var(--lg-text-muted);
            border-radius: 13px 0 0 13px;
        }

        .glass-btn {
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border);
            color: var(--lg-text);
            border-radius: 12px;
            font-weight: 500;
            backdrop-filter: blur(12px);
            transition: all 0.2s ease;
        }
        .glass-btn:hover {
            background: var(--lg-glass-strong);
            transform: translateY(-1px);
            color: var(--lg-text);
        }

        .glass-btn-primary {
            background: linear-gradient(135deg, var(--lg-accent), var(--lg-accent-2));
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff !important;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.28);
            transition: all 0.2s ease;
        }
        .glass-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(37, 99, 235, 0.38);
            color: #fff !important;
        }
        .glass-btn-accent {
            background: linear-gradient(135deg, #10b981, #0ea5e9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff !important;
            border-radius: 12px;
            font-weight: 600;
        }

        /* Table */
        .glass-table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--lg-text);
            --bs-table-border-color: var(--lg-border-soft);
            --bs-table-hover-bg: var(--lg-row-hover);
            --bs-table-hover-color: var(--lg-text);
        }
        .glass-table thead th {
            border-bottom: 1px solid var(--lg-border);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--lg-text-muted);
            font-weight: 600;
            padding: 12px 10px;
            white-space: nowrap;
        }
        .glass-table tbody td {
            padding: 10px;
            border-bottom: 1px solid var(--lg-border-soft);
            white-space: nowrap;
        }
        .glass-table tbody tr { transition: background 0.18s ease; }

        .item-link {
            color: var(--lg-text);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .item-link:hover { color: var(--lg-accent); }

        .icon-chip {
            width: 32px; height: 32px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border-soft);
            font-size: 0.95rem;
        }
        .chip-folder { color: #f59e0b; background: rgba(245, 158, 11, 0.12); }
        .chip-back { color: var(--lg-accent); }

        .inline-actions > a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px; height: 30px;
            border-radius: 9px;
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border-soft);
            color: var(--lg-text);
            margin-left: 4px;
            transition: all 0.18s ease;
        }
        .inline-actions > a:hover {
            background: var(--lg-accent);
            color: #fff;
            border-color: transparent;
            transform: translateY(-1px);
        }

        .glass-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border);
            color: var(--lg-text);
        }
        .glass-stat {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border-soft);
            color: var(--lg-text-muted);
        }
        .glass-pill-info {
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border-soft);
            border-radius: 14px;
            padding: 10px 16px;
            font-size: 0.9rem;
        }

        /* Meta Grid */
        .glass-meta-item {
            background: var(--lg-glass-subtle);
            border: 1px solid var(--lg-border-soft);
            border-radius: 14px;
            padding: 10px 14px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .glass-meta-item span { font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--lg-text-muted); }
        .glass-meta-item strong { font-size: 0.88rem; word-break: break-all; }

        /* Modals & Dropdowns */
        .modal-content.glass-modal {
            background: var(--lg-glass-strong);
            backdrop-filter: blur(30px) saturate(200%);
            -webkit-backdrop-filter: blur(30px) saturate(200%);
            border: 1px solid var(--lg-border);
            border-radius: 22px;
            box-shadow: var(--lg-shadow);
            color: var(--lg-text);
        }
        .dropdown-menu.glass-dropdown {
            background: var(--lg-glass-strong);
            backdrop-filter: blur(26px) saturate(190%);
            -webkit-backdrop-filter: blur(26px) saturate(190%);
            border: 1px solid var(--lg-border);
            border-radius: 16px;
            box-shadow: var(--lg-shadow);
            padding: 6px;
        }
        .dropdown-menu.glass-dropdown .dropdown-item {
            border-radius: 10px;
            color: var(--lg-text);
            padding: 8px 12px;
            font-size: 0.88rem;
        }
        .dropdown-menu.glass-dropdown .dropdown-item:hover {
            background: var(--lg-row-hover);
        }

        /* Login Page */
        .login-viewport {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-glass-card {
            width: 100%;
            max-width: 400px;
            padding: 36px 30px;
        }
        .login-brand { text-align: center; margin-bottom: 26px; }
        .brand-orb {
            width: 64px; height: 64px;
            margin: 0 auto 14px;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; color: #fff;
            background: linear-gradient(135deg, var(--lg-accent), var(--lg-accent-2));
            box-shadow: 0 12px 28px rgba(37, 99, 235, 0.35);
        }
        .login-title { font-size: 1.45rem; font-weight: 700; margin: 0; }
        .login-subtitle { font-size: 0.88rem; color: var(--lg-text-muted); margin-top: 4px; }
        .glass-label { font-size: 0.84rem; font-weight: 600; color: var(--lg-text-muted); }
        .glass-input-group { position: relative; }
        .glass-input-group .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--lg-text-muted); z-index: 5;
        }
        .glass-input-group .glass-input { padding-left: 40px; height: 44px; }
        .login-footer { text-align: center; margin-top: 22px; font-size: 0.78rem; color: var(--lg-text-muted); }

        /* Dropzone & Tabs */
        .glass-tabs .nav-link {
            border-radius: 12px;
            color: var(--lg-text);
            font-weight: 500;
            padding: 8px 16px;
        }
        .glass-tabs .nav-link.active {
            background: linear-gradient(135deg, var(--lg-accent), var(--lg-accent-2));
            color: #fff;
        }
        .glass-dropzone {
            background: var(--lg-glass-subtle) !important;
            border: 2px dashed var(--lg-border) !important;
            border-radius: 18px !important;
            min-height: 220px;
            display: flex; align-items: center; justify-content: center;
        }
        .dz-icon-wrap {
            width: 56px; height: 56px; margin: 0 auto 12px;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            background: var(--lg-glass-strong); font-size: 24px; color: var(--lg-accent);
        }

        /* Messages / Alerts */
        .message {
            padding: 10px 16px;
            border-radius: 14px;
            margin-bottom: 16px;
            backdrop-filter: blur(16px);
            border: 1px solid var(--lg-border);
            font-size: 0.9rem;
        }
        .message.ok { background: rgba(16, 185, 129, 0.16); border-color: rgba(16, 185, 129, 0.45); color: #10b981; }
        .message.error { background: rgba(239, 68, 68, 0.16); border-color: rgba(239, 68, 68, 0.45); color: #ef4444; }
        .message.alert { background: rgba(245, 158, 11, 0.16); border-color: rgba(245, 158, 11, 0.45); color: #f59e0b; }

        /* Viewer & Editor */
        .preview-img { max-width: 100%; max-height: 75vh; cursor: zoom-in; }
        input#preview-img-zoomCheck { display: none; }
        input#preview-img-zoomCheck:checked ~ label > img { max-width: none; max-height: none; cursor: zoom-out; }
        .preview-video { position: relative; max-width: 100%; height: 0; padding-bottom: 56.25%; }
        .preview-video video { position: absolute; inset: 0; width: 100%; height: 100%; background: #000; }
        .ace-wrapper { position: relative; height: 72vh; border-radius: 14px; overflow: hidden; border: 1px solid var(--lg-border); }
        #editor { position: absolute; inset: 0; }
        pre.with-hljs { padding: 0; overflow: hidden; }
        pre.with-hljs code { max-height: 70vh; overflow: auto; }
        .archive-list { max-height: 460px; overflow-y: auto; font-family: monospace; font-size: 0.88rem; line-height: 1.7; }
        .glass-list .list-group-item { background: var(--lg-glass-subtle); border-color: var(--lg-border-soft); color: var(--lg-text); }

        /* Snackbar */
        #snackbar {
            visibility: hidden; min-width: 260px;
            background: var(--lg-glass-strong);
            backdrop-filter: blur(20px);
            border: 1px solid var(--lg-border);
            color: var(--lg-text);
            text-align: center; border-radius: 14px; padding: 12px 20px;
            position: fixed; z-index: 2000; left: 50%; bottom: 30px; transform: translateX(-50%);
            box-shadow: var(--lg-shadow); font-weight: 500;
        }
        #snackbar.show { visibility: visible; animation: fadein 0.3s, fadeout 0.3s 2.7s; }
        @keyframes fadein { from { bottom: 10px; opacity: 0; } to { bottom: 30px; opacity: 1; } }
        @keyframes fadeout { from { bottom: 30px; opacity: 1; } to { bottom: 10px; opacity: 0; } }

        /* Utilities */
        .hidden { display: none !important; }
        .dataTables_filter { display: none; }
        .c-preview-img { max-width: 260px; border-radius: 10px; }
        ul#search-wrapper { padding-left: 0; margin-bottom: 0; max-height: 360px; overflow-y: auto; }
        ul#search-wrapper li { list-style: none; padding: 8px 12px; border-bottom: 1px solid var(--lg-border-soft); border-radius: 8px; }
        ul#search-wrapper li:hover { background: var(--lg-row-hover); }

        .lds-facebook { display: none; position: relative; width: 48px; height: 48px; }
        .lds-facebook.show-me { display: inline-block; }
        .lds-facebook div { display: inline-block; position: absolute; left: 6px; width: 10px; background: var(--lg-accent); animation: lds-facebook 1.2s cubic-bezier(0, .5, .5, 1) infinite; }
        .lds-facebook div:nth-child(1) { left: 4px; animation-delay: -.24s; }
        .lds-facebook div:nth-child(2) { left: 19px; animation-delay: -.12s; }
        .lds-facebook div:nth-child(3) { left: 34px; animation-delay: 0s; }
        @keyframes lds-facebook { 0% { top: 6px; height: 36px; } 50%, 100% { top: 14px; height: 20px; } }
    </style>
    <?php
}

function fm_show_nav_path($path)
{
    global $sticky_navbar, $editFile;
    $isSticky = $sticky_navbar ? 'fixed-top' : '';
    $path = fm_clean_path($path);
    $root_crumb = "<a href='?p=' title='" . fm_enc(FM_ROOT_PATH) . "'><i class='fa fa-home'></i></a>";
    $sep = '<i class="bread-crumb">/</i>';
    if ($path != '') {
        $exploded = explode('/', $path);
        $array = array();
        $parent = '';
        foreach ($exploded as $seg) {
            $parent = trim($parent . '/' . $seg, '/');
            $array[] = "<a href='?p=" . urlencode($parent) . "'>" . fm_enc(fm_convert_win($seg)) . "</a>";
        }
        $root_crumb .= $sep . implode($sep, $array);
    }
?>
    <header class="glass-nav-wrap <?php echo $isSticky; ?>">
        <nav class="navbar navbar-expand-lg glass-navbar">
            <div class="container-fluid px-1 gap-2">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <a class="brand-pill" href="?p=">
                        <span class="brand-icon"><i class="fa fa-folder-open-o"></i></span>
                        <span class="d-none d-sm-inline"><?php echo lng('AppTitle') ?></span>
                    </a>
                    <div class="glass-breadcrumb">
                        <?php echo $root_crumb . $editFile; ?>
                    </div>
                </div>

                <button class="navbar-toggler glass-btn btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <i class="fa fa-bars"></i>
                </button>

                <div class="collapse navbar-collapse justify-content-end mt-2 mt-lg-0" id="navbarSupportedContent">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="input-group input-group-sm" style="width: 230px;">
                            <span class="input-group-text glass-addon"><i class="fa fa-search"></i></span>
                            <input type="text" class="form-control glass-input" style="border-radius:0 !important;" placeholder="<?php echo lng('Search') ?>..." id="search-addon">
                            <button class="btn glass-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" title="<?php echo lng('Advanced Search') ?>"></button>
                            <div class="dropdown-menu dropdown-menu-end glass-dropdown">
                                <a class="dropdown-item" href="<?php echo $path ? $path : '.'; ?>" id="js-search-modal" data-bs-toggle="modal" data-bs-target="#searchModal">
                                    <i class="fa fa-search-plus me-2"></i><?php echo lng('Advanced Search') ?>
                                </a>
                            </div>
                        </div>

                        <?php if (!FM_READONLY): ?>
                            <a class="btn btn-sm glass-btn-primary" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;upload"><i class="fa fa-cloud-upload me-1"></i> <?php echo lng('Upload') ?></a>
                            <a class="btn btn-sm glass-btn" href="#createNewItem" data-bs-toggle="modal" data-bs-target="#createNewItem"><i class="fa fa-plus me-1"></i> <?php echo lng('NewItem') ?></a>
                        <?php endif; ?>

                        <?php if (FM_USE_AUTH): ?>
                            <div class="dropdown">
                                <a class="btn btn-sm glass-btn dropdown-toggle" id="navbarDropdownMenuLink-5" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-user-circle"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end glass-dropdown">
                                    <?php if (!FM_READONLY): ?>
                                        <a class="dropdown-item" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;settings=1"><i class="fa fa-cog me-2"></i> <?php echo lng('Settings') ?></a>
                                    <?php endif; ?>
                                    <a class="dropdown-item" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;help=2"><i class="fa fa-question-circle me-2"></i> <?php echo lng('Help') ?></a>
                                    <div class="dropdown-divider opacity-25"></div>
                                    <a class="dropdown-item text-danger" href="?logout=1"><i class="fa fa-sign-out me-2"></i> <?php echo lng('Logout') ?></a>
                                </div>
                            </div>
                        <?php elseif (!FM_READONLY): ?>
                            <a class="btn btn-sm glass-btn" href="?p=<?php echo urlencode(FM_PATH) ?>&amp;settings=1" title="<?php echo lng('Settings') ?>"><i class="fa fa-cog"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>
<?php
}

function fm_show_message()
{
    if (isset($_SESSION[FM_SESSION_ID]['message'])) {
        $class = isset($_SESSION[FM_SESSION_ID]['status']) ? $_SESSION[FM_SESSION_ID]['status'] : 'ok';
        echo '<div class="message ' . $class . '">' . $_SESSION[FM_SESSION_ID]['message'] . '</div>';
        unset($_SESSION[FM_SESSION_ID]['message']);
        unset($_SESSION[FM_SESSION_ID]['status']);
    }
}

function fm_show_header_login()
{
    header("Content-Type: text/html; charset=utf-8");
    header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
    header("Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0");
    header("Pragma: no-cache");
    global $favicon_path;
?>
    <!DOCTYPE html>
    <html lang="en" data-bs-theme="<?php echo (FM_THEME == "dark") ? 'dark' : 'light' ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <?php if ($favicon_path) echo '<link rel="icon" href="' . fm_enc($favicon_path) . '" type="image/png">'; ?>
        <title><?php echo fm_enc(APP_TITLE) ?> | Login</title>
        <?php print_external('pre-jsdelivr'); ?>
        <?php print_external('css-bootstrap'); ?>
        <?php print_external('css-font-awesome'); ?>
        <?php fm_liquid_glass_css(); ?>
    </head>
    <body class="<?php echo (FM_THEME == "dark") ? 'theme-dark' : ''; ?>">
        <div class="ambient-bg"><div class="ambient-orb orb-1"></div><div class="ambient-orb orb-2"></div><div class="ambient-orb orb-3"></div></div>
<?php
}

function fm_show_footer_login()
{
    print_external('js-jquery');
    print_external('js-bootstrap');
    echo '</body></html>';
}

function fm_show_header()
{
    header("Content-Type: text/html; charset=utf-8");
    header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
    header("Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0");
    header("Pragma: no-cache");
    global $sticky_navbar, $favicon_path;
    $isStickyNavBar = $sticky_navbar ? 'navbar-fixed' : 'navbar-normal';
?>
    <!DOCTYPE html>
    <html data-bs-theme="<?php echo FM_THEME; ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <?php if ($favicon_path) echo '<link rel="icon" href="' . fm_enc($favicon_path) . '" type="image/png">'; ?>
        <title><?php echo fm_enc(APP_TITLE) ?> | <?php echo isset($_GET['view']) ? fm_enc($_GET['view']) : (isset($_GET['edit']) ? fm_enc($_GET['edit']) : 'Files'); ?></title>
        <?php print_external('pre-jsdelivr'); ?>
        <?php print_external('pre-cloudflare'); ?>
        <?php print_external('css-bootstrap'); ?>
        <?php print_external('css-font-awesome'); ?>
        <?php if (FM_USE_HIGHLIGHTJS && isset($_GET['view'])) print_external('css-highlightjs'); ?>
        <?php fm_liquid_glass_css(); ?>
        <script>window.csrf = '<?php echo $_SESSION['token']; ?>';</script>
    </head>
    <body class="<?php echo (FM_THEME == "dark") ? 'theme-dark' : ''; ?> <?php echo $isStickyNavBar; ?>">
        <div class="ambient-bg"><div class="ambient-orb orb-1"></div><div class="ambient-orb orb-2"></div><div class="ambient-orb orb-3"></div></div>
        <div id="wrapper">

            <!-- New Item Modal -->
            <div class="modal fade" id="createNewItem" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form class="modal-content glass-modal" method="post">
                        <div class="modal-header border-0">
                            <h5 class="modal-title"><i class="fa fa-plus-circle me-2"></i><?php echo lng('CreateNewItem') ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small text-muted"><?php echo lng('ItemType') ?></label>
                            <div class="d-flex gap-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="newfile" id="customRadioInline1" value="file">
                                    <label class="form-check-label" for="customRadioInline1"><?php echo lng('File') ?></label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="newfile" id="customRadioInline2" value="folder" checked>
                                    <label class="form-check-label" for="customRadioInline2"><?php echo lng('Folder') ?></label>
                                </div>
                            </div>
                            <label for="newfilename" class="form-label small text-muted"><?php echo lng('ItemName') ?></label>
                            <input type="text" name="newfilename" id="newfilename" class="form-control glass-input" placeholder="<?php echo lng('Enter here...') ?>" required>
                        </div>
                        <div class="modal-footer border-0">
                            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                            <button type="button" class="btn glass-btn" data-bs-dismiss="modal"><?php echo lng('Cancel') ?></button>
                            <button type="submit" class="btn glass-btn-primary"><?php echo lng('CreateNow') ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Advanced Search Modal -->
            <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content glass-modal">
                        <div class="modal-header border-0">
                            <div class="input-group">
                                <input type="text" class="form-control glass-input" placeholder="<?php echo lng('Search') ?> <?php echo lng('a files') ?>..." id="advanced-search" autofocus required>
                                <button class="btn glass-btn-primary ms-2" id="search-addon3" type="button"><i class="fa fa-search"></i></button>
                            </div>
                            <button type="button" class="btn-close ms-2" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body pt-0">
                            <div class="lds-facebook"><div></div><div></div><div></div></div>
                            <ul id="search-wrapper">
                                <p class="text-muted small m-2"><?php echo lng('Search file in folder and subfolders...') ?></p>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rename Modal -->
            <div class="modal fade" data-bs-backdrop="static" tabindex="-1" id="renameDialog">
                <div class="modal-dialog modal-dialog-centered">
                    <form class="modal-content glass-modal" method="post" autocomplete="off">
                        <div class="modal-body p-4 text-center">
                            <h5 class="mb-3"><?php echo lng('Are you sure want to rename?') ?></h5>
                            <input type="text" name="rename_to" id="js-rename-to" class="form-control glass-input" placeholder="<?php echo lng('Enter new file name') ?>" required>
                            <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                            <input type="hidden" name="rename_from" id="js-rename-from">
                        </div>
                        <div class="modal-footer border-0 justify-content-center gap-2 pb-4">
                            <button type="button" class="btn glass-btn px-4" data-bs-dismiss="modal"><?php echo lng('Cancel') ?></button>
                            <button type="submit" class="btn glass-btn-primary px-4"><?php echo lng('Okay') ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Confirm Modal Template -->
            <script type="text/html" id="js-tpl-confirm">
                <div class="modal fade confirmDialog" data-bs-backdrop="static" tabindex="-1" id="confirmDialog-<%this.id%>">
                    <div class="modal-dialog modal-dialog-centered">
                        <form class="modal-content glass-modal" method="post" autocomplete="off" action="<%this.action%>">
                            <div class="modal-body p-4 text-center">
                                <h5 class="mb-2"><?php echo lng('Are you sure want to') ?> <%this.title%>?</h5>
                                <p class="text-muted mb-0"><%this.content%></p>
                            </div>
                            <div class="modal-footer border-0 justify-content-center gap-2 pb-4">
                                <button type="button" class="btn glass-btn px-4" data-bs-dismiss="modal"><?php echo lng('Cancel') ?></button>
                                <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
                                <button type="submit" class="btn glass-btn-primary px-4" data-bs-dismiss="modal"><?php echo lng('Okay') ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </script>
<?php
}

function fm_show_footer()
{
    global $ext_language;
?>
        </div>
        <?php print_external('js-jquery'); ?>
        <?php print_external('js-bootstrap'); ?>
        <?php print_external('js-jquery-datatables'); ?>
        <?php if (FM_USE_HIGHLIGHTJS && isset($_GET['view'])): ?>
            <?php print_external('js-highlightjs'); ?>
            <script>hljs.highlightAll();</script>
        <?php endif; ?>
        <script>
            function template(html, options) {
                var re = /<\%([^\%>]+)?\%>/g, reExp = /(^( )?(if|for|else|switch|case|break|{|}))(.*)?/g, code = 'var r=[];\n', cursor = 0, match;
                var add = function(line, js) {
                    js ? (code += line.match(reExp) ? line + '\n' : 'r.push(' + line + ');\n') : (code += line != '' ? 'r.push("' + line.replace(/"/g, '\\"') + '");\n' : '');
                    return add;
                }
                while (match = re.exec(html)) {
                    add(html.slice(cursor, match.index))(match[1], !0);
                    cursor = match.index + match[0].length;
                }
                add(html.substr(cursor, html.length - cursor));
                code += 'return r.join("");';
                return new Function(code.replace(/[\r\t\n]/g, '')).apply(options);
            }

            function rename(e, t) {
                if (t) {
                    $("#js-rename-from").val(t);
                    $("#js-rename-to").val(t);
                    $("#renameDialog").modal('show');
                }
            }

            function change_checkboxes(e, t) {
                for (var n = e.length - 1; n >= 0; n--) e[n].checked = "boolean" == typeof t ? t : !e[n].checked;
            }
            function get_checkboxes() {
                for (var e = document.getElementsByName("file[]"), t = [], n = e.length - 1; n >= 0; n--)(e[n].type = "checkbox") && t.push(e[n]);
                return t;
            }
            function select_all() { change_checkboxes(get_checkboxes(), !0); }
            function unselect_all() { change_checkboxes(get_checkboxes(), !1); }
            function invert_all() { change_checkboxes(get_checkboxes()); }
            function checkbox_toggle() {
                var master = document.getElementById("js-select-all-items");
                change_checkboxes(get_checkboxes(), master.checked);
            }

            function backup(e, t) {
                var n = new XMLHttpRequest, a = "path=" + e + "&file=" + t + "&token=" + window.csrf + "&type=backup&ajax=true";
                n.open("POST", "", !0);
                n.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                n.onreadystatechange = function() { if (4 == n.readyState && 200 == n.status) toast(n.responseText); };
                n.send(a);
                return !1;
            }

            function toast(txt) {
                var x = document.getElementById("snackbar");
                x.innerHTML = txt;
                x.className = "show";
                setTimeout(function() { x.className = x.className.replace("show", ""); }, 3000);
            }

            function edit_save(e, t) {
                var n = "ace" == t ? editor.getSession().getValue() : document.getElementById("normal-editor").value;
                if (typeof n !== 'undefined' && n !== null) {
                    $.ajax({
                        type: "POST",
                        url: window.location,
                        data: JSON.stringify({ ajax: true, content: n, type: 'save', token: window.csrf }),
                        contentType: "application/json; charset=utf-8",
                        success: function() {
                            toast("<?php echo lng("Saved Successfully"); ?>");
                            window.onbeforeunload = function() { return; };
                        },
                        error: function(mes) { toast(mes.responseText || "<?php echo lng("Error: try again"); ?>"); }
                    });
                }
            }

            function show_new_pwd() { $(".js-new-pwd").toggleClass('hidden'); }

            function save_settings($this) {
                let form = $($this);
                $.ajax({
                    type: form.attr('method'), url: form.attr('action'),
                    data: form.serialize() + "&token=" + window.csrf + "&ajax=true",
                    success: function(data) { if (data) window.location.reload(); }
                });
                return false;
            }

            function new_password_hash($this) {
                let form = $($this), $pwd = $("#js-pwd-result");
                $pwd.val('');
                $.ajax({
                    type: form.attr('method'), url: form.attr('action'),
                    data: form.serialize() + "&token=" + window.csrf + "&ajax=true",
                    success: function(data) { if (data) $pwd.val(data); }
                });
                return false;
            }

            function upload_from_url($this) {
                let form = $($this), resultWrapper = $("div#js-url-upload__list");
                $.ajax({
                    type: form.attr('method'), url: form.attr('action'),
                    data: form.serialize() + "&token=" + window.csrf + "&ajax=true",
                    beforeSend: function() {
                        form.find("input[name=uploadurl]").attr("disabled", "disabled");
                        form.find("button").hide();
                        form.find(".lds-facebook").addClass('show-me');
                    },
                    success: function(data) {
                        if (data) {
                            data = JSON.parse(data);
                            if (data.done) {
                                resultWrapper.append('<div class="message ok"><?php echo lng("Uploaded Successful"); ?>: ' + data.done.name + '</div>');
                                form.find("input[name=uploadurl]").val('');
                            } else if (data['fail']) {
                                resultWrapper.append('<div class="message error"><?php echo lng("Error"); ?>: ' + data.fail.message + '</div>');
                            }
                            form.find("input[name=uploadurl]").removeAttr("disabled");
                            form.find("button").show();
                            form.find(".lds-facebook").removeClass('show-me');
                        }
                    },
                    error: function() {
                        form.find("input[name=uploadurl]").removeAttr("disabled");
                        form.find("button").show();
                        form.find(".lds-facebook").removeClass('show-me');
                    }
                });
                return false;
            }

            function search_template(data) {
                var response = "";
                $.each(data, function(key, val) {
                    response += `<li><a href="?p=${encodeURIComponent(val.path)}&view=${encodeURIComponent(val.name)}"><i class="fa fa-file-o me-2"></i>${val.path}/${val.name}</a></li>`;
                });
                return response;
            }

            function fm_search() {
                var searchTxt = $("input#advanced-search").val(), searchWrapper = $("ul#search-wrapper"), path = $("#js-search-modal").attr("href"), $loader = $("div.lds-facebook");
                if (!!searchTxt && searchTxt.length > 2 && path) {
                    $.ajax({
                        type: "POST", url: window.location,
                        data: { ajax: true, content: searchTxt, path: path, type: 'search', token: window.csrf },
                        beforeSend: function() { searchWrapper.html(''); $loader.addClass('show-me'); },
                        success: function(data) {
                            $loader.removeClass('show-me');
                            data = JSON.parse(data);
                            searchWrapper.html((data && data.length) ? search_template(data) : '<p class="m-2 text-muted"><?php echo lng("No result found!"); ?></p>');
                        },
                        error: function() { $loader.removeClass('show-me'); searchWrapper.html('<p class="m-2 text-danger"><?php echo lng("ERROR: Try again later!"); ?></p>'); }
                    });
                } else {
                    searchWrapper.html('<p class="m-2 text-warning"><?php echo lng("OOPS: minimum 3 characters required!"); ?></p>');
                }
            }

            function confirmDialog(e, id = 0, title = "Action", content = "", action = null) {
                e.preventDefault();
                const tplObj = { id, title, content: decodeURIComponent(content.replace(/\+/g, ' ')), action };
                let tpl = $("#js-tpl-confirm").html();
                $(".modal.confirmDialog").remove();
                $('#wrapper').append(template(tpl, tplObj));
                $("#confirmDialog-" + tplObj.id).modal('show');
                return false;
            }

            !function(s) {
                s.previewImage = function(e) {
                    var o = s(document), t = ".previewImage",
                        a = s.extend({ xOffset: 20, yOffset: -20, fadeIn: "fast", css: { padding: "6px", border: "1px solid rgba(255,255,255,0.4)", "background-color": "rgba(255,255,255,0.75)", "backdrop-filter": "blur(12px)", "border-radius": "14px" }, eventSelector: "[data-preview-image]", dataKey: "previewImage", overlayId: "preview-image-plugin-overlay" }, e);
                    return o.off(t), o.on("mouseover" + t, a.eventSelector, function(e) {
                        s("p#" + a.overlayId).remove();
                        var o = s("<p>").attr("id", a.overlayId).css("position", "absolute").css("display", "none").css("z-index", "3000").append(s('<img class="c-preview-img">').attr("src", s(this).data(a.dataKey)));
                        a.css && o.css(a.css), s("body").append(o), o.css("top", e.pageY + a.yOffset + "px").css("left", e.pageX + a.xOffset + "px").fadeIn(a.fadeIn);
                    }), o.on("mouseout" + t, a.eventSelector, function() { s("#" + a.overlayId).remove(); })
                    .on("mousemove" + t, a.eventSelector, function(e) { s("#" + a.overlayId).css("top", e.pageY + a.yOffset + "px").css("left", e.pageX + a.xOffset + "px"); }), this;
                }, s.previewImage();
            }(jQuery);

            $(document).ready(function() {
                var $table = $('#main-table'), tableLng = $table.find('th').length,
                    _targets = (tableLng && tableLng == 7) ? [0, 4, 5, 6] : tableLng == 5 ? [0, 4] : [3];
                if ($table.length) {
                    var mainTable = $table.DataTable({
                        paging: false, info: false, order: [],
                        columnDefs: [{ targets: _targets, orderable: false }]
                    });
                    $('#search-addon').on('keyup', function() { mainTable.search(this.value).draw(); });
                }
                $("input#advanced-search").on('keyup', function(e) { if (e.keyCode === 13) fm_search(); });
                $('#search-addon3').on('click', function() { fm_search(); });
                $(".fm-upload-wrapper .card-header-tabs").on("click", 'a', function(e) {
                    e.preventDefault();
                    let target = $(this).data('target');
                    $(".fm-upload-wrapper .card-header-tabs a").removeClass('active');
                    $(this).addClass('active');
                    $(".fm-upload-wrapper .card-tabs-container").addClass('hidden');
                    $(target).removeClass('hidden');
                });
            });
        </script>

        <?php if (isset($_GET['edit']) && isset($_GET['env']) && FM_EDIT_FILE && !FM_READONLY):
            $ext = pathinfo($_GET["edit"], PATHINFO_EXTENSION);
            $ext = isset($ext_language[$ext]) ? $ext_language[$ext] : $ext;
        ?>
            <?php print_external('js-ace'); ?>
            <script>
                var editor = ace.edit("editor");
                editor.getSession().setMode({ path: "ace/mode/<?php echo $ext; ?>", inline: true });
                editor.setTheme("ace/theme/<?php echo ACE_THEME; ?>");
                editor.setShowPrintMargin(false);
                function ace_commend(cmd) { editor.commands.exec(cmd, editor); }
                editor.commands.addCommands([{
                    name: 'save', bindKey: { win: 'Ctrl-S', mac: 'Command-S' },
                    exec: function() { edit_save(this, 'ace'); }
                }]);

                function renderThemeMode() {
                    var $modeEl = $("select#js-ace-mode"), $themeEl = $("select#js-ace-theme"), $fontSizeEl = $("select#js-ace-fontSize"),
                        optionNode = function(type, arr) {
                            var out = "";
                            $.each(arr, function(i, val) { out += "<option value='" + type + i + "'>" + val + "</option>"; });
                            return out;
                        },
                        _data = {
                            "aceTheme": {
                                "bright": { "chrome": "Chrome", "clouds": "Clouds", "crimson_editor": "Crimson Editor", "dawn": "Dawn", "dreamweaver": "Dreamweaver", "eclipse": "Eclipse", "github": "GitHub", "solarized_light": "Solarized Light", "textmate": "TextMate", "tomorrow": "Tomorrow", "xcode": "XCode" },
                                "dark": { "ambiance": "Ambiance", "dracula": "Dracula", "cobalt": "Cobalt", "gruvbox": "Gruvbox", "monokai": "Monokai", "solarized_dark": "Solarized Dark", "terminal": "Terminal", "tomorrow_night": "Tomorrow Night", "tomorrow_night_blue": "Tomorrow Night Blue", "twilight": "Twilight", "vibrant_ink": "Vibrant Ink" }
                            },
                            "aceMode": {
                                "javascript": "JavaScript", "php": "PHP", "html": "HTML", "css": "CSS", "json": "JSON", "python": "Python",
                                "c_cpp": "C / C++", "csharp": "C#", "golang": "Go", "rust": "Rust", "java": "Java", "sql": "SQL",
                                "markdown": "Markdown", "yaml": "YAML", "xml": "XML", "sh": "Shell", "typescript": "TypeScript", "text": "Plain Text"
                            },
                            "fontSize": { 10: 10, 11: 11, 12: 12, 13: 13, 14: 14, 15: 15, 16: 16, 18: 18, 20: 20, 22: 22, 24: 24 }
                        };
                    $modeEl.html(optionNode("ace/mode/", _data.aceMode));
                    $themeEl.html("<optgroup label='Bright'>" + optionNode("ace/theme/", _data.aceTheme.bright) + "</optgroup><optgroup label='Dark'>" + optionNode("ace/theme/", _data.aceTheme.dark) + "</optgroup>");
                    $fontSizeEl.html(optionNode("", _data.fontSize));
                    $modeEl.val(editor.getSession().$modeId);
                    $themeEl.val(editor.getTheme());
                    editor.setFontSize(<?php echo (int)ACE_FONTSIZE; ?>);
                    $fontSizeEl.val(<?php echo (int)ACE_FONTSIZE; ?>);
                }

                $(function() {
                    renderThemeMode();
                    $(".js-ace-toolbar").on("click", 'button', function(e) {
                        e.preventDefault();
                        let cmdValue = $(this).attr("data-cmd"), editorOption = $(this).attr("data-option");
                        if (cmdValue && cmdValue != "none") ace_commend(cmdValue);
                        else if (editorOption == "fullscreen") {
                            editor.container.requestFullscreen && editor.container.requestFullscreen();
                        } else if (editorOption == "wrap") {
                            editor.getSession().setUseWrapMode(!editor.getSession().getUseWrapMode());
                        }
                    });
                    $("select#js-ace-mode, select#js-ace-theme, select#js-ace-fontSize").on("change", function() {
                        let v = $(this).val(), t = $(this).attr("data-type");
                        if (t == "mode") editor.getSession().setMode(v);
                        else if (t == "theme") editor.setTheme(v);
                        else if (t == "fontSize") editor.setFontSize(parseInt(v));
                    });
                });
            </script>
        <?php endif; ?>
        <div id="snackbar"></div>
    </body>
    </html>
<?php
}

function lng($txt)
{
    global $lang;
    $tr['en'] = [
        'AppName' => 'Glass File Manager', 'AppTitle' => 'File Manager', 'Login' => 'Sign in',
        'Username' => 'Username', 'Password' => 'Password', 'Logout' => 'Sign Out',
        'Move' => 'Move', 'Copy' => 'Copy', 'Save' => 'Save', 'SelectAll' => 'Select all',
        'UnSelectAll' => 'Unselect all', 'File' => 'File', 'Back' => 'Back', 'Size' => 'Size',
        'Perms' => 'Perms', 'Modified' => 'Modified', 'Owner' => 'Owner', 'Search' => 'Search',
        'NewItem' => 'New Item', 'Folder' => 'Folder', 'Delete' => 'Delete', 'Rename' => 'Rename',
        'CopyTo' => 'Copy to', 'DirectLink' => 'Direct link', 'UploadingFiles' => 'Upload Files',
        'ChangePermissions' => 'Change Permissions', 'Copying' => 'Copying', 'CreateNewItem' => 'Create New Item',
        'Name' => 'Name', 'AdvancedEditor' => 'Advanced Editor', 'Actions' => 'Actions',
        'Folder is empty' => 'Folder is empty', 'Upload' => 'Upload', 'Cancel' => 'Cancel',
        'InvertSelection' => 'Invert Selection', 'DestinationFolder' => 'Destination Folder',
        'ItemType' => 'Item Type', 'ItemName' => 'Item Name', 'CreateNow' => 'Create Now',
        'Download' => 'Download', 'Open' => 'Open', 'UnZip' => 'UnZip', 'UnZipToFolder' => 'UnZip to folder',
        'Edit' => 'Edit', 'NormalEditor' => 'Normal Editor', 'BackUp' => 'Back Up',
        'SourceFolder' => 'Source Folder', 'Files' => 'Files', 'Change' => 'Change',
        'Settings' => 'Settings', 'Language' => 'Language', 'ErrorReporting' => 'Error Reporting',
        'ShowHiddenFiles' => 'Show Hidden Files', 'Help' => 'Help', 'Created' => 'Created',
        'Help Documents' => 'Help Documents', 'Report Issue' => 'Report Issue', 'Generate' => 'Generate',
        'FullSize' => 'Full Size', 'HideColumns' => 'Hide Perms/Owner columns',
        'You are logged in' => 'You are logged in', 'Nothing selected' => 'Nothing selected',
        'Paths must be not equal' => 'Paths must be not equal', 'Renamed from' => 'Renamed from',
        'Archive not unpacked' => 'Archive not unpacked', 'Deleted' => 'Deleted',
        'Archive not created' => 'Archive not created', 'Copied from' => 'Copied from',
        'Permissions changed' => 'Permissions changed', 'to' => 'to', 'Saved Successfully' => 'Saved Successfully',
        'not found!' => 'not found!', 'File Saved Successfully' => 'File Saved Successfully',
        'Archive' => 'Archive', 'Permissions not changed' => 'Permissions not changed',
        'Select folder' => 'Select folder', 'Source path not defined' => 'Source path not defined',
        'already exists' => 'already exists', 'Error while moving from' => 'Error while moving from',
        'Create archive?' => 'Create archive?', 'Invalid file or folder name' => 'Invalid file or folder name',
        'Archive unpacked' => 'Archive unpacked', 'File extension is not allowed' => 'File extension is not allowed',
        'Root path' => 'Root path', 'Error while renaming from' => 'Error while renaming from',
        'File not found' => 'File not found', 'Error while deleting items' => 'Error while deleting items',
        'Moved from' => 'Moved from', 'Generate new password hash' => 'Generate new password hash',
        'Login failed. Invalid username or password' => 'Login failed. Invalid username or password',
        'password_hash not supported, Upgrade PHP version' => 'password_hash not supported, Upgrade PHP version',
        'Advanced Search' => 'Advanced Search', 'Error while copying from' => 'Error while copying from',
        'Invalid characters in file name' => 'Invalid characters in file name',
        'FILE EXTENSION IS NOT SUPPORTED' => 'FILE EXTENSION IS NOT SUPPORTED',
        'Selected files and folder deleted' => 'Selected files and folder deleted',
        'Error while fetching archive info' => 'Error while fetching archive info',
        'Delete selected files and folders?' => 'Delete selected files and folders?',
        'Search file in folder and subfolders...' => 'Search file in folder and subfolders...',
        'Access denied. IP restriction applicable' => 'Access denied. IP restriction applicable',
        'Invalid characters in file or folder name' => 'Invalid characters in file or folder name',
        'Operations with archives are not available' => 'Operations with archives are not available',
        'File or folder with this path already exists' => 'File or folder with this path already exists',
        'Are you sure want to rename?' => 'Are you sure you want to rename?',
        'Are you sure want to' => 'Are you sure want to', 'Date Modified' => 'Date Modified',
        'File size' => 'File size', 'MIME-type' => 'MIME-type', 'a files' => 'files',
        'Cannot open file! Aborting download' => 'Cannot open file! Aborting download',
        'Charset' => 'Charset', 'Compression' => 'Compression', 'dark' => 'dark', 'light' => 'light',
        'ERROR: Try again later!' => 'ERROR: Try again later!', 'Enter here...' => 'Enter here...',
        'Enter new file name' => 'Enter new file name', 'Error' => 'Error',
        'Error while copying items' => 'Error while copying items', 'Error while moving items' => 'Error while moving items',
        'Error: try again' => 'Error: try again', 'Execute' => 'Execute', 'Files in archive' => 'Files in archive',
        'Fullscreen' => 'Fullscreen', 'Group' => 'Group', 'Image size' => 'Image size',
        'Invalid Token.' => 'Invalid Token.', 'No result found!' => 'No result found!',
        'not created' => 'not created', 'not deleted' => 'not deleted',
        'OOPS: minimum 3 characters required!' => 'OOPS: minimum 3 characters required!',
        'Okay' => 'Okay', 'Other' => 'Other', 'Read' => 'Read', 'Redo' => 'Redo',
        'Select Document Type' => 'Select Document Type', 'Select Font Size' => 'Select Font Size',
        'Select Mode' => 'Select Mode', 'Select Theme' => 'Select Theme',
        'Selected files and folders copied' => 'Selected files and folders copied',
        'Selected files and folders moved' => 'Selected files and folders moved',
        'Size in archive' => 'Size in archive',
        'Sometimes the save action may not work on the first try, so please attempt it again' => 'Sometimes the save action may not work on the first try, so please attempt it again',
        'Tar' => 'Tar', 'Theme' => 'Theme', 'Total size' => 'Total size',
        'Unable to create destination folder' => 'Unable to create destination folder',
        'Undo' => 'Undo', 'Upload from URL' => 'Upload from URL',
        'Uploaded Successful' => 'Uploaded Successful', 'Word Wrap' => 'Word Wrap',
        'Write' => 'Write', 'Zero byte file! Aborting download' => 'Zero byte file! Aborting download',
        'Zip' => 'Zip', 'Author' => 'Author', 'Mail Us' => 'Mail Us'
    ];

    $i18n = fm_get_translations($tr);
    $tr = $i18n ? $i18n : $tr;
    if (!strlen($lang)) $lang = 'en';
    if (isset($tr[$lang][$txt])) return fm_enc($tr[$lang][$txt]);
    elseif (isset($tr['en'][$txt])) return fm_enc($tr['en'][$txt]);
    return $txt;
}
?>