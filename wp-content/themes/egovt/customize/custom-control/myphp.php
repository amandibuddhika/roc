<?php
function mytest() {
 echo "<p>Hello! hello <strong>amandi</strong>.</p>";
echo "<p>I am a <strong>IT</strong> from <strong>sri lanka</strong>.</p>";
}

//roc contacts
function roc_contacts(){
    

$_designation = "Designation";
$_name = "Name";
$_telephone = "Telephone";
$_fax = "fax";
$_email = "email";

global $wpdb; // WordPress database object

    // Table name (change 'intro' if your table name is different)
    $table_name = $wpdb->prefix . 'roc_contacts';

   

	
	 
		$query = "SELECT designation,name, telephone,fax,email , domain FROM `roc_contacts` WHERE is_active=1 Order by dis_order";
		$_designation = "Designation";
		$_name = "Name";
		$_telephone = "Telephone";
		$_fax = "fax";
		$_email = "E-Mail";
		$normalCSS = "roc_normal_text_e";
		$normalBoldCSS = "roc_normal_text_bold_e";
		$headingCSS = "roc_heading_text_e";
		$smallCSS = "roc_small_text_e";
			
         // Get data from database
    $results = $wpdb->get_results($query,ARRAY_A);
echo "<table style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);' cellspacing='0' cellpadding='0' border='0'>";
	

	//Main table for decision headings
	echo "<table class='member-list' style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'><colgroup> <col style='width: auto;' width='auto' /> <col style='width: auto;' width='auto' /> <col style='width: auto;' width='auto' /> </colgroup>";
	echo "<tbody>";
	echo "<tr id=".$normalCSS." 'style='height:15pt; background:#f9f9f9; color:#333; font-size:14px;''>";
	echo "<th class='xl69' style='height: 15pt; border-top: medium none;' height='20;'>$_designation</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_name</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_telephone</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_fax</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_email</th>";
	echo "</tr>";

if ($results) {
        foreach ($results as $row) 
	{
		echo "<tr id=".$normalCSS." style='height: 15pt;'>";
		echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>{$row['designation']}</td>";
		echo "<td class='xl69'>{$row['name']}</td>";
		echo "<td class='xl69'>{$row['telephone']}</td>";
		echo "<td class='xl69'>{$row['fax']}</td>";

		if (trim($row['email']) != "") {
    echo "<td class='xl69'>{$row['email']} 
          <img style='display:inline; height:12px; width:12px; vertical-align:middle;' 
               src='" . get_template_directory_uri() . "/images/sign.png' />
          {$row['domain']}</td>";
} else {
    echo "<td> </td>";
}
echo "</tr>";
    }
}
echo "</tbody>";
echo "</table>";
}

function roc_divisions() {

    global $wpdb;

    $table_name = 'roc_divisions'; // no WP prefix

    $query = "
        SELECT division_name, telephone, intercom, fax, email
        FROM $table_name
        ORDER BY division_name ASC
    ";

    $results = $wpdb->get_results($query, ARRAY_A);

    if (empty($results)) {
        return "<p>No divisions found.</p>";
    }

    ob_start(); ?>

    <table style="width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff;">
        <thead>
            <tr style="background:#f4f4f4;">
                <th>Division</th>
                <th>Telephone</th>
                <th>Intercom</th>
                <th>Fax</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($results as $row): ?>
            <tr>
                <td style="padding:10px; border-bottom:1px solid #ddd;">
                    <?php echo esc_html($row['division_name']); ?>
                </td>
                <td><?php echo esc_html($row['telephone']); ?></td>
                <td><?php echo esc_html($row['intercom']); ?></td>
                <td><?php echo esc_html($row['fax']); ?></td>
                <td><?php echo esc_html($row['email']); ?></td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

    <?php
    return ob_get_clean();
}
//executive staff

//executive staff

