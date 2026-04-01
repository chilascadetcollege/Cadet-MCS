<?php
/**
 * Staff Login View - Frontend Compatible
 * Used via: [cadet_staff_login] shortcode OR ?staff_login=1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check if rendered inside a shortcode (frontend) or as a standalone page
$is_standalone = ! isset( $cd_is_shortcode ) || ! $cd_is_shortcode;

// Language handling
$lang = isset($_GET['lang']) ? sanitize_text_field($_GET['lang']) : 'en';
$is_ur = ($lang === 'ur');

$texts = [
    'en' => [
        'title' => 'Staff Login',
        'subtitle' => 'Management System',
        'username' => 'Username',
        'password' => 'Password',
        'remember' => 'Remember me',
        'signin' => 'Sign In',
        'signup' => 'Sign Up',
        'signup_desc' => 'Register for a new staff account',
        'full_name' => 'Full Name',
        'email' => 'Email Address',
        'role' => 'Select Role',
        'pending_msg' => 'Your account is pending admin approval.',
        'signup_success' => 'Registration successful! Please wait for admin approval.',
        'forgot_pwd' => 'Forgot Password?',
        'footer' => 'All rights reserved.',
        'return' => 'Return to Website',
        'error' => 'Invalid username or password. Please try again.',
        'error_unauth' => 'You are not authorized to access this dashboard.',
        'placeholder_user' => 'Enter your username',
        'placeholder_pass' => '••••••••',
    ],
    'ur' => [
        'college_name' => 'کیڈٹ کالج اوکاڑہ',
        'title' => 'سٹاف لاگ ان',
        'subtitle' => 'مینجمنٹ سسٹم',
        'username' => 'یوزر آئی ڈی',
        'password' => 'پاس ورڈ',
        'remember' => 'مجھے یاد رکھیں',
        'signin' => 'لاگ ان کریں',
        'signup' => 'سائن اپ کریں',
        'signup_desc' => 'نیا سٹاف اکاؤنٹ بنائیں',
        'full_name' => 'پورا نام',
        'email' => 'ای میل ایڈریس',
        'role' => 'رول منتخب کریں',
        'pending_msg' => 'آپ کا اکاؤنٹ ایڈمن کی منظوری کے لیے زیر التوا ہے۔',
        'signup_success' => 'رجسٹریشن کامیاب! براہ کرم ایڈمن کی منظوری کا انتظار کریں۔',
        'forgot_pwd' => 'پاس ورڈ بھول گئے؟',
        'footer' => 'جملہ حقوق محفوظ ہیں۔',
        'return' => 'ویب سائٹ پر واپس جائیں',
        'error' => 'یوزر آئی ڈی یا پاس ورڈ غلط ہے۔ دوبارہ کوشش کریں۔',
        'error_unauth' => 'آپ کو اس ڈیش بورڈ تک رسائی کی اجازت نہیں ہے۔',
        'placeholder_user' => 'اپنی یوزر آئی ڈی درج کریں',
        'placeholder_pass' => '••••••••',
    ]
];

$t = $texts[$is_ur ? 'ur' : 'en'];
$dir = $is_ur ? 'rtl' : 'ltr';
?>
<?php if ( $is_standalone ) : ?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['title']; ?> – Cadet College Okara</title>
    <link rel='stylesheet' href='<?php echo includes_url( "css/dashicons.min.css" ); ?>' type='text/css' media='all' />
    <!-- Jameel Noori Nastaleeq -->
    <style>
        @font-face {
            font-family: 'Jameel Noori Nastaleeq';
            src: url('https://cdn.jsdelivr.net/gh/nafeeslms/fonts@master/JameelNooriNastaleeq.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }
    </style>
</head>
<body style="margin:0; padding:0; background: radial-gradient(circle at 50% 50%, #1c2541, #060b19); min-height:100vh; display:flex; align-items:center; justify-content:center; font-family: <?php echo $is_ur ? "'Jameel Noori Nastaleeq', sans-serif" : "'Segoe UI', Roboto, sans-serif"; ?>;">
<?php endif; ?>

<style>
/* ===== CD Staff Login Card ===== */
.cd-login-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: <?php echo $is_standalone ? '100vh' : 'auto'; ?>;
    padding: 20px;
    box-sizing: border-box;
    width: 100%;
}

.cd-login-card {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    max-width: 420px;
    width: 100%;
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    overflow: hidden;
    color: white;
}

/* Header */
.cd-login-header {
    background: linear-gradient(135deg, rgba(0, 103, 56, 0.8) 0%, rgba(0, 75, 40, 0.8) 100%);
    padding: 40px 24px 30px;
    text-align: center;
    position: relative;
}

