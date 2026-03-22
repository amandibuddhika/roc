(function( $ ){
    'use strict';


    $(document).ready(function($) {
        // Portfolio archive type
        $(document).find('select[id="_customize-input-ova_por_archive_type"]').each( function() {
            archiveType( $(this) );

            $(this).on( 'change', function() {
                archiveType( $(this) );
            });
        });

        function archiveType( that = null ) {
            if ( that.length > 0 ) {
                if ( 'grid' == that.val() ) {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_arrow_icon').show();
                } else {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_arrow_icon').hide();
                }
            }
        }
        // End
        
        // Archive thumbnail
        $(document).find('input[id="_customize-input-archive_por_show_thumbnail"]').each( function() {
            archiveThumbnail( $(this) );

            $(this).on( 'change', function() {
                archiveThumbnail( $(this) );
            });
        });

        function archiveThumbnail( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_linkof_image').show();
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_countof_image').show();
                    
                    // Count of image
                    archiveCountOfImage(that.closest('#sub-accordion-section-ova_por_archive_section').find('input[id="_customize-input-archive_por_show_countof_image"]'));
                } else {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_linkof_image').hide();
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_countof_image').hide();
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_image_icon').hide();
                }
            }
        }

        $(document).find('input[id="_customize-input-archive_por_show_countof_image"]').each( function() {
            archiveCountOfImage( $(this) );

            $(this).on( 'change', function() {
                archiveCountOfImage( $(this) );
            });
        });

        function archiveCountOfImage( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_image_icon').show();
                } else {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_image_icon').hide();
                }
            }
        }
        // End
        
        // Archive title
        $(document).find('input[id="_customize-input-archive_por_show_title"]').each( function() {
            archiveTitle( $(this) );

            $(this).on( 'change', function() {
                archiveTitle( $(this) );
            });
        });

        function archiveTitle( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_linkof_title').show();
                } else {
                    that.closest('#sub-accordion-section-ova_por_archive_section').find('#customize-control-archive_por_show_linkof_title').hide();
                }
            }
        }
    });

})(jQuery);