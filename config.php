
<?php
// =====================================
// DATABASE CONNECTION + SESSION
// =====================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Karachi');

$databaseName = getenv('EVACCINE_DB_NAME');
if (!is_string($databaseName) || !preg_match('/^[A-Za-z0-9_]+$/', $databaseName)) {
    $databaseName = 'vaccination_db';
}

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=' . $databaseName . ';charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $ex) {
    die('Database connection failed. Import database.sql and check config.php');
}

// =====================================
// BASE PATH
// =====================================

$root = str_replace(
    '\\',
    '/',
    (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')
);

$dir = str_replace('\\', '/', __DIR__);

$rel = ($root !== '' && stripos($dir, $root) === 0)
    ? substr($dir, strlen($root))
    : '/vaccination-system';

if (!defined('BASE')) {
    define(
        'BASE',
        rtrim(
            implode('/', array_map('rawurlencode', explode('/', $rel))),
            '/'
        )
    );
}

// =====================================
// BASIC HELPER FUNCTIONS
// =====================================

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf')) {
    function csrf() {
        if (empty($_SESSION['t'])) {
            $_SESSION['t'] = bin2hex(random_bytes(16));
        }

        return '<input type="hidden" name="t" value="' . e($_SESSION['t']) . '">';
    }
}

if (!function_exists('csrf_ok')) {
    function csrf_ok() {
        return
            ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' &&
            isset($_POST['t'], $_SESSION['t']) &&
            hash_equals($_SESSION['t'], $_POST['t']);
    }
}

if (!function_exists('require_role')) {
    function require_role($r) {
        if (($_SESSION['role'] ?? '') !== $r) {
            header('Location: ' . BASE . '/login.php');
            exit;
        }
    }
}

if (!function_exists('badge')) {
    function badge($s) {
        return '<span class="b b-' . strtolower(e($s)) . '">' . e($s) . '</span>';
    }
}

if (!function_exists('flash')) {
    function flash($m) {
        $_SESSION['flash'] = $m;
    }
}

// =====================================
// FORM FIELD FUNCTION
// Supports input, dropdown and textarea
// =====================================

if (!function_exists('fld')) {
    function fld(
        $name,
        $label,
        $data = [],
        $type = 'text',
        $options = null,
        $required = false,
        $columnClass = 'col-12 col-md-6'
    ) {
        $value = $data[$name] ?? '';
        $requiredAttr = $required ? 'required' : '';
        $placeholder = null;
        $placeholderLabel = trim(preg_replace('/\s*\*+\s*$/u', '', $label));

        if ($type === 'email' || stripos($name, 'email') !== false) {
            $placeholder = 'name@example.com';
        } elseif ($type === 'tel' || stripos($name, 'phone') !== false) {
            $placeholder = '03XXXXXXXXX';
        } elseif ($type === 'password') {
            $placeholder = 'Enter your password';
        } elseif (in_array($type, ['text', 'int', 'number', 'textarea'], true)) {
            $placeholder = 'Enter ' . strtolower($placeholderLabel);
        }

        $placeholderAttr = $placeholder === null
            ? ''
            : ' placeholder="' . e($placeholder) . '"';

        $html = '<div class="field ' . e($columnClass) . ' mb-3">';

        $html .= '<label for="' . e($name) . '" class="form-label">'
            . e($label) .
            '</label>';

        // TEXTAREA
        if ($type === 'textarea') {
            $html .= '<textarea
                id="' . e($name) . '"
                name="' . e($name) . '"
                class="form-control"
                ' . $requiredAttr . '
                ' . $placeholderAttr . '
                rows="3">'
                . e($value) .
            '</textarea>';

        // DROPDOWN
        } elseif (is_array($options)) {
            $html .= '<select
                id="' . e($name) . '"
                name="' . e($name) . '"
                class="form-select"
                ' . $requiredAttr . '
                >';

            $html .= '<option value="">Select ' . e($label) . '</option>';

            foreach ($options as $option) {
                $selected = ((string)$value === (string)$option)
                    ? 'selected'
                    : '';

                $html .= '<option value="' . e($option) . '" ' . $selected . '>'
                    . e($option) .
                '</option>';
            }

            $html .= '</select>';

        // NORMAL INPUT
        } else {
            $allowedTypes = [
                'text',
                'email',
                'tel',
                'date',
                'time',
                'number',
                'password'
            ];

            $inputType = in_array($type, $allowedTypes, true)
                ? $type
                : 'text';

            $html .= '<input
                id="' . e($name) . '"
                type="' . e($inputType) . '"
                name="' . e($name) . '"
                class="form-control"
                value="' . e($value) . '"
                ' . $placeholderAttr . '
                ' . $requiredAttr . '>';
        }

        $html .= '</div>';

        return $html;
    }
}

// =====================================
// AGE CALCULATOR
// =====================================

if (!function_exists('age')) {
    function age($dob) {
        if (empty($dob)) {
            return 'Age not available';
        }

        try {
            $birth = new DateTime($dob);
            $today = new DateTime();

            if ($birth > $today) {
                return 'Invalid date';
            }

            $diff = $birth->diff($today);

            if ($diff->y > 0) {
                return $diff->y . ' years old';
            }

            if ($diff->m > 0) {
                return $diff->m . ' months old';
            }

            return $diff->d . ' days old';

        } catch (Exception $ex) {
            return 'Age not available';
        }
    }
}

// =====================================
// PHONE VALIDATION
// =====================================

if (!function_exists('valid_phone')) {
    function valid_phone($phone) {
        $phone = preg_replace('/[\s\-+()]/', '', (string)$phone);

        return ctype_digit($phone)
            && strlen($phone) >= 10
            && strlen($phone) <= 15;
    }
}

// =====================================
// AVAILABLE DAYS VALIDATION
// =====================================

if (!function_exists('valid_days')) {
    function valid_days($days) {
        return preg_match(
            '/^[A-Za-z,\-\s]{2,50}$/',
            trim((string)$days)
        ) === 1;
    }
}

// =====================================
// FIELD LENGTH VALIDATION
// =====================================

if (!function_exists('too_long')) {
    function too_long($data) {
        foreach ($data as $key => $value) {
            if ($value !== null && strlen((string)$value) > 1000) {
                return ucfirst(str_replace('_', ' ', $key))
                    . ' is too long.';
            }
        }

        return null;
    }
}

// =====================================
// SHARED LAYOUT
// =====================================

require __DIR__ . '/includes/layout.php';

// =====================================
// CLOSE PAGE
// =====================================

if (!function_exists('page_close')) {
    function page_close($role = '') {

        if ($role) {
            echo '</main></div>';
        } else {
            echo '</div>';
        }

        echo '
        </body>
        </html>';
    }
}