function roc_staff() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'executive_staff';

    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $table_name = 'executive_staff';
    }

    $results = $wpdb->get_results(
        "SELECT name, designation, qualification, image FROM $table_name ORDER BY id ASC",
        ARRAY_A
    );

    if (!$results) return '<p>No staff found.</p>';

    ob_start();
    ?>
    <div class="staff-container my-5">
        <?php foreach ($results as $index => $row): 
            $img_url = !empty($row['image']) 
                ? get_template_directory_uri() . '/images/' . $row['image'] 
                : get_template_directory_uri() . '/images/default.png';
        ?>
            <div class="staff-row <?php echo ($index % 2 === 0) ? 'left-img' : 'right-img'; ?> mb-5 d-flex align-items-center flex-wrap shadow-sm p-3 rounded">
                <div class="staff-photo" style="flex:1; min-width:200px; text-align:center;">
                    <img src="<?php echo esc_url($img_url); ?>" 
                         alt="<?php echo esc_attr($row['name']); ?>" 
                         style="width:180px; height:180px; object-fit:cover; border-radius:50%; border:5px solid #00008B;">
                </div>
                <div class="staff-info" style="flex:2; padding:20px;">
                    <h3 style="margin-bottom:5px; font-weight:bold; font-size:24px;"><?php echo esc_html($row['name']); ?></h3>
                    <p style="margin-bottom:5px; font-weight:bold; font-size:18px; color:#333;"><?php echo esc_html($row['designation']); ?></p>
                    <p style="margin-bottom:0; font-size:16px; color:#4CAF50; font-style:italic;"><?php echo esc_html($row['qualification']); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <style>
        .staff-row.left-img .staff-photo { order: 0; }
        .staff-row.left-img .staff-info { order: 1; }

        .staff-row.right-img .staff-photo { order: 1; }
        .staff-row.right-img .staff-info { order: 0; }

        @media (max-width: 768px) {
            .staff-row { flex-direction: column !important; text-align:center; }
            .staff-row .staff-photo, .staff-row .staff-info { order: 0 !important; padding:10px 0; }
        }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('roc_staff', 'roc_staff');

// roc news
function roc_news() {

    global $wpdb;
    $table_name = 'roc_news';

    $news = $wpdb->get_results(
        "SELECT title, summary, image, published_date 
         FROM $table_name 
         ORDER BY published_date DESC",
        ARRAY_A
    );

    if (empty($news)) {
        return "<p>No news found.</p>";
    }

    ob_start();
?>

<style>
.roc-news-section{
    max-width:1200px;
    margin:0 auto;
    padding:40px 20px;
}

.gov-header{
    width:100%;
    text-align:center;
    margin:0 auto 50px auto;
}

.gov-header h1{
    color:#0b4f6c;
    font-size:36px;
    font-weight:700;
    margin:0;
}

.roc-news-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;
}
</style>

<section class="roc-news-section">

<div class="gov-header">
<h1>News & Notices</h1>
</div>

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
<img src="<?php echo esc_url($img_url); ?>" alt="News Image" loading="lazy">

<span class="roc-news-date">
<?php echo date('F d, Y', strtotime($row['published_date'])); ?>
</span>
</div>

<div class="roc-news-content">

<div class="roc-news-meta">
<span>In Development</span>
<span>💬 Comment off</span>
</div>

<h3><?php echo esc_html($row['title']); ?></h3>

<p><?php echo esc_html($row['summary']); ?></p>

</div>

</article>

<?php endforeach; ?>

</div>
</section>

<?php
return ob_get_clean();
}

add_shortcode('roc_news', 'roc_news');

