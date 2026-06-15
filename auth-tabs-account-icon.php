<?php
/**
 * Plugin Name: Auth Tabs & Account Icon + Registrants
 * Description: AJAX login/registration tabs, forgot password, account icon shortcodes + Registrants admin list/edit/export.
 * Version: 1.3
 * Author: Giannis Sifakis
 * Author URI: https://www.linkedin.com/in/giannis-sifakis-03b30b240/
 * Text Domain: auth-tabs-account-icon
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit; // Exit if accessed directly.
}

/**
 * =========================================================
 * FRONTEND: Auth Tabs (Register/Login) + AJAX
 * =========================================================
 */

// Shortcodes & AJAX actions (EN)
add_shortcode('auth_tabs', 'my_auth_tabs_shortcode');
add_action('wp_enqueue_scripts', 'my_auth_tabs_assets');

add_action('wp_ajax_nopriv_my_ajax_register', 'my_ajax_register');
add_action('wp_ajax_my_ajax_register', 'my_ajax_register');

add_action('wp_ajax_nopriv_my_ajax_login', 'my_ajax_login');
add_action('wp_ajax_my_ajax_login', 'my_ajax_login');

add_action('wp_ajax_nopriv_my_ajax_forgot_password', 'my_ajax_forgot_password');
add_action('wp_ajax_my_ajax_forgot_password', 'my_ajax_forgot_password');

