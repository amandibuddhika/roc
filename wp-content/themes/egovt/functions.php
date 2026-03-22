<?php

	if(defined('EGOVT_URL') == false) 	define('EGOVT_URL', get_template_directory());
	if(defined('EGOVT_URI') == false) 	define('EGOVT_URI', get_template_directory_uri());

	load_theme_textdomain( 'egovt', EGOVT_URL . '/languages' );
	
	// require libraries, function
	require_once( EGOVT_URL.'/inc/init.php' );

	// Add js, css
	require_once( EGOVT_URL.'/extend/add_js_css.php' );
	
	// require walker menu
	require_once( EGOVT_URL.'/inc/ova_walker_nav_menu.php' );

	require_once( EGOVT_URL.'/inc/woo_init.php' );
	

	// register menu, widget
	require_once( EGOVT_URL.'/extend/register_menu_widget.php' );

	// require content
	require_once( EGOVT_URL.'/content/define_blocks_content.php' );
	
	// require breadcrumbs
	require_once( EGOVT_URL.'/extend/breadcrumbs.php' );

	// Hooks
	require_once( EGOVT_URL.'/inc/class_hook.php' );

	// Widgets
	require_once( EGOVT_URL.'/widgets/init.php' );

	// Metahox
	require_once( EGOVT_URL.'/metabox/init.php' );
	
	
	
	/* Customize */
	
	if( current_user_can('customize') ){
	    require_once( EGOVT_URL.'/customize/custom-control/google-font.php' );
	    require_once( EGOVT_URL.'/customize/custom-control/heading.php' );
	    require_once( EGOVT_URL.'/customize/class-customize.php' );
	}
	
    require_once( EGOVT_URL.'/customize/render-style.php' );
    
	
	// Require metabox
	if( is_admin() ){
		// Require TGM
		require_once( EGOVT_URL.'/install_resource/active_plugins.php' );		
	}

class GIVE_templates_loader2 {

	public function __construct() {
   	 	add_filter( 'template_include', array( $this, 'template_loader2' ) );
	}

	public function template_loader2( $template ) {

        $post_type = isset($_REQUEST['post_type'] ) ? $_REQUEST['post_type'] : get_post_type();
        
     	if( is_tax( 'give_forms_category' ) ||  (get_query_var( 'give_forms_category' ) != '') ){

            $paged = get_query_var('paged') ? get_query_var('paged') : '1';
            
            query_posts( '&give_forms_category='.get_query_var( 'give_forms_category' ).'&paged=' . $paged );
            get_template_part( 'content/content', 'taxonomy' );
            return false;
        }

      	if(  $post_type == 'give_forms' ){

			if (  is_post_type_archive( 'give_forms' )  ) { 

				get_template_part( 'archive', 'give_forms' );
				return false;

			} else if ( is_single() ) {

				get_template_part( 'give/single', 'give-form' );
				return false;

			}
		}

     	if ( $post_type !== 'give_forms' ){
			return $template;
		}

    }
}
// Step 1: Remove theme’s default footer
add_action('init', function() {
    remove_all_filters('egovt_render_footer');
});

// Step 2: Add custom footer text
add_filter('egovt_render_footer', function($content){
    return '&copy; 2026 Department of Registrar of Companies. All rights reserved.';
});



new GIVE_templates_loader2();

add_action('init', 'roc_handle_inquiry_form');

function roc_handle_inquiry_form() {
    if (!isset($_POST['roc_inquiry_form'])) {
        return;
    }

    global $wpdb;
    $table = $wpdb->prefix . 'inquiries';

    $data = [
        'full_name' => sanitize_text_field($_POST['full_name']),
        'email'     => sanitize_email($_POST['email']),
        'phone'     => sanitize_text_field($_POST['phone']),
        'subject'   => sanitize_text_field($_POST['subject']),
        'message'   => sanitize_textarea_field($_POST['message']),
    ];

    $wpdb->insert($table, $data);

    // Prevent resubmission on refresh
    wp_redirect(add_query_arg('success', '1', wp_get_referer()));
    exit;
}


/* =========================================
   Register Primary Menu
========================================= */
function roc_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'roc-theme'),
    ));
}
add_action('after_setup_theme', 'roc_register_menus');