// roc gazette
function roc_gazete(){
    

$_name= "gazette_name";
$_no = "gazette_no";
$_date = "date";
$_details = "details";
$_downloads = "downloads";

global $wpdb; // WordPress database object

    // Table name (change 'intro' if your table name is different)
    $table_name = $wpdb->prefix . 'roc_gazete';

   

	
	 
		$query = "SELECT gazette_name ,gazette_no, date,details ,downloads FROM `roc_gazete` ";
		$_name= "gazette_name";
$_no = "gazette_no";
$_date = "date";
$_details = "details";
$_downloads = "downloads";
		$normalCSS = "roc_normal_text_e";
		$normalBoldCSS = "roc_normal_text_bold_e";
		$headingCSS = "roc_heading_text_e";
		$smallCSS = "roc_small_text_e";
			
         // Get data from database
    $results = $wpdb->get_results($query,ARRAY_A);
echo "<table style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);' cellspacing='0' cellpadding='0' border='0'>";
	

	//Main table for decision headings
	echo "<table class='member-list' style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'><colgroup> <col style='width: auto;' width='auto' /> <col style='width: auto;' width='auto' /> <col style='width: auto;' width='auto' /> </colgroup>";
	echo "<tbody>";
	echo "<tr id=".$normalCSS." 'style='height:15pt; background:#f9f9f9; color:#333; font-size:14px;''>";
	echo "<th class='xl69' style='height: 15pt; border-top: medium none;' height='20;'>$_name</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_no</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_date</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_details</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_downloads</th>";
	echo "</tr>";

if ($results) {
        foreach ($results as $row) 
	{
		echo "<tr id=".$normalCSS." style='height: 15pt;'>";
		echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>{$row['gazette_name']}</td>";
		echo "<td class='xl69'>{$row['gazette_no']}</td>";
		echo "<td class='xl69'>{$row['date']}</td>";
		echo "<td class='xl69'>{$row['details']}</td>";
        		echo "<td class='xl69'>{$row['downloads']}</td>";


		
		echo "</tr>";
	}
}
echo "</tbody>";
echo "</table>";
}

//roc_pvtfees
function roc_pvtfees(){

$_service= "service";
$_cost= "cost";

global $wpdb; // WordPress database object

$table_name = $wpdb->prefix . 'roc_pvtfees';

$query = "SELECT service,cost FROM `roc_pvtfees` ";

$_service= "service";
$_cost = "cost";

$normalCSS = "roc_normal_text_e";
$normalBoldCSS = "roc_normal_text_bold_e";
$headingCSS = "roc_heading_text_e";
$smallCSS = "roc_small_text_e";

$results = $wpdb->get_results($query,ARRAY_A);

/* 🔽 Bootstrap container + card ADDED */
echo "<div class='container my-4'>";
echo "<div class='card shadow-sm'>";
echo "<div class='card-body p-0'>";

/* 🔽 table-responsive ADDED */
echo "<div class='table-responsive'>";

/* 🔽 Bootstrap table classes ADDED */
echo "<table class='table table-bordered table-hover align-middle' 
       style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);'
       cellspacing='0' cellpadding='0' border='0'>";

/* 🔽 Your existing second table (kept) */
echo "<table class='member-list table table-striped' 
       style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'>
       <colgroup>
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
       </colgroup>";

echo "<tbody>";

/* 🔽 Bootstrap header style ADDED */
echo "<tr id=".$normalCSS." style='height:15pt; background:#f8f9fa; color:#333; font-size:14px;'>";
echo "<th class='xl69 fw-bold'>$_service</th>";
echo "<th class='xl69 fw-bold text-end'>$_cost</th>";
echo "</tr>";

if ($results) {
    foreach ($results as $row) {

        /* 🔽 table row hover effect comes from Bootstrap */
        echo "<tr id=".$normalCSS." style='height: 15pt;'>";

        echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>
                {$row['service']}
              </td>";

        /* 🔽 Right aligned cost */
        echo "<td class='xl69 text-end fw-semibold'>
                {$row['cost']}
              </td>";

        echo "</tr>";
    }
}

