<?php if ( ! defined( 'ABSPATH' ) ) exit;

$id_sev 	    = $args['id_sev'] ? $args['id_sev'] : get_the_id();
$number_column  = $args['number_column'];

$list_file_deps = get_post_meta( $id_sev, 'ova_sev_met_list_file_sev', true );

?>

<div class="ova_sev_list_file <?php echo esc_attr( $number_column ) ?>">
	<?php if( ! empty( $list_file_deps ) ){ ?>
		<ul class="ova-list-attachment">
			<?php foreach( $list_file_deps as $file_id => $file_dep ){
				$name_file = basename( $file_dep );
				$ext_file  = pathinfo( $name_file, PATHINFO_EXTENSION );

				$files = ova_dep_get_name_files( $file_id );
				if ( !empty( $files ) ) {
					foreach ($files as $file) {
						$name_file = $file->post_title ? $file->post_title : $file->post_excerpt;
					}
				}

				if ( empty( $name_file ) ) {
					$name_file = basename( $file_dep );
				}
			?>

				<li>
					<span class="icon-attachment">
						<?php echo ova_doc_get_icon_attachment_file( $ext_file ) ?>
					</span>
					<span class="ova-file-name-size">
						<span class="ova-file-name">
							<a href="<?php echo $file_dep ?>" download>
							<?php echo esc_html( $name_file ) ?>
							</a>
						</span>
						<span class="ova-file-size">
							<span class="type">
								<?php echo esc_html( $ext_file ) ?>
							</span>
							<span class="file-size">
								(<?php echo ova_doc_get_file_size( $file_dep ) . esc_html__( 'kb', 'ova-sev' ) ?>)
							</span>
						</span>
					</span>
				</li>

			<?php } ?>
		</ul>
	<?php } ?>
</div>