/* =========================================
   Enqueue External Header CSS
========================================= */
function roc_enqueue_styles() {
    wp_enqueue_style(
        'roc-header-style',
        get_template_directory_uri() . '/css/header.css',
        array(),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'roc_enqueue_styles');
/* =========================================
Theme Supports
========================================= */
add_theme_support('post-thumbnails');
add_theme_support('title-tag');


/* =========================================
   Theme Supports
========================================= */
add_theme_support('post-thumbnails');
add_theme_support('title-tag');
function roc_contacts_styles() {
    wp_enqueue_style(
        'roc-contacts-css', // handle
        get_stylesheet_directory_uri() . '/css/table.css', // path to your CSS file
        array(), // dependencies
        filemtime(get_stylesheet_directory() . '/css/table.css') // version to prevent cache issues
    );
}

add_action('wp_enqueue_scripts', 'roc_contacts_styles');


// Enqueue ROC News CSS
function roc_news_enqueue_styles() {
    wp_enqueue_style(
        'roc-news-style',
        get_template_directory_uri() . '/css/news.css',
        array(),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'roc_news_enqueue_styles');

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css'
    );
});

add_action('wp_enqueue_scripts', 'roc_news_enqueue_styles');

add_action('wp_footer', function () { ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.roc-tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.roc-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.roc-tab-content').forEach(c => c.classList.remove('active'));

            this.classList.add('active');
            document.getElementById(this.dataset.tab).classList.add('active');
        });
    });
});
</script>
<?php });