echo "</tbody>";
echo "</table>";   // member-list table
echo "</table>";   // main table
echo "</div>";     // table-responsive
echo "</div>";     // card-body
echo "</div>";     // card
echo "</div>";     // container

}
//rocpltd
function roc_pltdfees(){

$_service= "service";
$_cost= "cost";

global $wpdb; // WordPress database object

$table_name = $wpdb->prefix . 'roc_pltdfees';

$query = "SELECT service,cost FROM `roc_pltdfees` ";

$_service= "service";
$_cost = "cost";

$normalCSS = "roc_normal_text_e";
$normalBoldCSS = "roc_normal_text_bold_e";
$headingCSS = "roc_heading_text_e";
$smallCSS = "roc_small_text_e";

$results = $wpdb->get_results($query,ARRAY_A);

/* 🔽 Bootstrap container + card ADDED */
echo "<div class='container my-4'>";
echo "<div class='card shadow-sm'>";
echo "<div class='card-body p-0'>";

/* 🔽 table-responsive ADDED */
echo "<div class='table-responsive'>";

/* 🔽 Bootstrap table classes ADDED */
echo "<table class='table table-bordered table-hover align-middle' 
       style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);'
       cellspacing='0' cellpadding='0' border='0'>";

/* 🔽 Your existing second table (kept) */
echo "<table class='member-list table table-striped' 
       style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'>
       <colgroup>
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
       </colgroup>";

echo "<tbody>";

/* 🔽 Bootstrap header style ADDED */
echo "<tr id=".$normalCSS." style='height:15pt; background:#f8f9fa; color:#333; font-size:14px;'>";
echo "<th class='xl69 fw-bold'>$_service</th>";
echo "<th class='xl69 fw-bold text-end'>$_cost</th>";
echo "</tr>";

if ($results) {
    foreach ($results as $row) {

        /* 🔽 table row hover effect comes from Bootstrap */
        echo "<tr id=".$normalCSS." style='height: 15pt;'>";

        echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>
                {$row['service']}
              </td>";

        /* 🔽 Right aligned cost */
        echo "<td class='xl69 text-end fw-semibold'>
                {$row['cost']}
              </td>";

        echo "</tr>";
    }
}

echo "</tbody>";
echo "</table>";   // member-list table
echo "</table>";   // main table
echo "</div>";     // table-responsive
echo "</div>";     // card-body
echo "</div>";     // card
echo "</div>";     // container

}

//roc other regulations fees
function roc_regfees(){

$_service= "service";
$_cost= "cost";

global $wpdb; // WordPress database object

$table_name = $wpdb->prefix . 'roc_regfees';

$query = "SELECT service,cost FROM `roc_regfees` ";

$_service= "service";
$_cost = "cost";

$normalCSS = "roc_normal_text_e";
$normalBoldCSS = "roc_normal_text_bold_e";
$headingCSS = "roc_heading_text_e";
$smallCSS = "roc_small_text_e";

$results = $wpdb->get_results($query,ARRAY_A);

/* 🔽 Bootstrap container + card ADDED */
echo "<div class='container my-4'>";
echo "<div class='card shadow-sm'>";
echo "<div class='card-body p-0'>";

/* 🔽 table-responsive ADDED */
echo "<div class='table-responsive'>";

/* 🔽 Bootstrap table classes ADDED */
echo "<table class='table table-bordered table-hover align-middle' 
       style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);'
       cellspacing='0' cellpadding='0' border='0'>";

/* 🔽 Your existing second table (kept) */
echo "<table class='member-list table table-striped' 
       style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'>
       <colgroup>
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
       </colgroup>";

echo "<tbody>";

/* 🔽 Bootstrap header style ADDED */
echo "<tr id=".$normalCSS." style='height:15pt; background:#f8f9fa; color:#333; font-size:14px;'>";
echo "<th class='xl69 fw-bold'>$_service</th>";
echo "<th class='xl69 fw-bold text-end'>$_cost</th>";
echo "</tr>";

if ($results) {
    foreach ($results as $row) {

        /* 🔽 table row hover effect comes from Bootstrap */
        echo "<tr id=".$normalCSS." style='height: 15pt;'>";

        echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>
                {$row['service']}
              </td>";

        /* 🔽 Right aligned cost */
        echo "<td class='xl69 text-end fw-semibold'>
                {$row['cost']}
              </td>";

        echo "</tr>";
    }
}

echo "</tbody>";
echo "</table>";   // member-list table
echo "</table>";   // main table
echo "</div>";     // table-responsive
echo "</div>";     // card-body
echo "</div>";     // card
echo "</div>";     // container

}