.cd-login-header img {
    width: 90px;
    height: auto;
    display: block;
    margin: 0 auto 15px;
    filter: drop-shadow(0 4px 10px rgba(0,0,0,0.5));
}
.cd-login-header h1 {
    color: #fff;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 5px;
}
.cd-login-header p {
    color: #FFC107;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin: 0;
}

/* Body */
.cd-login-body {
    padding: 35px 30px 25px;
}
.cd-login-body h2 {
    text-align: center;
    color: #fff;
    font-size: 1.25rem;
    margin: 0 0 25px;
}

/* Error */
.cd-error-box {
    background: rgba(239, 68, 68, 0.2);
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #f87171;
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 0.85rem;
    text-align: center;
    margin-bottom: 25px;
}

/* Form */
.cd-field {
    margin-bottom: 20px;
}
.cd-field label {
    display: block;
    font-size: 0.9rem;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 8px;
}
.cd-input-wrap {
    position: relative;
}
.cd-input-wrap .cd-icon {
    position: absolute;
    <?php echo $is_ur ? 'right' : 'left'; ?>: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255, 255, 255, 0.4);
    font-size: 18px;
    width: 20px;
}
.cd-input-wrap input {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 15px 12px <?php echo $is_ur ? '15px' : '42px'; ?>;
    padding-right: <?php echo $is_ur ? '42px' : '15px'; ?>;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.05);
    font-size: 1rem;
    color: #fff;
    outline: none;
    transition: all 0.3s ease;
}
.cd-input-wrap input:focus {
    border-color: #FFC107;
    background: rgba(255, 255, 255, 0.1);
    box-shadow: 0 0 15px rgba(255, 193, 7, 0.2);
}

/* Remember */
.cd-remember {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
}
.cd-remember input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #FBB03B;
    cursor: pointer;
}
.cd-remember label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.6);
    cursor: pointer;
    margin: 0;
}

/* Submit Button */
.cd-submit-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    background: linear-gradient(135deg, #FFC107 0%, #E6AF06 100%);
    color: #060b19;
    font-size: 1rem;
    font-weight: 700;
    padding: 14px 20px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 10px 20px rgba(230, 175, 6, 0.3);
}
.cd-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 25px rgba(230, 175, 6, 0.4);
}

/* Lang Toggle */
.cd-lang-toggle {
    text-align: center;
    margin-bottom: 20px;
}
.cd-lang-toggle a {
    color: #FFC107;
    text-decoration: none;
    font-size: 0.85rem;
    padding: 5px 15px;
    border: 1px solid rgba(255, 193, 7, 0.3);
    border-radius: 20px;
    transition: all 0.2s;
}
.cd-lang-toggle a:hover {
    background: rgba(255, 193, 7, 0.1);
}

/* Footer */
.cd-login-footer {
    background: rgba(0, 0, 0, 0.2);
    padding: 20px;
    text-align: center;
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.4);
}
.cd-login-footer a {
    color: #FFC107;
    text-decoration: none;
}
.cd-toggle-form {
    text-align: center;
    margin-top: 15px;
    font-size: 0.9rem;
}
.cd-toggle-form a {
    color: #FFC107;
    text-decoration: none;
    font-weight: 600;
}
#cd-signup-form { display: none; }
.hidden { display: none !important; }
.cd-success-box {
    background: rgba(16, 185, 129, 0.2);
    border: 1px solid rgba(16, 185, 129, 0.5);
    color: #34d399;
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 0.85rem;
    text-align: center;
    margin-bottom: 25px;
}
.cd-forgot-pwd {
    font-size: 0.85rem;
    text-align: <?php echo $is_ur ? 'left' : 'right'; ?>;
    margin-bottom: 20px;
    display: block;
}
.cd-forgot-pwd a {
    color: #FFC107;
    text-decoration: none;
}
</style>