function roc_media_enqueue_assets() {
    wp_enqueue_style(
        'roc-media-css',
        get_template_directory_uri() . '/assets/css/media.css',
        array(),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'roc_media_enqueue_assets');




// Custom shortcode to run PHP
//function intro_php_shortcode() {
	require_once(EGOVT_URL.'/customize/custom-control/myphp.php');
	//mytest(); 
//}
add_shortcode('my_intro', 'mytest');
add_shortcode('roc_contacts','roc_contacts');
add_shortcode('roc_divisions','roc_divisions');
add_shortcode('roc_news','roc_news');
add_shortcode('roc_pvtfees','roc_pvtfees');
add_shortcode('roc_gazete','roc_gazete');
add_shortcode('roc_acts','roc_acts');
add_shortcode('roc_pltdfees','roc_pltdfees');
add_shortcode('roc_regfees','roc_regfees');
add_shortcode('roc_pubfees','roc_pubfees');
add_shortcode('roc_societyfees','roc_societyfees');
add_shortcode('roc_media', 'roc_media');
add_shortcode('roc_ministers', 'roc_ministers');


function roc_fees_faq() {
    ob_start();
    ?>
    <div class="roc-faq">

        <div class="faq-item">
            <button class="faq-question">
                For registration of a private limited company
            </button>
            <div class="faq-answer">
                <?php echo do_shortcode('[roc_pvtfees]'); ?>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                For registration of a public limited company
            </button>
            <div class="faq-answer">
                <?php echo do_shortcode('[roc_pltdfees]'); ?>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Other registrations
            </button>
            <div class="faq-answer">
                <?php echo do_shortcode('[roc_regfees]'); ?>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                The Public Contract Act No. 3 of 1987
            </button>
            <div class="faq-answer">
                <?php echo do_shortcode('[roc_pubfees]'); ?>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Societies (Fees) Regulations
            </button>
            <div class="faq-answer">
                <?php echo do_shortcode('[roc_societyfees]'); ?>
            </div>
        </div>

    </div>

    <script>
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', () => {

            document.querySelectorAll('.faq-question').forEach(b => {
                if (b !== btn) b.classList.remove('active');
            });

            document.querySelectorAll('.faq-answer').forEach(ans => {
                if (ans !== btn.nextElementSibling) ans.style.display = 'none';
            });

            btn.classList.toggle('active');

            const answer = btn.nextElementSibling;
            answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('roc_fees_faq', 'roc_fees_faq');

function roc_faq_assets() {
    wp_enqueue_style(
        'roc-faq-style',
        get_stylesheet_directory_uri() . '/css/fees1.css',
        array(),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'roc_faq_assets');

function roc_contact_branches() {
    global $wpdb;

    $branches = $wpdb->get_results("SELECT * FROM roc_branches");

    if (!$branches) {
        return '<p>No branch information available.</p>';
    }

    ob_start();
    ?>
    <div class="roc-faq roc-branches">

        <?php foreach ($branches as $branch): ?>
            <div class="faq-item">

                <button type="button" class="faq-question">
                    <?php echo esc_html($branch->branch_name); ?>
                </button>

                <div class="faq-answer">
                    <?php
                    $divisions = $wpdb->get_results(
                        $wpdb->prepare(
                            "SELECT * FROM roc_divisions WHERE branch_id = %d",
                            $branch->id
                        )
                    );

                    if ($divisions): ?>
                        <table class="roc-contact-table">
                            <thead>
                                <tr>
                                    <th>Division</th>
                                    <th>Extension</th>
                                    <th>Direct</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($divisions as $div): ?>
                                    <tr>
                                        <td><?php echo esc_html($div->division_name); ?></td>
                                        <td><?php echo esc_html($div->extension); ?></td>
                                        <td><?php echo esc_html($div->direct_number); ?></td>
                                        <td>
                                            <a href="mailto:<?php echo esc_attr($div->email); ?>">
                                                <?php echo esc_html($div->email); ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No divisions found.</p>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>

    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('roc_contact_branches', 'roc_contact_branches');

// media gallery 
function roc_gallery_shortcode() {

    global $wpdb;

    // YOUR table name exactly as created
    $table = "roc_gallery";

    $results = $wpdb->get_results("SELECT * FROM $table ORDER BY event_date DESC");

    if (!$results) {
        return "<h3 style='text-align:center'>No images found in gallery</h3>";
    }

    ob_start();
?>

<style>

 :root {
      --primary-blue: #0b4f6c;       /* Dark Blue for headings & icons */
      --light-blue: #cce6f0;         /* Light Blue background */
      --card-bg: #e6f2f8;            /* Card background */
      --card-hover: #99d6eb;         /* Card hover background */
      --text-color: #033649;         /* Dark blue text */
    }
h1 {
      text-align: center;
      color: var(--primary-blue);
      margin-bottom: 50px;
      font-size: 2rem;
      font-weight: 700;
    }



.photo-gallery {
    max-width: 1200px;
    margin: 40px auto;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.gallery-card {
    background: #fff;
    cursor: pointer;
    border: 1px solid #ddd;
}

.gallery-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.gallery-card h3 {
    font-size: 16px;
    margin: 12px;
}

.gallery-card span {
    font-size: 14px;
    color: #555;
    margin: 0 12px 12px;
    display: block;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    z-index: 9999;
}

.modal-box {
    background: #fff;
    max-width: 950px;
    margin: 60px auto;
    padding: 20px;
    display: flex;
    gap: 20px;
    position: relative;
}

.modal-box img {
    width: 60%;
    height: 420px;
    object-fit: cover;
}

.modal-text {
    width: 40%;
}

.close {
    position: absolute;
    right: 15px;
    top: 10px;
    font-size: 30px;
    cursor: pointer;
}

@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: 1fr;
    }
    .modal-box {
        flex-direction: column;
    }
    .modal-box img,
    .modal-text {
        width: 100%;
    }
}
</style>

<div class="gov-header">
    
    <h1>Photo Gallery – Official Events & Activities</h1>
</div>

<div class="photo-gallery">
<div class="gallery-grid">

<?php
foreach ($results as $row):

    // Skip records with empty images
    if (empty($row->images)) continue;

    $imgArray = explode(",", $row->images);

    // Skip if no valid images
    if (count($imgArray) == 0) continue;

    $first = trim($imgArray[0]);

    $jsonImages = json_encode($imgArray, JSON_UNESCAPED_SLASHES);
?>

<div class="gallery-card" onclick='openGallery(
    <?php echo json_encode($row->title); ?>,
    <?php echo json_encode($row->description); ?>,
    <?php echo $jsonImages; ?>
)'>

    <img src="<?php echo esc_url($first); ?>">

    <h3><?php echo esc_html($row->title); ?></h3>

    <span>
    <?php
        if (!empty($row->event_date))
            echo date("F d, Y", strtotime($row->event_date));
        else
            echo "No date available";
    ?>
    </span>

</div>

<?php endforeach; ?>

</div>
</div>

<!-- MODAL -->
<div id="galleryModal" class="modal">
<div class="modal-box">
    <span class="close" onclick="closeGallery()">&times;</span>

    <img id="modalImage">

    <div class="modal-text">
        <h2 id="modalTitle"></h2>
        <p id="modalDesc"></p>

        <div class="nav-btns">
            <button onclick="prevImage()">❮ Previous</button>
            <button onclick="nextImage()">Next ❯</button>
        </div>
    </div>
</div>
</div>

<script>
let images = [];
let index = 0;

function openGallery(title, desc, imgs) {
    images = imgs;
    index = 0;

    document.getElementById("modalTitle").innerText = title;
    document.getElementById("modalDesc").innerText = desc;
    document.getElementById("modalImage").src = images[index];

    document.getElementById("galleryModal").style.display = "block";
}

function closeGallery() {
    document.getElementById("galleryModal").style.display = "none";
}

function nextImage() {
    index = (index + 1) % images.length;
    document.getElementById("modalImage").src = images[index];
}

function prevImage() {
    index = (index - 1 + images.length) % images.length;
    document.getElementById("modalImage").src = images[index];
}
</script>

<?php
return ob_get_clean();
}

add_shortcode("roc_gallery", "roc_gallery_shortcode");


function roc_news_home() {

    global $wpdb;
    $table_name = 'roc_news';

    $news = $wpdb->get_results(
        "SELECT title, summary, image, published_date
         FROM $table_name
         ORDER BY published_date DESC
         LIMIT 3",
        ARRAY_A
    );

    if (empty($news)) {
        return "<p>No news found.</p>";
    }

    ob_start(); ?>

    <div class="roc-news-grid">

        <?php foreach ($news as $row): ?>

            <?php
            $image = trim($row['image']);

            if (!empty($image)) {
                if (strpos($image, '/') === false) {
                    $img_url = get_template_directory_uri() . '/images/' . $image;
                } else {
                    $img_url = get_template_directory_uri() . '/' . ltrim($image, '/');
                }
            } else {
                $img_url = get_template_directory_uri() . '/images/no-image.jpg';
            }
            ?>

            <article class="roc-news-card">
                <div class="roc-news-image">
                    <img src="<?php echo esc_url($img_url); ?>" alt="News Image">
                </div>

                <div class="roc-news-content">
                    <h3><?php echo esc_html($row['title']); ?></h3>
                    <p><?php echo esc_html($row['summary']); ?></p>
                </div>
            </article>

        <?php endforeach; ?>

    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('roc_news_home', 'roc_news_home');

add_action('after_setup_theme', 'register_primary_menu');
function register_primary_menu() {
  register_nav_menu('primary', __('Primary Menu'));
}
add_action('after_setup_theme', 'register_primary_menu');
// Create table on theme activation
function create_inquiries_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_inquiries'; // e.g., wp_contact_inquiries

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        email varchar(255) NOT NULL,
        phone varchar(50) NULL,
        subject varchar(255) NOT NULL,
        message text NOT NULL,
        submitted_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('after_switch_theme', 'create_inquiries_table');
add_action('wp_ajax_live_search', 'live_search');
add_action('wp_ajax_nopriv_live_search', 'live_search');

function live_search() {

    $search_term = sanitize_text_field($_GET['term']);

    global $wpdb;

    $results = $wpdb->get_results("
        SELECT ID, post_title 
        FROM $wpdb->posts
        WHERE post_status = 'publish'
        AND post_type IN ('post','page')
        AND post_title LIKE '%$search_term%'
        LIMIT 10
    ");

    if($results) {
        foreach($results as $row) {
            echo '<a href="'.get_permalink($row->ID).'">'.$row->post_title.'</a>';
        }
    } else {
        echo '<a>No results found</a>';
    }

    die();
}
function registrar_form() {
    global $wpdb;
    // FIX: Removed the trailing space inside the quotes
    $table_name = 'inquiries'; 
    $message_status = "";

    // Handle Form Submission
    if (isset($_POST['registrar_submit'])) {
        $full_name    = sanitize_text_field($_POST['full_name']);
        $email        = sanitize_email($_POST['email']);
        $inquiry_type = sanitize_text_field($_POST['inquiry_type']);
        $message      = sanitize_textarea_field($_POST['message']);

        // Insert into database
        $inserted = $wpdb->insert($table_name, array(
            'full_name'    => $full_name,
            'email'        => $email,
            'inquiry_type' => $inquiry_type,
            'message'      => $message
        ));

        if ($inserted) {
            $message_status = "success";
        } else {
            $message_status = "error";
        }
    }

    ob_start();
    ?>
    <style>
        .roc-container { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); font-family: sans-serif; border: 1px solid #ddd; }
        .roc-alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; font-weight: bold; }
        .roc-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .roc-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .roc-form label { display: block; font-weight: bold; margin-bottom: 5px; color: #003366; }
        .roc-form input, .roc-form select, .roc-form textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .roc-btn { background: #003366; color: white; border: none; padding: 12px; cursor: pointer; width: 100%; font-size: 16px; border-radius: 4px; transition: 0.3s; }
        .roc-btn:hover { background: #002244; }
    </style>

    <div class="roc-container">
        <?php if($message_status === "success"): ?>
            <div class="roc-alert roc-success">✅ Inquiry submitted successfully!</div>
        <?php elseif($message_status === "error"): ?>
            <div class="roc-alert roc-error">❌ Database error. Please check if table 'inquiries' exists.</div>
        <?php endif; ?>

        <form method="POST" class="roc-form">
            <label>Full Name / Company Name</label>
            <input type="text" name="full_name" required>
            
            <label>Email Address</label>
            <input type="email" name="email" required>
            
            <label>Inquiry Type</label>
            <select name="inquiry_type">
                <option value="General">General Inquiry</option>
                <option value="Registration">Company Registration</option>
                <option value="Returns">Annual Returns</option>
            </select>
            
            <label>Your Message</label>
            <textarea name="message" rows="4" required></textarea>
            
            <button type="submit" name="registrar_submit" class="roc-btn">Submit Inquiry</button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('registrar_form', 'registrar_form');