//roc the public contract act no 3 of 1987
function roc_pubfees(){

$_service= "service";
$_cost= "cost";

global $wpdb; // WordPress database object

$table_name = $wpdb->prefix . 'roc_pubfees';

$query = "SELECT service,cost FROM `roc_pubfees` ";

$_service= "service";
$_cost = "cost";

$normalCSS = "roc_normal_text_e";
$normalBoldCSS = "roc_normal_text_bold_e";
$headingCSS = "roc_heading_text_e";
$smallCSS = "roc_small_text_e";

$results = $wpdb->get_results($query,ARRAY_A);

/* 🔽 Bootstrap container + card ADDED */
echo "<div class='container my-4'>";
echo "<div class='card shadow-sm'>";
echo "<div class='card-body p-0'>";

/* 🔽 table-responsive ADDED */
echo "<div class='table-responsive'>";

/* 🔽 Bootstrap table classes ADDED */
echo "<table class='table table-bordered table-hover align-middle' 
       style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);'
       cellspacing='0' cellpadding='0' border='0'>";

/* 🔽 Your existing second table (kept) */
echo "<table class='member-list table table-striped' 
       style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'>
       <colgroup>
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
       </colgroup>";

echo "<tbody>";

/* 🔽 Bootstrap header style ADDED */
echo "<tr id=".$normalCSS." style='height:15pt; background:#f8f9fa; color:#333; font-size:14px;'>";
echo "<th class='xl69 fw-bold'>$_service</th>";
echo "<th class='xl69 fw-bold text-end'>$_cost</th>";
echo "</tr>";

if ($results) {
    foreach ($results as $row) {

        /* 🔽 table row hover effect comes from Bootstrap */
        echo "<tr id=".$normalCSS." style='height: 15pt;'>";

        echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>
                {$row['service']}
              </td>";

        /* 🔽 Right aligned cost */
        echo "<td class='xl69 text-end fw-semibold'>
                {$row['cost']}
              </td>";

        echo "</tr>";
    }
}

echo "</tbody>";
echo "</table>";   // member-list table
echo "</table>";   // main table
echo "</div>";     // table-responsive
echo "</div>";     // card-body
echo "</div>";     // card
echo "</div>";     // container

}

// society fees
//roc the public contract act no 3 of 1987
function roc_societyfees(){

$_service= "service";
$_cost= "cost";

global $wpdb; // WordPress database object

$table_name = $wpdb->prefix . 'roc_societyfees';

$query = "SELECT service,cost FROM `roc_societyfees` ";

$_service= "service";
$_cost = "cost";

$normalCSS = "roc_normal_text_e";
$normalBoldCSS = "roc_normal_text_bold_e";
$headingCSS = "roc_heading_text_e";
$smallCSS = "roc_small_text_e";

$results = $wpdb->get_results($query,ARRAY_A);

/* 🔽 Bootstrap container + card ADDED */
echo "<div class='container my-4'>";
echo "<div class='card shadow-sm'>";
echo "<div class='card-body p-0'>";

/* 🔽 table-responsive ADDED */
echo "<div class='table-responsive'>";

/* 🔽 Bootstrap table classes ADDED */
echo "<table class='table table-bordered table-hover align-middle' 
       style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);'
       cellspacing='0' cellpadding='0' border='0'>";

/* 🔽 Your existing second table (kept) */
echo "<table class='member-list table table-striped' 
       style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'>
       <colgroup>
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
           <col style='width: auto;' width='auto' />
       </colgroup>";

echo "<tbody>";

/* 🔽 Bootstrap header style ADDED */
echo "<tr id=".$normalCSS." style='height:15pt; background:#f8f9fa; color:#333; font-size:14px;'>";
echo "<th class='xl69 fw-bold'>$_service</th>";
echo "<th class='xl69 fw-bold text-end'>$_cost</th>";
echo "</tr>";