<div class="cd-login-wrap" dir="<?php echo $dir; ?>">
    <div class="cd-login-card">

        <!-- Header -->
        <div class="cd-login-header">
            <img src="<?php echo esc_url( CD_PLUGIN_URL . 'assets/okara.jpg' ); ?>" alt="Cadet College Okara Monogram">
            <h1><?php echo $is_ur ? $t['college_name'] : 'Cadet College Okara'; ?></h1>
            <p><?php echo $t['subtitle']; ?></p>
        </div>

        <!-- Body -->
        <div class="cd-login-body">
            
            <div class="cd-lang-toggle">
                <a href="<?php echo add_query_arg('lang', $is_ur ? 'en' : 'ur'); ?>">
                    <?php echo $is_ur ? 'Switch to English' : 'اردو میں دیکھیں'; ?>
                </a>
            </div>

            <h2><?php echo $t['title']; ?></h2>

            <?php if ( isset( $_GET['login_error'] ) ) : ?>
                <div class="cd-error-box">
                    <?php 
                        if ( $_GET['login_error'] === 'unauthorized' ) {
                            echo $t['error_unauth'];
                        } elseif ( $_GET['login_error'] === 'pending' ) {
                            echo $t['pending_msg'];
                        } else {
                            echo $t['error']; 
                        }
                    ?>
                </div>
            <?php endif; ?>

            <?php if ( isset( $_GET['signup_error'] ) ) : ?>
                <div class="cd-error-box" style="display:block;">
                    <?php echo esc_html( urldecode( $_GET['signup_error'] ) ); ?>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        document.getElementById('cd-login-form').style.display='none'; 
                        document.getElementById('cd-signup-form').style.display='block';
                    });
                </script>
            <?php endif; ?>

            <?php if ( isset( $_GET['signup_success'] ) ) : ?>
                <div class="cd-success-box">
                    <?php echo $t['signup_success']; ?>
                </div>
            <?php endif; ?>

            <!-- LOGIN FORM -->
            <form id="cd-login-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="cd_custom_login">
                <?php wp_nonce_field( 'cd_custom_login_action', 'cd_login_nonce' ); ?>

                <!-- Username -->
                <div class="cd-field">
                    <label><?php echo $t['username']; ?></label>
                    <div class="cd-input-wrap">
                        <span class="cd-icon dashicons dashicons-admin-users"></span>
                        <input type="text" name="log" required placeholder="<?php echo $t['placeholder_user']; ?>" autocomplete="username">
                    </div>
                </div>

                <!-- Password -->
                <div class="cd-field">
                    <label><?php echo $t['password']; ?></label>
                    <div class="cd-input-wrap">
                        <span class="cd-icon dashicons dashicons-lock"></span>
                        <input type="password" name="pwd" required placeholder="<?php echo $t['placeholder_pass']; ?>" autocomplete="current-password">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="cd-remember">
                    <input type="checkbox" id="cd_rememberme" name="rememberme">
                    <label for="cd_rememberme"><?php echo $t['remember']; ?></label>
                </div>

                <div class="cd-forgot-pwd">
                    <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php echo $t['forgot_pwd']; ?></a>
                </div>

                <!-- Submit -->
                <button type="submit" class="cd-submit-btn">
                    <?php echo $t['signin']; ?>
                    <span class="dashicons dashicons-arrow-<?php echo $is_ur ? 'left' : 'right'; ?>-alt2"></span>
                </button>

                <div class="cd-toggle-form">
                    <a href="#" onclick="document.getElementById('cd-login-form').style.display='none'; document.getElementById('cd-signup-form').style.display='block'; return false;"><?php echo $t['signup'] . ' ' . ($is_ur ? 'کے لیے یہاں کلک کریں' : 'Here'); ?></a>
                </div>
            </form>

            <!-- SIGNUP FORM -->
            <form id="cd-signup-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="cd_custom_signup">
                <input type="hidden" name="redirect_to" value="<?php echo esc_url( (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] ); ?>">
                <?php wp_nonce_field( 'cd_custom_signup_action', 'cd_signup_nonce' ); ?>

                <div class="cd-field">
                    <label><?php echo $t['full_name']; ?> *</label>
                    <div class="cd-input-wrap">
                        <input type="text" name="full_name" required style="padding-<?php echo $is_ur ? 'right' : 'left'; ?>: 15px;">
                    </div>
                </div>

                <div class="cd-field">
                    <label><?php echo $t['email']; ?> *</label>
                    <div class="cd-input-wrap">
                        <input type="email" name="user_email" required style="padding-<?php echo $is_ur ? 'right' : 'left'; ?>: 15px;">
                    </div>
                </div>

                <div class="cd-field">
                    <label><?php echo $is_ur ? 'موبائل نمبر' : 'Phone Number'; ?> *</label>
                    <div class="cd-input-wrap" style="display: flex; background: rgba(255, 255, 255, 0.05); border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.1); overflow: hidden;">
                        <div style="position: relative; border-<?php echo $is_ur ? 'left' : 'right'; ?>: 1px solid rgba(255,255,255,0.1);">
                            <select name="country_code" style="background: transparent; border: none; color: #fff; padding: 12px 10px; padding-right: 25px; outline: none; appearance: none; height: 100%; cursor: pointer;">
                                <option value="+92" style="color:#000;">+92 (PK)</option>
                                <option value="+1" style="color:#000;">+1 (US)</option>
                                <option value="+44" style="color:#000;">+44 (UK)</option>
                                <option value="+971" style="color:#000;">+971 (AE)</option>
                                <option value="+966" style="color:#000;">+966 (SA)</option>
                            </select>
                            <span class="dashicons dashicons-arrow-down-alt2" style="position: absolute; right: 5px; top: 15px; font-size: 14px; pointer-events: none; color: #aaa;"></span>
                        </div>
                        <input type="tel" name="phone_no" required placeholder="300 1234567" style="background: transparent; border: none; flex: 1; padding: 12px 15px; outline: none; color: #fff;">
                    </div>
                </div>

                <div class="cd-field">
                    <label><?php echo $t['username']; ?> *</label>
                    <div class="cd-input-wrap">
                        <input type="text" name="log" required style="padding-<?php echo $is_ur ? 'right' : 'left'; ?>: 15px;">
                    </div>
                </div>

                <div class="cd-field">
                    <label><?php echo $t['password']; ?> *</label>
                    <div class="cd-input-wrap">
                        <input type="password" name="pwd" required minlength="6" style="padding-<?php echo $is_ur ? 'right' : 'left'; ?>: 15px;">
                    </div>
                </div>

                <div class="cd-field">
                    <label><?php echo $t['role']; ?> *</label>
                    <div class="cd-input-wrap">
                        <select name="requested_role" id="cd-signup-role" required style="width:100%; padding:12px 15px; border-radius:12px; background:rgba(255,255,255,0.05); color:#fff; border:1px solid rgba(255,255,255,0.1); appearance:none;">
                            <option value="cd_staff" style="color:#000;">General Staff</option>
                            <option value="cd_house_master" style="color:#000;">House Master</option>
                            <option value="cd_controller_exam" style="color:#000;">Controller of Examination</option>
                            <option value="cd_accountant" style="color:#000;">Accountant</option>
                        </select>
                        <span class="dashicons dashicons-arrow-down-alt2" style="position: absolute; <?php echo $is_ur ? 'left' : 'right'; ?>: 15px; top: 50%; transform: translateY(-50%); pointer-events: none; color: rgba(255,255,255,0.4);"></span>
                    </div>
                </div>

                <div class="cd-field" id="signup-house-wrap" style="display: none;">
                    <label><?php echo $is_ur ? 'ہاؤس منتخب کریں' : 'Select House'; ?> *</label>
                    <div class="cd-input-wrap">
                        <select name="assigned_house" id="cd-signup-house" style="width:100%; padding:12px 15px; border-radius:12px; background:rgba(255,255,255,0.05); color:#fff; border:1px solid rgba(255,255,255,0.1); appearance:none;">
                            <option value="" style="color:#000;">-- Choose House --</option>
                            <option value="Jinnah" style="color:#000;">Jinnah House</option>
                            <option value="Iqbal" style="color:#000;">Iqbal House</option>
                            <option value="Jauhar" style="color:#000;">Jauhar House</option>
                        </select>
                        <span class="dashicons dashicons-arrow-down-alt2" style="position: absolute; <?php echo $is_ur ? 'left' : 'right'; ?>: 15px; top: 50%; transform: translateY(-50%); pointer-events: none; color: rgba(255,255,255,0.4);"></span>
                    </div>
                </div>

                <button type="submit" class="cd-submit-btn" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); color:#fff; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);">
                    <?php echo $t['signup']; ?>
                </button>

                <div class="cd-toggle-form">
                    <a href="#" onclick="document.getElementById('cd-signup-form').style.display='none'; document.getElementById('cd-login-form').style.display='block'; return false;">
                        <?php echo $is_ur ? 'پہلے سے اکاؤنٹ ہے؟ لاگ ان کریں' : 'Already have an account? Sign In'; ?>
                    </a>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="cd-login-footer">
            &copy; <?php echo date('Y'); ?> Cadet College Okara. <?php echo $t['footer']; ?>
            <br><br>
            <a href="<?php echo esc_url( home_url() ); ?>">
                <span class="dashicons dashicons-arrow-<?php echo $is_ur ? 'right' : 'left'; ?>-alt" style="font-size:13px; vertical-align:middle;"></span>
                <?php echo $t['return']; ?>
            </a>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('cd-signup-role');
    const houseWrap = document.getElementById('signup-house-wrap');
    const houseSelect = document.getElementById('cd-signup-house');

    if (roleSelect && houseWrap) {
        roleSelect.addEventListener('change', function() {
            if (this.value === 'cd_house_master') {
                houseWrap.style.display = 'block';
                houseSelect.setAttribute('required', 'required');
            } else {
                houseWrap.style.display = 'none';
                houseSelect.removeAttribute('required');
                houseSelect.value = '';
            }
        });
    }
});
</script>
<?php if ( $is_standalone ) : ?>
</body>
</html>
<?php endif; ?>