function my_auth_tabs_assets() {
  // Make sure jQuery is present BEFORE Select2 and our inline code
  wp_enqueue_script('jquery');

  // Manrope
  wp_enqueue_style(
    'auth-tabs-fonts',
    'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap',
    [],
    null
  );

  // Flag Icons
  wp_enqueue_style(
    'flag-icons',
    'https://cdn.jsdelivr.net/npm/flag-icons@6.6.6/css/flag-icons.min.css',
    [],
    '6.6.6'
  );

  // Select2
  wp_enqueue_style(
    'select2',
    'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css',
    [],
    '4.1.0-rc.0'
  );
  wp_enqueue_script(
    'select2',
    'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',
    ['jquery'],
    '4.1.0-rc.0',
    true
  );

  // Component CSS
  $css = "
  .auth-tabs{max-width:720px;margin:32px auto;font-family:'Manrope',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;font-size:17px;line-height:1.5}
  .auth-tab-buttons{display:flex;gap:8px;margin-bottom:16px;background:#f6f6f8;padding:6px;border-radius:14px}
  .auth-tab-buttons button{flex:1;padding:.7rem 1rem;border:none;background:transparent;cursor:pointer;border-radius:12px;font-weight:600;color:#523760;transition:all .2s ease;position:relative}
  .auth-tab-buttons button:hover{background:#ddcdee22}
  .auth-tab-buttons button.active{background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.06),0 4px 12px rgba(0,0,0,.05);color:#523760}
  .auth-panel{display:none;background:#fff;border:1px solid #eee;border-radius:16px;padding:18px 18px 20px;box-shadow:0 1px 2px rgba(0,0,0,.04)}
  .auth-panel.active{display:block}
  .auth-row{display:flex;gap:20px;flex-wrap:wrap}
  .auth-field{margin-bottom:20px;width:100%}
  .auth-row .auth-field{flex:1 1 220px}
  .auth-field label{display:block;font-size:.92rem;margin:0 0 6px 2px;color:#362544;font-weight:600}
  .auth-field input,.auth-field select{width:100%;padding:.85rem 1rem;border:1px solid #d9d6de;border-radius:5px;background:#fff;transition:border-color .15s ease,box-shadow .15s ease;outline:none;font-size:15px;margin-bottom:10px}
  .auth-field input:focus,.auth-field select:focus{border-color:#523760;box-shadow:0 0 0 3px #ddcdee}
  .auth-actions{margin-top:.5rem}
  .auth-actions button{padding:.7rem 1.1rem;border-radius:12px;border:1px solid transparent;background:#523760;color:#fff;font-weight:700;cursor:pointer;transition:transform .05s ease,box-shadow .2s ease}
  .auth-actions button:hover{box-shadow:0 6px 16px rgba(82,55,96,.25)}
  .auth-actions button:active{transform:translateY(1px)}
  .auth-forgot-wrap{margin-top:14px}
  .auth-forgot-link{background:transparent;border:0;padding:0;color:#523760;font-weight:700;cursor:pointer;font-size:.92rem;text-decoration:underline;text-underline-offset:3px}
  .auth-forgot-link:hover{color:#362544}
  .auth-forgot-form{display:none;margin-top:16px;padding-top:16px;border-top:1px solid #eee}
  .auth-forgot-form.is-open{display:block}
  .auth-forgot-help{margin:0 0 14px;color:#5d5267;font-size:.94rem}
  .auth-forgot-form .auth-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
  .auth-actions .auth-forgot-cancel{background:transparent;color:#523760;border-color:#d9d6de}
  .auth-actions .auth-forgot-cancel:hover{box-shadow:none;background:#f6f6f8}
  .auth-msg{margin:.8rem 0 0;padding:.65rem .8rem;border-radius:10px;font-size:.95rem;display:none}
  .auth-msg.show{display:block}
  .auth-msg.error{background:#FDE8EF;border:1px solid #F5B6CB;color:#6B1432}
  .auth-msg.success{background:#E9F7EE;border:1px solid #B5E2C6;color:#0F5132}
  /* Select2 match */
  .select2-container--default .select2-selection--single{height:auto;min-height:44px;border:1px solid #d9d6de;border-radius:10px;display:flex;align-items:center;padding:.85rem 2.25rem .85rem 1rem;font-family:'Manrope',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;font-size:17px}
  .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:1.4;padding:0;display:flex;align-items:center;gap:.55rem}
  .select2-container--default .select2-selection--single .select2-selection__arrow{height:100%;right:.55rem}
  .select2-dropdown{border:1px solid #d9d6de;border-radius:10px;overflow:hidden;font-size:17px;font-family:'Manrope',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif}
  .select2-results__option{padding:.55rem .75rem;display:flex;align-items:center;gap:.55rem}
  .select2-container--default .select2-results__option--highlighted[aria-selected]{background:#ddcdee;color:#362544}
  .select2-container--open .select2-selection--single{border-color:#523760;box-shadow:0 0 0 3px #ddcdee}
  .fi{border-radius:3px;width:20px;height:15px}
  .select2-container--open .select2-dropdown{margin-top:6px;}
  ";

  wp_register_style('auth-tabs-inline', false);
  wp_enqueue_style('auth-tabs-inline');
  wp_add_inline_style('auth-tabs-inline', $css);

  // Inline JS: AJAX handling, tabs, Select2
  wp_register_script('auth-tabs-js', '', ['jquery','select2'], null, true);
  wp_enqueue_script('auth-tabs-js');
  wp_add_inline_script('auth-tabs-js', 'window.AUTH_TABS = ' . wp_json_encode([
    'ajax_url'        => admin_url('admin-ajax.php'),
    'register_nonce'  => wp_create_nonce('my_register_nonce'),
    'login_nonce'     => wp_create_nonce('my_login_nonce'),
    'forgot_nonce'    => wp_create_nonce('my_forgot_password_nonce'),
    'redirect'        => '/e-learning', // default (English)
  ]) . ';' . my_auth_tabs_inline_js());
}

function my_auth_tabs_inline_js(){
  return <<<JS
(function(){
  function qs(s, el){return (el||document).querySelector(s);}
  function qsa(s, el){return Array.from((el||document).querySelectorAll(s));}
  function setActive(tab){
    const wrap = qs('.auth-tabs');
    if(!wrap) return;
    qsa('.auth-tab-buttons button', wrap).forEach(b=>b.classList.remove('active'));
    qsa('.auth-panel', wrap).forEach(p=>p.classList.remove('active'));
    const btn = qs('[data-tab="'+tab+'"]', wrap);
    const panel = qs('#panel-'+tab, wrap);
    if(btn) btn.classList.add('active');
    if(panel) panel.classList.add('active');
    qsa('.auth-msg', wrap).forEach(m=>{m.classList.remove('show','error','success'); m.textContent='';});
  }

  document.addEventListener('click', function(e){
    if(e.target.matches('.auth-tab-buttons button')){
      e.preventDefault();
      setActive(e.target.dataset.tab);
    }
  });

  document.addEventListener('click', function(e){
    const forgotBtn = e.target.closest && e.target.closest('.auth-forgot-link');
    if(forgotBtn){
      e.preventDefault();
      const panel = forgotBtn.closest('.auth-panel');
      const form = panel ? panel.querySelector('.auth-forgot-form') : null;
      if(form){
        form.classList.add('is-open');
        const email = form.querySelector('input[name="user_email"]');
        if(email) email.focus();
      }
      return;
    }

    const cancelBtn = e.target.closest && e.target.closest('.auth-forgot-cancel');
    if(cancelBtn){
      e.preventDefault();
      const form = cancelBtn.closest('.auth-forgot-form');
      if(form){
        form.classList.remove('is-open');
        form.reset();
        const msg = form.querySelector('.auth-msg');
        if(msg){
          msg.classList.remove('show','error','success');
          msg.textContent = '';
        }
      }
    }
  });

  function showMsg(container, type, text){
    const el = container.querySelector('.auth-msg');
    if(!el) return;
    el.classList.remove('error','success');
    el.classList.add('show', type);
    el.textContent = text;
  }

  // --- Select2 + Flags for Country + plain selects ---
  function initCountrySelect(retries){
    if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.select2) {
      var \$ = jQuery;

      // Country flags
      function flagFromCode(code){
        if(!code) return '';
        code = String(code).toLowerCase();
        if(code === 'uk') code = 'gb';
        return '<span class="fi fi-'+code+'"></span>';
      }
      function formatResult (state) {
        if (!state.id) return state.text;
        return jQuery('<span>'+ flagFromCode(state.id) +' <span>'+ state.text +'</span></span>');
      }
      function formatSelection (state) {
        if (!state.id) return state.text || 'Select your country';
        return jQuery('<span>'+ flagFromCode(state.id) +' <span>'+ state.text +'</span></span>');
      }

      // Country
      var \$country = jQuery('#reg_country');
      if(\$country.length){
        \$country.select2({
          width: '100%',
          placeholder: 'Select your country',
          templateResult: formatResult,
          templateSelection: formatSelection
        });

        \$country.on('select2:open', function(){
          const sel = document.querySelector('.select2-container--open .select2-selection');
          if(sel){ sel.style.borderColor = '#523760'; }
        });
      }

      // Plain selects
      function initPlainSelect2(selector, placeholderText){
        var \$el = jQuery(selector);
        if(!\$el.length) return;

        \$el.select2({
          width: '100%',
          placeholder: placeholderText,
          minimumResultsForSearch: Infinity,
          templateResult: function(state){
            if(!state.id) return null; // hide placeholder row
            return state.text;
          }
        });

        \$el.on('select2:open', function(){
          const sel = document.querySelector('.select2-container--open .select2-selection');
          if(sel){ sel.style.borderColor = '#523760'; }
        });
      }

      initPlainSelect2('#reg_capacity',  'Select capacity');
      initPlainSelect2('#reg_age_range', 'Select age range');
      initPlainSelect2('#reg_gender',    'Select gender');

    } else if ((retries||0) > 0) {
      setTimeout(function(){ initCountrySelect(retries-1); }, 150);
    }
  }

  // --- Forms: Register & Login ---
  document.addEventListener('submit', async function(e){
    // Register
    if(e.target.matches('#form-register')){
      e.preventDefault();
      const f = e.target;
      const data = new FormData(f);
      data.append('action', 'my_ajax_register');
      data.append('_ajax_nonce', AUTH_TABS.register_nonce);
      const res = await fetch(AUTH_TABS.ajax_url, { method:'POST', body:data, credentials:'same-origin' });
      const json = await res.json();
      if(json.success){
        showMsg(f, 'success', json.data && json.data.message ? json.data.message : 'Registration successful. Redirecting…');

        const wrap = f.closest('.auth-tabs');
        const redirect = (wrap && wrap.dataset.redirect) ? wrap.dataset.redirect : AUTH_TABS.redirect;
        window.location.href = redirect;
      }else{
        showMsg(f, 'error', (json.data && json.data.message) ? json.data.message : 'Something went wrong.');
      }
    }
    // Login
    if(e.target.matches('#form-login')){
      e.preventDefault();
      const f = e.target;
      const data = new FormData(f);
      data.append('action', 'my_ajax_login');
      data.append('_ajax_nonce', AUTH_TABS.login_nonce);
      const res = await fetch(AUTH_TABS.ajax_url, { method:'POST', body:data, credentials:'same-origin' });
      const json = await res.json();
      if(json.success){
        showMsg(f, 'success', json.data && json.data.message ? json.data.message : 'Login successful. Redirecting…');

        const wrap = f.closest('.auth-tabs');
        const redirect = (wrap && wrap.dataset.redirect) ? wrap.dataset.redirect : AUTH_TABS.redirect;
        window.location.href = redirect;
      }else{
        showMsg(f, 'error', (json.data && json.data.message) ? json.data.message : 'Invalid credentials.');
      }
    }

    // Forgot Password
    if(e.target.matches('.form-forgot-password')){
      e.preventDefault();

      const f = e.target;
      const data = new FormData(f);
      data.append('action', 'my_ajax_forgot_password');
      data.append('_ajax_nonce', AUTH_TABS.forgot_nonce);

      const res = await fetch(AUTH_TABS.ajax_url, {
        method:'POST',
        body:data,
        credentials:'same-origin'
      });

      const json = await res.json();

      if(json.success){
        showMsg(f, 'success', json.data && json.data.message ? json.data.message : 'If an account exists for this email, a password reset link has been sent.');
        f.reset();
      }else{
        showMsg(f, 'error', (json.data && json.data.message) ? json.data.message : 'Could not send password reset email.');
      }
    }
  });

  document.addEventListener('DOMContentLoaded', function(){
    setActive('register');
    initCountrySelect(20); // retry for ~3s total if Select2 loads late
  });
})();
JS;
}

function my_get_countries_list(){
  // If WooCommerce is active, use its official country list (localized)
  if ( class_exists('\\WC_Countries') ) {
    $wc_countries = new \WC_Countries();
    $countries = $wc_countries->get_countries();
    return $countries;
  }

  // Fallback: full ISO 3166-1 list
  return [
    "" => "Select your country",
    "AF"=>"Afghanistan","AX"=>"Åland Islands","AL"=>"Albania","DZ"=>"Algeria","AS"=>"American Samoa","AD"=>"Andorra","AO"=>"Angola","AI"=>"Anguilla","AQ"=>"Antarctica","AG"=>"Antigua and Barbuda","AR"=>"Argentina","AM"=>"Armenia","AW"=>"Aruba","AU"=>"Australia","AT"=>"Austria","AZ"=>"Azerbaijan","BS"=>"Bahamas","BH"=>"Bahrain","BD"=>"Bangladesh","BB"=>"Barbados","BY"=>"Belarus","BE"=>"Belgium","BZ"=>"Belize","BJ"=>"Benin","BM"=>"Bermuda","BT"=>"Bhutan","BO"=>"Bolivia","BQ"=>"Bonaire, Sint Eustatius and Saba","BA"=>"Bosnia and Herzegovina","BW"=>"Botswana","BV"=>"Bouvet Island","BR"=>"Brazil","IO"=>"British Indian Ocean Territory","BN"=>"Brunei Darussalam","BG"=>"Bulgaria","BF"=>"Burkina Faso","BI"=>"Burundi","KH"=>"Cambodia","CM"=>"Cameroon","CA"=>"Canada","CV"=>"Cabo Verde","KY"=>"Cayman Islands","CF"=>"Central African Republic","TD"=>"Chad","CL"=>"Chile","CN"=>"China","CX"=>"Christmas Island","CC"=>"Cocos (Keeling) Islands","CO"=>"Colombia","KM"=>"Comoros","CG"=>"Congo","CD"=>"Congo, Democratic Republic of the","CK"=>"Cook Islands","CR"=>"Costa Rica","CI"=>"Côte d’Ivoire","HR"=>"Croatia","CU"=>"Cuba","CW"=>"Curaçao","CY"=>"Cyprus","CZ"=>"Czechia","DK"=>"Denmark","DJ"=>"Djibouti","DM"=>"Dominica","DO"=>"Dominican Republic","EC"=>"Ecuador","EG"=>"Egypt","SV"=>"El Salvador","GQ"=>"Equatorial Guinea","ER"=>"Eritrea","EE"=>"Estonia","SZ"=>"Eswatini","ET"=>"Ethiopia","FK"=>"Falkland Islands","FO"=>"Faroe Islands","FJ"=>"Fiji","FI"=>"Finland","FR"=>"France","GF"=>"French Guiana","PF"=>"French Polynesia","TF"=>"French Southern Territories","GA"=>"Gabon","GM"=>"Gambia","GE"=>"Georgia","DE"=>"Germany","GH"=>"Ghana","GI"=>"Gibraltar","GR"=>"Greece","GL"=>"Greenland","GD"=>"Grenada","GP"=>"Guadeloupe","GU"=>"Guam","GT"=>"Guatemala","GG"=>"Guernsey","GN"=>"Guinea","GW"=>"Guinea-Bissau","GY"=>"Guyana","HT"=>"Haiti","HM"=>"Heard Island and McDonald Islands","VA"=>"Holy See","HN"=>"Honduras","HK"=>"Hong Kong","HU"=>"Hungary","IS"=>"Iceland","IN"=>"India","ID"=>"Indonesia","IR"=>"Iran","IQ"=>"Iraq","IE"=>"Ireland","IM"=>"Isle of Man","IL"=>"Israel","IT"=>"Italy","JM"=>"Jamaica","JP"=>"Japan","JE"=>"Jersey","JO"=>"Jordan","KZ"=>"Kazakhstan","KE"=>"Kenya","KI"=>"Kiribati","KP"=>"Korea, North","KR"=>"Korea, South","KW"=>"Kuwait","KG"=>"Kyrgyzstan","LA"=>"Laos","LV"=>"Latvia","LB"=>"Lebanon","LS"=>"Lesotho","LR"=>"Liberia","LY"=>"Libya","LI"=>"Liechtenstein","LT"=>"Lithuania","LU"=>"Luxembourg","MO"=>"Macao","MG"=>"Madagascar","MW"=>"Malawi","MY"=>"Malaysia","MV"=>"Maldives","ML"=>"Mali","MT"=>"Malta","MH"=>"Marshall Islands","MQ"=>"Martinique","MR"=>"Mauritania","MU"=>"Mauritius","YT"=>"Mayotte","MX"=>"Mexico","FM"=>"Micronesia","MD"=>"Moldova","MC"=>"Monaco","MN"=>"Mongolia","ME"=>"Montenegro","MS"=>"Montserrat","MA"=>"Morocco","MZ"=>"Mozambique","MM"=>"Myanmar","NA"=>"Namibia","NR"=>"Nauru","NP"=>"Nepal","NL"=>"Netherlands","NC"=>"New Caledonia","NZ"=>"New Zealand","NI"=>"Nicaragua","NE"=>"Niger","NG"=>"Nigeria","NU"=>"Niue","NF"=>"Norfolk Island","MK"=>"North Macedonia","MP"=>"Northern Mariana Islands","NO"=>"Norway","OM"=>"Oman","PK"=>"Pakistan","PW"=>"Palau","PS"=>"Palestine, State of","PA"=>"Panama","PG"=>"Papua New Guinea","PY"=>"Paraguay","PE"=>"Peru","PH"=>"Philippines","PN"=>"Pitcairn","PL"=>"Poland","PT"=>"Portugal","PR"=>"Puerto Rico","QA"=>"Qatar","RE"=>"Réunion","RO"=>"Romania","RU"=>"Russia","RW"=>"Rwanda","BL"=>"Saint Barthélemy","SH"=>"Saint Helena, Ascension and Tristan da Cunha","KN"=>"Saint Kitts and Nevis","LC"=>"Saint Lucia","MF"=>"Saint Martin (French part)","PM"=>"Saint Pierre and Miquelon","VC"=>"Saint Vincent and the Grenadines","WS"=>"Samoa","SM"=>"San Marino","ST"=>"Sao Tome and Principe","SA"=>"Saudi Arabia","SN"=>"Senegal","RS"=>"Serbia","SC"=>"Seychelles","SL"=>"Sierra Leone","SG"=>"Singapore","SX"=>"Sint Maarten (Dutch part)","SK"=>"Slovakia","SI"=>"Slovenia","SB"=>"Solomon Islands","SO"=>"Somalia","ZA"=>"South Africa","GS"=>"South Georgia and the South Sandwich Islands","SS"=>"South Sudan","ES"=>"Spain","LK"=>"Sri Lanka","SD"=>"Sudan","SR"=>"Suriname","SJ"=>"Svalbard and Jan Mayen","SE"=>"Sweden","CH"=>"Switzerland","SY"=>"Syria","TW"=>"Taiwan","TJ"=>"Tajikistan","TZ"=>"Tanzania","TH"=>"Thailand","TL"=>"Timor-Leste","TG"=>"Togo","TK"=>"Tokelau","TO"=>"Tonga","TT"=>"Trinidad and Tobago","TN"=>"Tunisia","TR"=>"Türkiye","TM"=>"Turkmenistan","TC"=>"Turks and Caicos Islands","TV"=>"Tuvalu","UG"=>"Uganda","UA"=>"Ukraine","AE"=>"United Arab Emirates","GB"=>"United Kingdom","US"=>"United States","UM"=>"U.S. Outlying Islands","UY"=>"Uruguay","UZ"=>"Uzbekistan","VU"=>"Vanuatu","VE"=>"Venezuela","VN"=>"Viet Nam","VG"=>"Virgin Islands (British)","VI"=>"Virgin Islands (U.S.)","WF"=>"Wallis and Futuna","EH"=>"Western Sahara","YE"=>"Yemen","ZM"=>"Zambia","ZW"=>"Zimbabwe"
  ];
}

function my_auth_tabs_render_forgot_password_form($args = []){
  $defaults = [
    'lang'              => 'en',
    'link'              => 'Forgot password?',
    'help'              => 'Enter your email address and we will send you a password reset link.',
    'email_label'       => 'Email address',
    'email_placeholder' => 'your@email.com',
    'submit'            => 'Send reset link',
    'cancel'            => 'Cancel',
  ];

  $t = wp_parse_args($args, $defaults);
  $field_id = function_exists('wp_unique_id') ? wp_unique_id('forgot_email_') : 'forgot_email_' . uniqid();

  ob_start(); ?>
    <div class="auth-forgot-wrap">
      <button type="button" class="auth-forgot-link">
        <?php echo esc_html($t['link']); ?>
      </button>
    </div>

    <form class="form-forgot-password auth-forgot-form" autocomplete="on" novalidate>
      <input type="hidden" name="reset_lang" value="<?php echo esc_attr($t['lang']); ?>">

      <p class="auth-forgot-help">
        <?php echo esc_html($t['help']); ?>
      </p>

      <div class="auth-field">
        <label for="<?php echo esc_attr($field_id); ?>">
          <?php echo esc_html($t['email_label']); ?>
        </label>
        <input
          type="email"
          id="<?php echo esc_attr($field_id); ?>"
          name="user_email"
          placeholder="<?php echo esc_attr($t['email_placeholder']); ?>"
          required
        >
      </div>

      <div class="auth-msg" aria-live="polite"></div>

      <div class="auth-actions">
        <button type="submit"><?php echo esc_html($t['submit']); ?></button>
        <button type="button" class="auth-forgot-cancel"><?php echo esc_html($t['cancel']); ?></button>
      </div>
    </form>
  <?php
  return ob_get_clean();
}

function my_auth_tabs_shortcode($atts){
  $countries = my_get_countries_list();

  ob_start(); ?>
  <div class="auth-tabs et_pb_module">
    <div class="auth-tab-buttons">
      <button type="button" class="active" data-tab="register">Create account</button>
      <button type="button" data-tab="login">Log in</button>
    </div>

    <!-- Register Panel -->
    <div id="panel-register" class="auth-panel active">
      <form id="form-register" autocomplete="on" novalidate>
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_first_name">First name</label>
            <input type="text" id="reg_first_name" name="first_name" required>
          </div>
          <div class="auth-field">
            <label for="reg_last_name">Last name</label>
            <input type="text" id="reg_last_name" name="last_name" required>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_email">Email address</label>
            <input type="email" id="reg_email" name="email" required>
          </div>
          <div class="auth-field">
            <label for="reg_username">Username</label>
            <input type="text" id="reg_username" name="username" required>
          </div>
        </div>

        <!-- Country -->
        <div class="auth-field">
          <label for="reg_country">Country</label>
          <select id="reg_country" name="country" required>
            <?php foreach($countries as $code=>$name): ?>
              <option value="<?php echo esc_attr($code); ?>"><?php echo esc_html($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- NEW FIELDS -->
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_capacity">Capacity</label>
            <select id="reg_capacity" name="capacity" required>
              <option value="" selected>Select capacity</option>
              <option value="Youth">Youth</option>
              <option value="Youth Worker">Youth Worker</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_age_range">Age Range</label>
            <select id="reg_age_range" name="age_range" required>
              <option value="" selected>Select age range</option>
              <option value="16-18">16-18</option>
              <option value="19-24">19-24</option>
              <option value="25-30">25-30</option>
              <option value="31-35">31-35</option>
              <option value="36+">36+</option>
              <option value="Prefer not to say">Prefer not to say</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_gender">Gender</label>
            <select id="reg_gender" name="gender" required>
              <option value="" selected>Select gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Non-binary">Non-binary</option>
              <option value="Other">Other</option>
              <option value="Prefer not to say">Prefer not to say</option>
            </select>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_password">Password</label>
            <input type="password" id="reg_password" name="password" required minlength="6">
          </div>
          <div class="auth-field">
            <label for="reg_password2">Confirm password</label>
            <input type="password" id="reg_password2" name="password2" required minlength="6">
          </div>
        </div>

        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Create account</button>
        </div>
      </form>
    </div>

    <!-- Login Panel -->
    <div id="panel-login" class="auth-panel">
      <form id="form-login" autocomplete="on" novalidate>
        <div class="auth-field">
          <label for="log_user">Username or email</label>
          <input type="text" id="log_user" name="log" required>
        </div>
        <div class="auth-field">
          <label for="log_pass">Password</label>
          <input type="password" id="log_pass" name="pwd" required>
        </div>
        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Log in</button>
        </div>
      </form>
      <?php echo my_auth_tabs_render_forgot_password_form(); ?>
    </div>
  </div>
  <?php
  return ob_get_clean();
}

function my_ajax_register(){
  check_ajax_referer('my_register_nonce');

  // Collect + sanitize
  $first_name = isset($_POST['first_name']) ? sanitize_text_field($_POST['first_name']) : '';
  $last_name  = isset($_POST['last_name'])  ? sanitize_text_field($_POST['last_name'])  : '';
  $email      = isset($_POST['email'])      ? sanitize_email($_POST['email'])           : '';
  $username   = isset($_POST['username'])   ? sanitize_user($_POST['username'], true)   : '';
  $country    = isset($_POST['country'])    ? sanitize_text_field($_POST['country'])    : '';

  $capacity   = isset($_POST['capacity'])   ? sanitize_text_field($_POST['capacity'])   : '';
  $age_range  = isset($_POST['age_range'])  ? sanitize_text_field($_POST['age_range'])  : '';
  $gender     = isset($_POST['gender'])     ? sanitize_text_field($_POST['gender'])     : '';

  $password   = isset($_POST['password'])   ? $_POST['password']                        : '';
  $password2  = isset($_POST['password2'])  ? $_POST['password2']                       : '';

  // Server-side validations
  if(
    empty($first_name) || empty($last_name) || empty($email) || empty($username) ||
    empty($country) || empty($capacity) || empty($age_range) || empty($gender) ||
    empty($password) || empty($password2)
  ){
    wp_send_json_error(['message'=>'Please fill in all fields.']);
  }
  if(!is_email($email)){
    wp_send_json_error(['message'=>'Please enter a valid email address.']);
  }
  if(email_exists($email)){
    wp_send_json_error(['message'=>'This email is already registered. Try logging in.']);
  }
  if(username_exists($username)){
    wp_send_json_error(['message'=>'This username is taken. Please choose another.']);
  }
  if($password !== $password2){
    wp_send_json_error(['message'=>'Passwords do not match.']);
  }
  if(strlen($password) < 6){
    wp_send_json_error(['message'=>'Please use at least 6 characters for your password.']);
  }

  // Create user
  $user_id = wp_insert_user([
    'user_login' => $username,
    'user_pass'  => $password,
    'user_email' => $email,
    'first_name' => $first_name,
    'last_name'  => $last_name,
    'role'       => 'subscriber',
  ]);

  if(is_wp_error($user_id)){
    wp_send_json_error(['message'=>$user_id->get_error_message()]);
  }

  // Save fields as user meta
  if(!empty($country))   update_user_meta($user_id, 'country', $country);
  if(!empty($capacity))  update_user_meta($user_id, 'capacity', $capacity);
  if(!empty($age_range)) update_user_meta($user_id, 'age_range', $age_range);
  if(!empty($gender))    update_user_meta($user_id, 'gender', $gender);

  // Auto-login
  wp_set_current_user($user_id);
  wp_set_auth_cookie($user_id, true);

  wp_send_json_success(['message'=>'Registration successful!']);
}

function my_ajax_login(){
  check_ajax_referer('my_login_nonce');

  $login = isset($_POST['log']) ? sanitize_text_field($_POST['log']) : '';
  $pass  = isset($_POST['pwd']) ? $_POST['pwd'] : '';

  if(empty($login) || empty($pass)){
    wp_send_json_error(['message'=>'Please enter your username/email and password.']);
  }

  // Allow email OR username
  if(is_email($login)){
    $user = get_user_by('email', $login);
    $login = $user ? $user->user_login : $login;
  }

  $creds = [
    'user_login'    => $login,
    'user_password' => $pass,
    'remember'      => true,
  ];
  $user = wp_signon($creds, is_ssl());

  if(is_wp_error($user)){
    wp_send_json_error(['message'=>'Invalid credentials.']);
  }

  wp_send_json_success(['message'=>'Login successful!']);
}

function my_ajax_forgot_password(){
  check_ajax_referer('my_forgot_password_nonce');

  $email = isset($_POST['user_email']) ? sanitize_email($_POST['user_email']) : '';
  $lang  = isset($_POST['reset_lang']) ? sanitize_key($_POST['reset_lang']) : 'en';

  $messages = [
    'en' => [
      'invalid' => 'Please enter a valid email address.',
      'success' => 'If an account exists for this email, a password reset link has been sent.',
      'failed'  => 'The password reset email could not be sent. Please try again later.',
    ],
    'it' => [
      'invalid' => 'Inserisci un indirizzo email valido.',
      'success' => 'Se esiste un account con questa email, è stato inviato un link per reimpostare la password.',
      'failed'  => 'Non è stato possibile inviare l’email di reset. Riprova più tardi.',
    ],
    'es' => [
      'invalid' => 'Introduce un correo electrónico válido.',
      'success' => 'Si existe una cuenta con este correo, se ha enviado un enlace para restablecer la contraseña.',
      'failed'  => 'No se pudo enviar el correo de restablecimiento. Inténtalo de nuevo más tarde.',
    ],
    'nl' => [
      'invalid' => 'Vul een geldig e-mailadres in.',
      'success' => 'Als er een account bestaat met dit e-mailadres, is er een resetlink verzonden.',
      'failed'  => 'De resetmail kon niet worden verzonden. Probeer het later opnieuw.',
    ],
    'gr' => [
      'invalid' => 'Παρακαλώ συμπλήρωσε μια έγκυρη ηλεκτρονική διεύθυνση.',
      'success' => 'Αν υπάρχει λογαριασμός με αυτό το email, έχει σταλεί σύνδεσμος επαναφοράς κωδικού.',
      'failed'  => 'Δεν ήταν δυνατή η αποστολή του email επαναφοράς. Παρακαλώ δοκίμασε ξανά αργότερα.',
    ],
    'de' => [
      'invalid' => 'Bitte gib eine gültige E-Mail-Adresse ein.',
      'success' => 'Wenn ein Konto mit dieser E-Mail-Adresse existiert, wurde ein Link zum Zurücksetzen des Passworts gesendet.',
      'failed'  => 'Die E-Mail zum Zurücksetzen des Passworts konnte nicht gesendet werden. Bitte versuche es später erneut.',
    ],
  ];

  $m = isset($messages[$lang]) ? $messages[$lang] : $messages['en'];

  if(empty($email) || !is_email($email)){
    wp_send_json_error(['message' => $m['invalid']]);
  }

  $user = get_user_by('email', $email);

  /*
   * Security note:
   * Always return the same success message if the email format is valid,
   * so visitors cannot check which email addresses are registered.
   */
  if($user){
    $result = retrieve_password($user->user_login);

    if(is_wp_error($result)){
      wp_send_json_error(['message' => $m['failed']]);
    }
  }

  wp_send_json_success(['message' => $m['success']]);
}


/**
 * =========================================================
 * FRONTEND: Subscriber Redirects
 * =========================================================
 */

// After native WordPress login, send Subscribers to homepage instead of wp-admin.
add_filter('login_redirect', 'my_auth_tabs_subscriber_login_redirect', 10, 3);

function my_auth_tabs_subscriber_login_redirect($redirect_to, $requested_redirect_to, $user){
  if($user instanceof WP_User && in_array('subscriber', (array) $user->roles, true)){
    return home_url('/');
  }

  return $redirect_to;
}

// If a Subscriber manually visits /wp-admin/, send them back to homepage.
add_action('admin_init', 'my_auth_tabs_block_subscriber_wp_admin');

function my_auth_tabs_block_subscriber_wp_admin(){
  if(!is_user_logged_in()){
    return;
  }

  if(function_exists('wp_doing_ajax') && wp_doing_ajax()){
    return;
  }

  $user = wp_get_current_user();

  if($user instanceof WP_User && in_array('subscriber', (array) $user->roles, true)){
    wp_safe_redirect(home_url('/'));
    exit;
  }
}

// Optional: hide WordPress admin bar for Subscribers on the frontend.
add_filter('show_admin_bar', 'my_auth_tabs_hide_admin_bar_for_subscribers');

function my_auth_tabs_hide_admin_bar_for_subscribers($show){
  if(is_user_logged_in()){
    $user = wp_get_current_user();

    if($user instanceof WP_User && in_array('subscriber', (array) $user->roles, true)){
      return false;
    }
  }

  return $show;
}


/**
 * =========================================================
 * FRONTEND: Account Icon Shortcode (using user.png image)
 * =========================================================
 */

add_shortcode('account_icon', 'my_account_icon_shortcode');
add_action('wp_enqueue_scripts', 'my_account_icon_assets');

function my_account_icon_assets(){
  // Minimal CSS
  $css = "
  .acct-wrap{
    position:relative;
    display:inline-flex;
    align-items:center;
    justify-content:center;
  }

  .acct-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
  }

  .acct-img{
    display:block;
    width:32px;
    height:32px;
    object-fit:contain;
  }

  .acct-pop{
    position:absolute; top:calc(100% + 10px); right:0; min-width:180px; max-width:240px; z-index:9999;
    background:#fff; border:1px solid #eee; border-radius:14px; padding:12px;
    box-shadow:0 12px 30px rgba(0,0,0,.12);
    display:none;
    font-family:'Manrope',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial,'Noto Sans',sans-serif;
    font-size:15px; line-height:1.45;
    text-align:left;
  }

  .acct-wrap:hover .acct-pop,
  .acct-wrap:focus-within .acct-pop,
  .acct-wrap.is-open .acct-pop{
    display:block;
  }

  .acct-hello{
    font-weight:700;
    color:#362544;
    margin-bottom:8px;
  }

  .acct-caret{
    position:absolute;
    top:-6px;
    right:10px;
    width:12px;
    height:12px;
    background:#fff;
    border-left:1px solid #eee;
    border-top:1px solid #eee;
    transform:rotate(45deg);
  }

  .acct-logout-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    width:100%;
    padding:.55rem .85rem;
    border-radius:10px;
    border:1px solid transparent;
    background:#523760;
    color:#fff;
    font-weight:700;
    cursor:pointer;
    text-decoration:none;
  }
  .acct-logout-btn:hover{
    box-shadow:0 6px 16px rgba(82,55,96,.25);
  }
  .acct-logout-btn:active{
    transform: translateY(1px);
  }

  @media (max-width: 980px){
    .acct-pop{right:-6px}
  }
  ";
  wp_register_style('acct-icon-inline', false);
  wp_enqueue_style('acct-icon-inline');
  wp_add_inline_style('acct-icon-inline', $css);

  // JS for dropdown + logout
  $js = "
  (function(){
    document.addEventListener('click', function(e){
      var t = e.target;
      // Toggle on click inside acct-btn
      if(t.closest && t.closest('.acct-btn')){
        var wrap = t.closest('.acct-wrap');
        if(!wrap) return;
        wrap.classList.toggle('is-open');
        // close others
        document.querySelectorAll('.acct-wrap.is-open').forEach(function(w){
          if(w !== wrap) w.classList.remove('is-open');
        });
        e.preventDefault();
        return;
      }
      // Close if clicking outside
      if(!t.closest || !t.closest('.acct-wrap')){
        document.querySelectorAll('.acct-wrap.is-open').forEach(function(w){ w.classList.remove('is-open'); });
      }
    });
    document.addEventListener('keydown', function(e){
      if(e.key === 'Escape'){
        document.querySelectorAll('.acct-wrap.is-open').forEach(function(w){ w.classList.remove('is-open'); });
      }
    });
  })();

  document.addEventListener('click', function(e){
    var btn = e.target.closest && e.target.closest('.acct-logout-btn');
    if(btn){
      var url = btn.getAttribute('data-logout-url');
      if(url){ window.location.href = url; }
    }
  });
  ";
  wp_register_script('acct-icon-js', '', [], null, true);
  wp_enqueue_script('acct-icon-js');
  wp_add_inline_script('acct-icon-js', $js);
}

function my_account_icon_shortcode($atts){
  if(!is_user_logged_in()) return ''; // show nothing if logged out

  $atts = shortcode_atts([
    'redirect' => home_url('/'), // where to send the user after logout
  ], $atts, 'account_icon');

  $user = wp_get_current_user();
  $first = trim($user->first_name);
  if($first === '') $first = $user->display_name;
  if($first === '') $first = __('there', 'auth-tabs-account-icon');

  $logout_url = wp_logout_url( esc_url($atts['redirect']) );

  // URL to user.png inside this plugin folder
  $icon_url = plugins_url( 'user.png', __FILE__ );

  ob_start(); ?>
  <span class="acct-wrap" aria-live="polite">
    <span class="acct-btn"
          role="button"
          aria-haspopup="true"
          aria-expanded="false"
          aria-label="<?php echo esc_attr(sprintf(__('Hi, %s', 'auth-tabs-account-icon'), $first)); ?>">
      <img src="<?php echo esc_url( $icon_url ); ?>" alt="" class="acct-img" />
    </span>
    <span class="acct-pop" role="dialog">
      <span class="acct-caret" aria-hidden="true"></span>
      <div class="acct-hello"><?php echo esc_html(sprintf(__('Hi, %s', 'auth-tabs-account-icon'), $first)); ?></div>
      <button type="button"
              class="acct-logout-btn"
              data-logout-url="<?php echo esc_url($logout_url); ?>">
        <?php _e('Log out', 'auth-tabs-account-icon'); ?>
      </button>
    </span>
  </span>
  <?php
  return ob_get_clean();
}

/**
 * =========================================================
 * ITALIAN SHORTCODES (same logic, translated labels)
 * =========================================================
 */

/**
 * Shortcode: [auth_tabs_it]
 * Italian version of the auth tabs (register / login)
 * Redirect after login/registration: /it/piattaforma/
 */
add_shortcode('auth_tabs_it', 'my_auth_tabs_it_shortcode');

function my_auth_tabs_it_shortcode($atts){
  $countries = my_get_countries_list();

  ob_start(); ?>
  <div class="auth-tabs et_pb_module" data-redirect="/it/piattaforma/">
    <div class="auth-tab-buttons">
      <button type="button" class="active" data-tab="register">Crea account</button>
      <button type="button" data-tab="login">Accedi</button>
    </div>

    <!-- Pannello Registrazione -->
    <div id="panel-register" class="auth-panel active">
      <form id="form-register" autocomplete="on" novalidate>
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_first_name">Nome</label>
            <input type="text" id="reg_first_name" name="first_name" required>
          </div>
          <div class="auth-field">
            <label for="reg_last_name">Cognome</label>
            <input type="text" id="reg_last_name" name="last_name" required>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_email">Indirizzo email</label>
            <input type="email" id="reg_email" name="email" required>
          </div>
          <div class="auth-field">
            <label for="reg_username">Nome utente</label>
            <input type="text" id="reg_username" name="username" required>
          </div>
        </div>

        <!-- Paese -->
        <div class="auth-field">
          <label for="reg_country">Paese</label>
          <select id="reg_country" name="country" required>
            <?php foreach($countries as $code=>$name): ?>
              <option value="<?php echo esc_attr($code); ?>"><?php echo esc_html($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Campi aggiuntivi -->
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_capacity">Ruolo</label>
            <select id="reg_capacity" name="capacity" required>
              <option value="" selected>Seleziona ruolo</option>
              <option value="Youth">Giovane</option>
              <option value="Youth Worker">Operatore giovanile</option>
              <option value="Other">Altro</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_age_range">Fascia d'età</label>
            <select id="reg_age_range" name="age_range" required>
              <option value="" selected>Seleziona fascia d'età</option>
              <option value="16-18">16-18</option>
              <option value="19-24">19-24</option>
              <option value="25-30">25-30</option>
              <option value="31-35">31-35</option>
              <option value="36+">36+</option>
              <option value="Prefer not to say">Preferisco non indicare</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_gender">Genere</label>
            <select id="reg_gender" name="gender" required>
              <option value="" selected>Seleziona genere</option>
              <option value="Male">Maschio</option>
              <option value="Female">Femmina</option>
              <option value="Non-binary">Non binario</option>
              <option value="Other">Altro</option>
              <option value="Prefer not to say">Preferisco non indicare</option>
            </select>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_password">Password</label>
            <input type="password" id="reg_password" name="password" required minlength="6">
          </div>
          <div class="auth-field">
            <label for="reg_password2">Conferma password</label>
            <input type="password" id="reg_password2" name="password2" required minlength="6">
          </div>
        </div>

        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Crea account</button>
        </div>
      </form>
    </div>

    <!-- Pannello Login -->
    <div id="panel-login" class="auth-panel">
      <form id="form-login" autocomplete="on" novalidate>
        <div class="auth-field">
          <label for="log_user">Nome utente o email</label>
          <input type="text" id="log_user" name="log" required>
        </div>
        <div class="auth-field">
          <label for="log_pass">Password</label>
          <input type="password" id="log_pass" name="pwd" required>
        </div>
        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Accedi</button>
        </div>
      </form>
      <?php echo my_auth_tabs_render_forgot_password_form([
        'lang'              => 'it',
        'link'              => 'Password dimenticata?',
        'help'              => 'Inserisci il tuo indirizzo email e ti invieremo un link per reimpostare la password.',
        'email_label'       => 'Indirizzo email',
        'email_placeholder' => 'nome@email.com',
        'submit'            => 'Invia link di reset',
        'cancel'            => 'Annulla',
      ]); ?>
    </div>
  </div>
  <?php
  return ob_get_clean();
}

/**
 * Shortcode: [account_icon_it]
 * Italian version of the account icon popup
 */
add_shortcode('account_icon_it', 'my_account_icon_it_shortcode');

function my_account_icon_it_shortcode($atts){
  if(!is_user_logged_in()) return ''; // nothing if logged out

  $atts = shortcode_atts([
    'redirect' => home_url('/'), // where to send the user after logout (adjust if you want)
  ], $atts, 'account_icon_it');

  $user = wp_get_current_user();
  $first = trim($user->first_name);
  if($first === '') $first = $user->display_name;
  if($first === '') $first = 'utente';

  $logout_url = wp_logout_url( esc_url($atts['redirect']) );

  $icon_url = plugins_url( 'user.png', __FILE__ );

  ob_start(); ?>
  <span class="acct-wrap" aria-live="polite">
    <span class="acct-btn"
          role="button"
          aria-haspopup="true"
          aria-expanded="false"
          aria-label="<?php echo esc_attr(sprintf('Ciao, %s', $first)); ?>">
      <img src="<?php echo esc_url( $icon_url ); ?>" alt="" class="acct-img" />
    </span>
    <span class="acct-pop" role="dialog">
      <span class="acct-caret" aria-hidden="true"></span>
      <div class="acct-hello"><?php echo esc_html(sprintf('Ciao, %s', $first)); ?></div>
      <button type="button"
              class="acct-logout-btn"
              data-logout-url="<?php echo esc_url($logout_url); ?>">
        Esci
      </button>
    </span>
  </span>
  <?php
  return ob_get_clean();
}


/**
 * =========================================================
 * SPANISH SHORTCODES (same logic as Italian, translated labels)
 * =========================================================
 */

/**
 * Shortcode: [auth_tabs_es]
 * Spanish version of the auth tabs (register / login)
 * Redirect after login/registration: /es/aprendizaje-en-linea/
 */
add_shortcode('auth_tabs_es', 'my_auth_tabs_es_shortcode');

function my_auth_tabs_es_shortcode($atts){
  $countries = my_get_countries_list();

  ob_start(); ?>
  <div class="auth-tabs et_pb_module" data-redirect="/es/aprendizaje-en-linea/">
    <div class="auth-tab-buttons">
      <button type="button" class="active" data-tab="register">Crear cuenta</button>
      <button type="button" data-tab="login">Iniciar sesión</button>
    </div>

    <!-- Panel Registro -->
    <div id="panel-register" class="auth-panel active">
      <form id="form-register" autocomplete="on" novalidate>
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_first_name">Nombre</label>
            <input type="text" id="reg_first_name" name="first_name" required>
          </div>
          <div class="auth-field">
            <label for="reg_last_name">Apellidos</label>
            <input type="text" id="reg_last_name" name="last_name" required>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_email">Correo electrónico</label>
            <input type="email" id="reg_email" name="email" required>
          </div>
          <div class="auth-field">
            <label for="reg_username">Nombre de usuario</label>
            <input type="text" id="reg_username" name="username" required>
          </div>
        </div>

        <!-- País -->
        <div class="auth-field">
          <label for="reg_country">País</label>
          <select id="reg_country" name="country" required>
            <?php foreach($countries as $code=>$name): ?>
              <option value="<?php echo esc_attr($code); ?>"><?php echo esc_html($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Campos adicionales -->
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_capacity">Rol</label>
            <select id="reg_capacity" name="capacity" required>
              <option value="" selected>Selecciona un rol</option>
              <!-- values remain in EN to keep meta consistent -->
              <option value="Youth">Joven</option>
              <option value="Youth Worker">Trabajador/a juvenil</option>
              <option value="Other">Otro</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_age_range">Rango de edad</label>
            <select id="reg_age_range" name="age_range" required>
              <option value="" selected>Selecciona un rango de edad</option>
              <option value="16-18">16-18</option>
              <option value="19-24">19-24</option>
              <option value="25-30">25-30</option>
              <option value="31-35">31-35</option>
              <option value="36+">36+</option>
              <!-- value remains EN -->
              <option value="Prefer not to say">Prefiero no decirlo</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_gender">Género</label>
            <select id="reg_gender" name="gender" required>
              <option value="" selected>Selecciona un género</option>
              <!-- values remain EN -->
              <option value="Male">Hombre</option>
              <option value="Female">Mujer</option>
              <option value="Non-binary">No binario</option>
              <option value="Other">Otro</option>
              <option value="Prefer not to say">Prefiero no decirlo</option>
            </select>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_password">Contraseña</label>
            <input type="password" id="reg_password" name="password" required minlength="6">
          </div>
          <div class="auth-field">
            <label for="reg_password2">Confirmar contraseña</label>
            <input type="password" id="reg_password2" name="password2" required minlength="6">
          </div>
        </div>

        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Crear cuenta</button>
        </div>
      </form>
    </div>

    <!-- Panel Login -->
    <div id="panel-login" class="auth-panel">
      <form id="form-login" autocomplete="on" novalidate>
        <div class="auth-field">
          <label for="log_user">Nombre de usuario o correo</label>
          <input type="text" id="log_user" name="log" required>
        </div>
        <div class="auth-field">
          <label for="log_pass">Contraseña</label>
          <input type="password" id="log_pass" name="pwd" required>
        </div>
        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Iniciar sesión</button>
        </div>
      </form>
      <?php echo my_auth_tabs_render_forgot_password_form([
        'lang'              => 'es',
        'link'              => '¿Has olvidado tu contraseña?',
        'help'              => 'Introduce tu correo electrónico y te enviaremos un enlace para restablecer la contraseña.',
        'email_label'       => 'Correo electrónico',
        'email_placeholder' => 'nombre@email.com',
        'submit'            => 'Enviar enlace',
        'cancel'            => 'Cancelar',
      ]); ?>
    </div>
  </div>
  <?php
  return ob_get_clean();
}

/**
 * Shortcode: [account_icon_es]
 * Spanish version of the account icon popup
 */
add_shortcode('account_icon_es', 'my_account_icon_es_shortcode');

function my_account_icon_es_shortcode($atts){
  if(!is_user_logged_in()) return ''; // nothing if logged out

  $atts = shortcode_atts([
    'redirect' => home_url('/'), // where to send the user after logout
  ], $atts, 'account_icon_es');

  $user = wp_get_current_user();
  $first = trim($user->first_name);
  if($first === '') $first = $user->display_name;
  if($first === '') $first = 'usuario/a';

  $logout_url = wp_logout_url( esc_url($atts['redirect']) );
  $icon_url = plugins_url( 'user.png', __FILE__ );

  ob_start(); ?>
  <span class="acct-wrap" aria-live="polite">
    <span class="acct-btn"
          role="button"
          aria-haspopup="true"
          aria-expanded="false"
          aria-label="<?php echo esc_attr(sprintf('Hola, %s', $first)); ?>">
      <img src="<?php echo esc_url( $icon_url ); ?>" alt="" class="acct-img" />
    </span>
    <span class="acct-pop" role="dialog">
      <span class="acct-caret" aria-hidden="true"></span>
      <div class="acct-hello"><?php echo esc_html(sprintf('Hola, %s', $first)); ?></div>
      <button type="button"
              class="acct-logout-btn"
              data-logout-url="<?php echo esc_url($logout_url); ?>">
        Salir
      </button>
    </span>
  </span>
  <?php
  return ob_get_clean();
}


/**
 * =========================================================
 * DUTCH SHORTCODES (same logic as Italian/Spanish)
 * =========================================================
 */

/**
 * Shortcode: [auth_tabs_nl]
 * Dutch version of the auth tabs (register / login)
 * Redirect after login/registration: /nl/nl-e-learning/
 */
add_shortcode('auth_tabs_nl', 'my_auth_tabs_nl_shortcode');

function my_auth_tabs_nl_shortcode($atts){
  $countries = my_get_countries_list();

  ob_start(); ?>
  <div class="auth-tabs et_pb_module" data-redirect="/nl/nl-e-learning/">
    <div class="auth-tab-buttons">
      <button type="button" class="active" data-tab="register">Account aanmaken</button>
      <button type="button" data-tab="login">Inloggen</button>
    </div>

    <!-- Registratie Paneel -->
    <div id="panel-register" class="auth-panel active">
      <form id="form-register" autocomplete="on" novalidate>
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_first_name">Voornaam</label>
            <input type="text" id="reg_first_name" name="first_name" required>
          </div>
          <div class="auth-field">
            <label for="reg_last_name">Achternaam</label>
            <input type="text" id="reg_last_name" name="last_name" required>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_email">E-mailadres</label>
            <input type="email" id="reg_email" name="email" required>
          </div>
          <div class="auth-field">
            <label for="reg_username">Gebruikersnaam</label>
            <input type="text" id="reg_username" name="username" required>
          </div>
        </div>

        <!-- Land -->
        <div class="auth-field">
          <label for="reg_country">Land</label>
          <select id="reg_country" name="country" required>
            <?php foreach($countries as $code=>$name): ?>
              <option value="<?php echo esc_attr($code); ?>"><?php echo esc_html($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Extra velden -->
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_capacity">Rol</label>
            <select id="reg_capacity" name="capacity" required>
              <option value="" selected>Selecteer een rol</option>
              <!-- values remain in EN -->
              <option value="Youth">Jongere</option>
              <option value="Youth Worker">Jongerenwerker</option>
              <option value="Other">Anders</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_age_range">Leeftijdscategorie</label>
            <select id="reg_age_range" name="age_range" required>
              <option value="" selected>Selecteer een leeftijdscategorie</option>
              <option value="16-18">16-18</option>
              <option value="19-24">19-24</option>
              <option value="25-30">25-30</option>
              <option value="31-35">31-35</option>
              <option value="36+">36+</option>
              <!-- value remains EN -->
              <option value="Prefer not to say">Zeg ik liever niet</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_gender">Geslacht</label>
            <select id="reg_gender" name="gender" required>
              <option value="" selected>Selecteer een geslacht</option>
              <!-- values remain EN -->
              <option value="Male">Man</option>
              <option value="Female">Vrouw</option>
              <option value="Non-binary">Non-binair</option>
              <option value="Other">Anders</option>
              <option value="Prefer not to say">Zeg ik liever niet</option>
            </select>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_password">Wachtwoord</label>
            <input type="password" id="reg_password" name="password" required minlength="6">
          </div>
          <div class="auth-field">
            <label for="reg_password2">Bevestig wachtwoord</label>
            <input type="password" id="reg_password2" name="password2" required minlength="6">
          </div>
        </div>

        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Account aanmaken</button>
        </div>
      </form>
    </div>

    <!-- Login Paneel -->
    <div id="panel-login" class="auth-panel">
      <form id="form-login" autocomplete="on" novalidate>
        <div class="auth-field">
          <label for="log_user">Gebruikersnaam of e-mailadres</label>
          <input type="text" id="log_user" name="log" required>
        </div>
        <div class="auth-field">
          <label for="log_pass">Wachtwoord</label>
          <input type="password" id="log_pass" name="pwd" required>
        </div>
        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Inloggen</button>
        </div>
      </form>
      <?php echo my_auth_tabs_render_forgot_password_form([
        'lang'              => 'nl',
        'link'              => 'Wachtwoord vergeten?',
        'help'              => 'Vul je e-mailadres in en we sturen je een link om je wachtwoord opnieuw in te stellen.',
        'email_label'       => 'E-mailadres',
        'email_placeholder' => 'naam@email.com',
        'submit'            => 'Resetlink verzenden',
        'cancel'            => 'Annuleren',
      ]); ?>
    </div>
  </div>
  <?php
  return ob_get_clean();
}


/**
 * Shortcode: [account_icon_nl]
 * Dutch version of the account icon popup
 */
add_shortcode('account_icon_nl', 'my_account_icon_nl_shortcode');

function my_account_icon_nl_shortcode($atts){
  if(!is_user_logged_in()) return '';

  $atts = shortcode_atts([
    'redirect' => home_url('/'),
  ], $atts, 'account_icon_nl');

  $user = wp_get_current_user();
  $first = trim($user->first_name);
  if($first === '') $first = $user->display_name;
  if($first === '') $first = 'gebruiker';

  $logout_url = wp_logout_url( esc_url($atts['redirect']) );
  $icon_url = plugins_url( 'user.png', __FILE__ );

  ob_start(); ?>
  <span class="acct-wrap" aria-live="polite">
    <span class="acct-btn"
          role="button"
          aria-haspopup="true"
          aria-expanded="false"
          aria-label="<?php echo esc_attr(sprintf('Hoi, %s', $first)); ?>">
      <img src="<?php echo esc_url( $icon_url ); ?>" alt="" class="acct-img" />
    </span>
    <span class="acct-pop" role="dialog">
      <span class="acct-caret" aria-hidden="true"></span>
      <div class="acct-hello"><?php echo esc_html(sprintf('Hoi, %s', $first)); ?></div>
      <button type="button"
              class="acct-logout-btn"
              data-logout-url="<?php echo esc_url($logout_url); ?>">
        Uitloggen
      </button>
    </span>
  </span>
  <?php
  return ob_get_clean();
}


/**
 * =========================================================
 * GREEK SHORTCODES (same logic as other languages)
 * =========================================================
 */

/**
 * Shortcode: [auth_tabs_gr]
 * Greek version of the auth tabs (register / login)
 * Redirect after login/registration: /el/ilektroniki-mathisi/
 */
add_shortcode('auth_tabs_gr', 'my_auth_tabs_gr_shortcode');

function my_auth_tabs_gr_shortcode($atts){
  $countries = my_get_countries_list();

  ob_start(); ?>
  <div class="auth-tabs et_pb_module" data-redirect="/el/ilektroniki-mathisi/">
    <div class="auth-tab-buttons">
      <button type="button" class="active" data-tab="register">Δημιουργία λογαριασμού</button>
      <button type="button" data-tab="login">Σύνδεση</button>
    </div>

    <!-- Πάνελ Εγγραφής -->
    <div id="panel-register" class="auth-panel active">
      <form id="form-register" autocomplete="on" novalidate>
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_first_name">Όνομα</label>
            <input type="text" id="reg_first_name" name="first_name" required>
          </div>
          <div class="auth-field">
            <label for="reg_last_name">Επώνυμο</label>
            <input type="text" id="reg_last_name" name="last_name" required>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_email">Ηλεκτρονική διεύθυνση</label>
            <input type="email" id="reg_email" name="email" required>
          </div>
          <div class="auth-field">
            <label for="reg_username">Όνομα χρήστη</label>
            <input type="text" id="reg_username" name="username" required>
          </div>
        </div>

        <!-- Χώρα -->
        <div class="auth-field">
          <label for="reg_country">Χώρα</label>
          <select id="reg_country" name="country" required>
            <?php foreach($countries as $code=>$name): ?>
              <option value="<?php echo esc_attr($code); ?>"><?php echo esc_html($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Επιπλέον πεδία -->
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_capacity">Ρόλος</label>
            <select id="reg_capacity" name="capacity" required>
              <option value="" selected>Επίλεξε ρόλο</option>
              <!-- values remain in EN -->
              <option value="Youth">Νέος/Νέα</option>
              <option value="Youth Worker">Εργαζόμενος/η νέων</option>
              <option value="Other">Άλλο</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_age_range">Ηλικιακή ομάδα</label>
            <select id="reg_age_range" name="age_range" required>
              <option value="" selected>Επίλεξε ηλικιακή ομάδα</option>
              <option value="16-18">16-18</option>
              <option value="19-24">19-24</option>
              <option value="25-30">25-30</option>
              <option value="31-35">31-35</option>
              <option value="36+">36+</option>
              <!-- value remains EN -->
              <option value="Prefer not to say">Προτιμώ να μην απαντήσω</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_gender">Φύλο</label>
            <select id="reg_gender" name="gender" required>
              <option value="" selected>Επίλεξε φύλο</option>
              <!-- values remain in EN -->
              <option value="Male">Άνδρας</option>
              <option value="Female">Γυναίκα</option>
              <option value="Non-binary">Μη δυαδικό</option>
              <option value="Other">Άλλο</option>
              <option value="Prefer not to say">Προτιμώ να μην απαντήσω</option>
            </select>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_password">Κωδικός πρόσβασης</label>
            <input type="password" id="reg_password" name="password" required minlength="6">
          </div>
          <div class="auth-field">
            <label for="reg_password2">Επιβεβαίωση κωδικού</label>
            <input type="password" id="reg_password2" name="password2" required minlength="6">
          </div>
        </div>

        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Δημιουργία λογαριασμού</button>
        </div>
      </form>
    </div>

    <!-- Πάνελ Σύνδεσης -->
    <div id="panel-login" class="auth-panel">
      <form id="form-login" autocomplete="on" novalidate>
        <div class="auth-field">
          <label for="log_user">Όνομα χρήστη ή email</label>
          <input type="text" id="log_user" name="log" required>
        </div>
        <div class="auth-field">
          <label for="log_pass">Κωδικός πρόσβασης</label>
          <input type="password" id="log_pass" name="pwd" required>
        </div>
        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Σύνδεση</button>
        </div>
      </form>
      <?php echo my_auth_tabs_render_forgot_password_form([
        'lang'              => 'gr',
        'link'              => 'Ξέχασες τον κωδικό σου;',
        'help'              => 'Συμπλήρωσε το email σου και θα σου στείλουμε έναν σύνδεσμο επαναφοράς κωδικού.',
        'email_label'       => 'Ηλεκτρονική διεύθυνση',
        'email_placeholder' => 'name@email.com',
        'submit'            => 'Αποστολή συνδέσμου',
        'cancel'            => 'Άκυρο',
      ]); ?>
    </div>
  </div>
  <?php
  return ob_get_clean();
}


/**
 * Shortcode: [account_icon_gr]
 * Greek version of the account icon popup
 */
add_shortcode('account_icon_gr', 'my_account_icon_gr_shortcode');

function my_account_icon_gr_shortcode($atts){
  if(!is_user_logged_in()) return '';

  $atts = shortcode_atts([
    'redirect' => home_url('/'),
  ], $atts, 'account_icon_gr');

  $user = wp_get_current_user();
  $first = trim($user->first_name);
  if($first === '') $first = $user->display_name;
  if($first === '') $first = 'χρήστης';

  $logout_url = wp_logout_url( esc_url($atts['redirect']) );
  $icon_url = plugins_url( 'user.png', __FILE__ );

  ob_start(); ?>
  <span class="acct-wrap" aria-live="polite">
    <span class="acct-btn"
          role="button"
          aria-haspopup="true"
          aria-expanded="false"
          aria-label="<?php echo esc_attr(sprintf('Γεια σου, %s', $first)); ?>">
      <img src="<?php echo esc_url( $icon_url ); ?>" alt="" class="acct-img" />
    </span>
    <span class="acct-pop" role="dialog">
      <span class="acct-caret" aria-hidden="true"></span>
      <div class="acct-hello"><?php echo esc_html(sprintf('Γεια σου, %s', $first)); ?></div>
      <button type="button"
              class="acct-logout-btn"
              data-logout-url="<?php echo esc_url($logout_url); ?>">
        Αποσύνδεση
      </button>
    </span>
  </span>
  <?php
  return ob_get_clean();
}




/**
 * =========================================================
 * GERMAN SHORTCODES (same logic as other languages)
 * =========================================================
 */

/**
 * Shortcode: [auth_tabs_de]
 * German version of the auth tabs (register / login)
 * Redirect after login/registration: /de/de-e-learning/
 */
add_shortcode('auth_tabs_de', 'my_auth_tabs_de_shortcode');

function my_auth_tabs_de_shortcode($atts){
  $countries = my_get_countries_list();

  ob_start(); ?>
  <div class="auth-tabs et_pb_module" data-redirect="/de/de-e-learning/">
    <div class="auth-tab-buttons">
      <button type="button" class="active" data-tab="register">Konto erstellen</button>
      <button type="button" data-tab="login">Anmelden</button>
    </div>

    <!-- Registrierungsbereich -->
    <div id="panel-register" class="auth-panel active">
      <form id="form-register" autocomplete="on" novalidate>
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_first_name">Vorname</label>
            <input type="text" id="reg_first_name" name="first_name" required>
          </div>
          <div class="auth-field">
            <label for="reg_last_name">Nachname</label>
            <input type="text" id="reg_last_name" name="last_name" required>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_email">E-Mail-Adresse</label>
            <input type="email" id="reg_email" name="email" required>
          </div>
          <div class="auth-field">
            <label for="reg_username">Benutzername</label>
            <input type="text" id="reg_username" name="username" required>
          </div>
        </div>

        <!-- Land -->
        <div class="auth-field">
          <label for="reg_country">Land</label>
          <select id="reg_country" name="country" required>
            <?php foreach($countries as $code=>$name): ?>
              <option value="<?php echo esc_attr($code); ?>"><?php echo esc_html($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Zusätzliche Felder -->
        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_capacity">Rolle</label>
            <select id="reg_capacity" name="capacity" required>
              <option value="" selected>Wähle eine Rolle</option>
              <!-- values remain in EN -->
              <option value="Youth">Jugendliche/r</option>
              <option value="Youth Worker">Jugendarbeiter/in</option>
              <option value="Other">Andere</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_age_range">Altersgruppe</label>
            <select id="reg_age_range" name="age_range" required>
              <option value="" selected>Wähle eine Altersgruppe</option>
              <option value="16-18">16-18</option>
              <option value="19-24">19-24</option>
              <option value="25-30">25-30</option>
              <option value="31-35">31-35</option>
              <option value="36+">36+</option>
              <!-- value remains EN -->
              <option value="Prefer not to say">Möchte ich nicht angeben</option>
            </select>
          </div>

          <div class="auth-field">
            <label for="reg_gender">Geschlecht</label>
            <select id="reg_gender" name="gender" required>
              <option value="" selected>Wähle ein Geschlecht</option>
              <!-- values remain in EN -->
              <option value="Male">Männlich</option>
              <option value="Female">Weiblich</option>
              <option value="Non-binary">Nicht-binär</option>
              <option value="Other">Andere</option>
              <option value="Prefer not to say">Möchte ich nicht angeben</option>
            </select>
          </div>
        </div>

        <div class="auth-row">
          <div class="auth-field">
            <label for="reg_password">Passwort</label>
            <input type="password" id="reg_password" name="password" required minlength="6">
          </div>
          <div class="auth-field">
            <label for="reg_password2">Passwort bestätigen</label>
            <input type="password" id="reg_password2" name="password2" required minlength="6">
          </div>
        </div>

        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Konto erstellen</button>
        </div>
      </form>
    </div>

    <!-- Loginbereich -->
    <div id="panel-login" class="auth-panel">
      <form id="form-login" autocomplete="on" novalidate>
        <div class="auth-field">
          <label for="log_user">Benutzername oder E-Mail</label>
          <input type="text" id="log_user" name="log" required>
        </div>
        <div class="auth-field">
          <label for="log_pass">Passwort</label>
          <input type="password" id="log_pass" name="pwd" required>
        </div>
        <div class="auth-msg" aria-live="polite"></div>
        <div class="auth-actions">
          <button type="submit">Anmelden</button>
        </div>
      </form>
      <?php echo my_auth_tabs_render_forgot_password_form([
        'lang'              => 'de',
        'link'              => 'Passwort vergessen?',
        'help'              => 'Gib deine E-Mail-Adresse ein und wir senden dir einen Link zum Zurücksetzen des Passworts.',
        'email_label'       => 'E-Mail-Adresse',
        'email_placeholder' => 'name@email.com',
        'submit'            => 'Reset-Link senden',
        'cancel'            => 'Abbrechen',
      ]); ?>
    </div>
  </div>
  <?php
  return ob_get_clean();
}


/**
 * Shortcode: [account_icon_de]
 * German version of the account icon popup
 */
add_shortcode('account_icon_de', 'my_account_icon_de_shortcode');

function my_account_icon_de_shortcode($atts){
  if(!is_user_logged_in()) return '';

  $atts = shortcode_atts([
    'redirect' => home_url('/'),
  ], $atts, 'account_icon_de');

  $user = wp_get_current_user();
  $first = trim($user->first_name);
  if($first === '') $first = $user->display_name;
  if($first === '') $first = 'Nutzer';

  $logout_url = wp_logout_url( esc_url($atts['redirect']) );
  $icon_url = plugins_url( 'user.png', __FILE__ );

  ob_start(); ?>
  <span class="acct-wrap" aria-live="polite">
    <span class="acct-btn"
          role="button"
          aria-haspopup="true"
          aria-expanded="false"
          aria-label="<?php echo esc_attr(sprintf('Hallo, %s', $first)); ?>">
      <img src="<?php echo esc_url( $icon_url ); ?>" alt="" class="acct-img" />
    </span>
    <span class="acct-pop" role="dialog">
      <span class="acct-caret" aria-hidden="true"></span>
      <div class="acct-hello"><?php echo esc_html(sprintf('Hallo, %s', $first)); ?></div>
      <button type="button"
              class="acct-logout-btn"
              data-logout-url="<?php echo esc_url($logout_url); ?>">
        Abmelden
      </button>
    </span>
  </span>
  <?php
  return ob_get_clean();
}






/**
 * =========================================================
 * ADMIN: Registrants (List + Edit + CSV Export)
 * =========================================================
 */

add_action('admin_menu', 'my_registrants_admin_menu');
add_action('admin_post_my_registrants_export_csv', 'my_registrants_export_csv');
add_action('admin_post_my_registrants_save_edit', 'my_registrants_save_edit');

function my_registrants_admin_menu(){
  add_menu_page(
    'Registrants',
    'Registrants',
    'list_users',
    'my-registrants',
    'my_registrants_page',
    'dashicons-id',
    58
  );

  add_submenu_page(
    'my-registrants',
    'Edit Registrant',
    'Edit Registrant',
    'edit_users',
    'my-registrants-edit',
    'my_registrants_edit_page'
  );
}

function my_registrants_page(){
  if(!current_user_can('list_users')) wp_die('Insufficient permissions.');

  if(!class_exists('WP_List_Table')){
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
  }

  class My_Registrants_List_Table extends WP_List_Table {

    public function get_columns(){
      return [
        'name'     => 'Name',
        'surname'  => 'Surname',
        'email'    => 'Email',
        'username' => 'Username',
        'country'  => 'Country',
        'capacity' => 'Capacity',
        'age_range'=> 'Age Range',
        'gender'   => 'Gender',
      ];
    }

    public function column_name($item){
      $edit_url = admin_url('admin.php?page=my-registrants-edit&user_id=' . intval($item['ID']));
      $actions = [
        'edit' => '<a href="'.esc_url($edit_url).'">Edit</a>',
      ];
      return esc_html($item['name']) . $this->row_actions($actions);
    }

    public function column_default($item, $column_name){
      return isset($item[$column_name]) ? esc_html($item[$column_name]) : '';
    }

    public function prepare_items(){
      $columns = $this->get_columns();
      $hidden = [];
      $sortable = [];
      $this->_column_headers = [$columns, $hidden, $sortable];

      $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

      $args = [
        'number'  => 9999,
        'orderby' => 'ID',
        'order'   => 'DESC',
      ];

      if($search !== ''){
        $args['search'] = '*' . esc_attr($search) . '*';
        $args['search_columns'] = ['user_login','user_email','display_name'];
      }

      $users = get_users($args);

      $data = [];
      foreach($users as $u){
        $data[] = [
          'ID'       => $u->ID,
          'name'     => $u->first_name,
          'surname'  => $u->last_name,
          'email'    => $u->user_email,
          'username' => $u->user_login,
          'country'  => get_user_meta($u->ID, 'country', true),
          'capacity' => get_user_meta($u->ID, 'capacity', true),
          'age_range'=> get_user_meta($u->ID, 'age_range', true),
          'gender'   => get_user_meta($u->ID, 'gender', true),
        ];
      }

      $this->items = $data;
    }
  }

  $table = new My_Registrants_List_Table();
  $table->prepare_items();

  $export_url = wp_nonce_url(
    admin_url('admin-post.php?action=my_registrants_export_csv'),
    'my_registrants_export_csv'
  );

  echo '<div class="wrap">';
  echo '<h1 class="wp-heading-inline">Registrants</h1> ';
  echo '<a href="'.esc_url($export_url).'" class="page-title-action">Export CSV</a>';
  echo '<hr class="wp-header-end">';

  echo '<form method="get" style="margin-top:12px;">';
  echo '<input type="hidden" name="page" value="my-registrants" />';
  $table->search_box('Search', 'registrants-search');
  $table->display();
  echo '</form>';

  echo '</div>';
}

function my_registrants_edit_page(){
  if(!current_user_can('edit_users')) wp_die('Insufficient permissions.');

  $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
  if(!$user_id) wp_die('Missing user_id.');

  $u = get_user_by('id', $user_id);
  if(!$u) wp_die('User not found.');

  $country   = get_user_meta($user_id, 'country', true);
  $capacity  = get_user_meta($user_id, 'capacity', true);
  $age_range = get_user_meta($user_id, 'age_range', true);
  $gender    = get_user_meta($user_id, 'gender', true);

  $countries = my_get_countries_list();

  $action_url = admin_url('admin-post.php');
  $nonce = wp_create_nonce('my_registrants_save_edit');

  echo '<div class="wrap">';
  echo '<h1>Edit Registrant</h1>';

  echo '<form method="post" action="'.esc_url($action_url).'" style="max-width:720px;">';
  echo '<input type="hidden" name="action" value="my_registrants_save_edit">';
  echo '<input type="hidden" name="_wpnonce" value="'.esc_attr($nonce).'">';
  echo '<input type="hidden" name="user_id" value="'.intval($user_id).'">';

  echo '<table class="form-table" role="presentation"><tbody>';

  echo '<tr><th><label>First name</label></th><td><input class="regular-text" name="first_name" value="'.esc_attr($u->first_name).'"></td></tr>';
  echo '<tr><th><label>Last name</label></th><td><input class="regular-text" name="last_name" value="'.esc_attr($u->last_name).'"></td></tr>';
  echo '<tr><th><label>Email</label></th><td><input class="regular-text" name="email" value="'.esc_attr($u->user_email).'"></td></tr>';
  echo '<tr><th><label>Username</label></th><td><code>'.esc_html($u->user_login).'</code><br><span class="description">Username is read-only here.</span></td></tr>';

  echo '<tr><th><label>Country</label></th><td><select name="country">';
  foreach($countries as $code=>$name){
    echo '<option value="'.esc_attr($code).'" '.selected($country, $code, false).'>'.esc_html($name).'</option>';
  }
  echo '</select></td></tr>';

  echo '<tr><th><label>Capacity</label></th><td><select name="capacity">';
  $caps = ['Youth','Youth Worker','Other'];
  echo '<option value="">Select capacity</option>';
  foreach($caps as $c){
    echo '<option value="'.esc_attr($c).'" '.selected($capacity, $c, false).'>'.esc_html($c).'</option>';
  }
  echo '</select></td></tr>';

  echo '<tr><th><label>Age Range</label></th><td><select name="age_range">';
  $ages = ['16-18','19-24','25-30','31-35','36+','Prefer not to say'];
  echo '<option value="">Select age range</option>';
  foreach($ages as $a){
    echo '<option value="'.esc_attr($a).'" '.selected($age_range, $a, false).'>'.esc_html($a).'</option>';
  }
  echo '</select></td></tr>';

  echo '<tr><th><label>Gender</label></th><td><select name="gender">';
  $genders = ['Male','Female','Non-binary','Other','Prefer not to say'];
  echo '<option value="">Select gender</option>';
  foreach($genders as $g){
    echo '<option value="'.esc_attr($g).'" '.selected($gender, $g, false).'>'.esc_html($g).'</option>';
  }
  echo '</select></td></tr>';

  echo '</tbody></table>';

  submit_button('Save changes');

  echo '</form>';
  echo '</div>';
}

function my_registrants_save_edit(){
  if(!current_user_can('edit_users')) wp_die('Insufficient permissions.');
  check_admin_referer('my_registrants_save_edit');

  $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
  if(!$user_id) wp_die('Missing user_id.');

  $first = isset($_POST['first_name']) ? sanitize_text_field($_POST['first_name']) : '';
  $last  = isset($_POST['last_name']) ? sanitize_text_field($_POST['last_name']) : '';
  $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';

  $country   = isset($_POST['country']) ? sanitize_text_field($_POST['country']) : '';
  $capacity  = isset($_POST['capacity']) ? sanitize_text_field($_POST['capacity']) : '';
  $age_range = isset($_POST['age_range']) ? sanitize_text_field($_POST['age_range']) : '';
  $gender    = isset($_POST['gender']) ? sanitize_text_field($_POST['gender']) : '';

  $upd = wp_update_user([
    'ID'         => $user_id,
    'first_name' => $first,
    'last_name'  => $last,
    'user_email' => $email,
  ]);

  if(is_wp_error($upd)){
    wp_die($upd->get_error_message());
  }

  update_user_meta($user_id, 'country', $country);
  update_user_meta($user_id, 'capacity', $capacity);
  update_user_meta($user_id, 'age_range', $age_range);
  update_user_meta($user_id, 'gender', $gender);

  wp_safe_redirect(admin_url('admin.php?page=my-registrants'));
  exit;
}

function my_registrants_export_csv(){
  if(!current_user_can('list_users')) wp_die('Insufficient permissions.');
  check_admin_referer('my_registrants_export_csv');

  $users = get_users([
    'number'  => 99999,
    'orderby' => 'ID',
    'order'   => 'DESC',
  ]);

  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=registrants-' . date('Y-m-d') . '.csv');

  $out = fopen('php://output', 'w');

  // UTF-8 BOM for Excel compatibility
  fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

  fputcsv($out, ['Name','Surname','Email','Username','Country','Capacity','Age Range','Gender']);

  foreach($users as $u){
    fputcsv($out, [
      $u->first_name,
      $u->last_name,
      $u->user_email,
      $u->user_login,
      get_user_meta($u->ID, 'country', true),
      get_user_meta($u->ID, 'capacity', true),
      get_user_meta($u->ID, 'age_range', true),
      get_user_meta($u->ID, 'gender', true),
    ]);
  }

  fclose($out);
  exit;
}