if ($results) {
    foreach ($results as $row) {

        /* 🔽 table row hover effect comes from Bootstrap */
        echo "<tr id=".$normalCSS." style='height: 15pt;'>";

        echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>
                {$row['service']}
              </td>";

        /* 🔽 Right aligned cost */
        echo "<td class='xl69 text-end fw-semibold'>
                {$row['cost']}
              </td>";

        echo "</tr>";
    }
}

echo "</tbody>";
echo "</table>";   // member-list table
echo "</table>";   // main table
echo "</div>";     // table-responsive
echo "</div>";     // card-body
echo "</div>";     // card
echo "</div>";     // container

}

//roc acts
// roc gazette
function roc_acts(){
    

$_name= "act_name";
$_no = "act_no";
$_date = "date";
$_details = "detail";
$_downloads = "download";

global $wpdb; // WordPress database object

    // Table name (change 'intro' if your table name is different)
    $table_name = $wpdb->prefix . 'roc_acts';

   

	
	 
		$query = "SELECT act_name ,act_no, date,detail ,download FROM `roc_acts` ";
		$_name= "act_name";
$_no = "act_no";
$_date = "date";
$_details = "detail";
$_downloads = "download";
		$normalCSS = "roc_normal_text_e";
		$normalBoldCSS = "roc_normal_text_bold_e";
		$headingCSS = "roc_heading_text_e";
		$smallCSS = "roc_small_text_e";
			
         // Get data from database
    $results = $wpdb->get_results($query,ARRAY_A);
echo "<table style='width:98%; margin:30px auto; border-collapse:collapse; font-family:Arial,sans-serif; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.08);' cellspacing='0' cellpadding='0' border='0'>";
	

	//Main table for decision headings
	echo "<table class='member-list' style='width: 98%; margin: auto;' cellspacing='0' cellpadding='0' border='0'><colgroup> <col style='width: auto;' width='auto' /> <col style='width: auto;' width='auto' /> <col style='width: auto;' width='auto' /> </colgroup>";
	echo "<tbody>";
	echo "<tr id=".$normalCSS." 'style='height:15pt; background:#f9f9f9; color:#333; font-size:14px;''>";
	echo "<th class='xl69' style='height: 15pt; border-top: medium none;' height='20;'>$_name</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_no</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_date</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_details</th>";
	echo "<th class='xl69' style='border-top: medium none; border-left: medium none;'>$_downloads</th>";
	echo "</tr>";

if ($results) {
        foreach ($results as $row) 
	{
		echo "<tr id=".$normalCSS." style='height: 15pt;'>";
		echo "<td class='xl69' style='padding:10px; border-bottom:1px solid #e0e0e0; font-size:14px;'>{$row['act_name']}</td>";
		echo "<td class='xl69'>{$row['act_no']}</td>";
		echo "<td class='xl69'>{$row['date']}</td>";
		echo "<td class='xl69'>{$row['detail']}</td>";
        		echo "<td class='xl69'>{$row['download']}</td>";


		
		echo "</tr>";
	}
}
echo "</tbody>";
echo "</table>";
}

// roc download switcher 

function download_page_switcher() {

    // Get selected category from URL
    $view = isset($_GET['view']) ? sanitize_text_field($_GET['view']) : '';

    // Available categories
    $categories = ['acts','gazette','procurement','vacancies','forms'];

    ob_start();
    echo '<div class="download-page-wrapper">';

    // Category Tabs
    echo '<div class="category-tabs">';
    foreach($categories as $cat){
        $active = ($view == $cat) ? 'active' : '';
        echo '<a class="tab '.$active.'" href="?view='.$cat.'">'.ucfirst($cat).'</a> ';
    }
    echo '</div>';

    // Check if a category is selected
    if (!empty($view) && in_array($view, $categories)) {

        global $wpdb;
        $table = 'roc_downloads';

        // Normalize common plural values
        if ($view == 'vacancies') {
            $view = 'vacancy';
        }
        if ($view == 'procurement') {
            $view = 'procurement_notices';
        }

        // Get all rows for this category
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table WHERE category = %s ORDER BY publish_date DESC",
                $view
            ),
            ARRAY_A
        );

        if ($results) {

            echo "<table class='custom-download-table'>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Ref No</th>
                            <th>Date</th>
                            <th>Details</th>
                            <th>Download</th>
                        </tr>
                    </thead>
                    <tbody>";

            $pdf_base_url = get_site_url() . '/wp-content/uploads/file/';
            $pdf_icon = '<img src="' . get_stylesheet_directory_uri() . '/images/PDF_30915.png" style="width:16px; margin-right:4px;" />';

            foreach ($results as $row) {

                echo "<tr>";
                echo "<td>" . esc_html($row['title']) . "</td>";
                echo "<td>" . esc_html($row['reference_no']) . "</td>";
                echo "<td>" . esc_html($row['publish_date']) . "</td>";
                echo "<td>" . esc_html($row['details']) . "</td>";

                echo "<td>";
                // EN PDF
                if (!empty($row['file_en']) && file_exists(WP_CONTENT_DIR.'/uploads/file/'.$row['file_en'])) {
                    echo "<a class='lang-btn en' href='" . esc_url($pdf_base_url . $row['file_en']) . "' target='_blank'>{$pdf_icon}EN</a> ";
                }
                // SI PDF
                if (!empty($row['file_si']) && file_exists(WP_CONTENT_DIR.'/uploads/file/'.$row['file_si'])) {
                    echo "<a class='lang-btn si' href='" . esc_url($pdf_base_url . $row['file_si']) . "' target='_blank'>{$pdf_icon}SI</a> ";
                }
                // TA PDF
                if (!empty($row['file_ta']) && file_exists(WP_CONTENT_DIR.'/uploads/file/'.$row['file_ta'])) {
                    echo "<a class='lang-btn ta' href='" . esc_url($pdf_base_url . $row['file_ta']) . "' target='_blank'>{$pdf_icon}TA</a> ";
                }
                // Show message if no PDF
                if (empty($row['file_en']) && empty($row['file_si']) && empty($row['file_ta'])) {
                    echo "<span style='color:red;'>No PDF available</span>";
                }

                echo "</td>";
                echo "</tr>";
            }

            echo "</tbody></table>";

        } else {
            echo "<p>No records found in this category.</p>";
        }

    } else {
        echo "<p>Please select a category.</p>";
    }

    echo '</div>';
    return ob_get_clean();
}
add_shortcode('download_switcher', 'download_page_switcher');


// roc gallery
function roc_ministers() {

    global $wpdb;

    $lang = get_locale();

    if ($lang === 'si_LK') {
        $name = 'p.PName_s';
        $designation = 'pos.FullDesignation_s';
    } elseif ($lang === 'ta_IN') {
        $name = 'p.PName_t';
        $designation = 'pos.FullDesignation_t';
    } else {
        $name = 'p.PName';
        $designation = 'pos.FullDesignation';
    }

    $query = "
        SELECT 
            $name AS person_name,
            p.photo_Name,
            $designation AS designation
        FROM roc_position pos
        LEFT JOIN roc_persons p ON pos.PNo = p.PNo
        WHERE pos.publish = 1
        AND pos.DNo IN ('01','02','03')
        ORDER BY pos.DOrder, pos.DNo
    ";

    $rows = $wpdb->get_results($query);

    if (empty($rows)) {
        return '<p>No cabinet data found.</p>';
    }

    ob_start();

    echo '<div class="cabinet-wrapper">';

    foreach ($rows as $row) {

        $photo = !empty($row->photo_Name)
            ? esc_attr($row->photo_Name)
            : 'blank_photo_122x2.png';

        echo '<div class="cabinet-member">';
        echo '<img src="/C:\xampp\htdocs\roc\wp-content\themes\egovt\images' . $photo . '" alt="' . esc_attr($row->person_name) . '">';
        echo '<h4>' . esc_html($row->person_name) . '</h4>';
        echo '<p>' . esc_html($row->designation) . '</p>';
        echo '</div>';
    }

    echo '</div>';

    return ob_get_clean();
}

add_shortcode('roc_ministers', 'roc_ministers');


// roc media
