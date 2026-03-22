(function($) {
    'use strict';

    $(document).ready(function($) {
        // Show link of thumbnail
        $(document).find('input[id="_customize-input-archive_dir_show_thumbnail"]').each( function() {
            linkOfThumbnail( $(this) );

            $(this).on( 'change', function() {
                linkOfThumbnail( $(this) );
            });
        });

        function linkOfThumbnail( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_dir_archive_section').find('#customize-control-archive_dir_show_linkof_image').show();
                } else {
                    that.closest('#sub-accordion-section-ova_dir_archive_section').find('#customize-control-archive_dir_show_linkof_image').hide();
                }
            }
        } // End
        
        // Show link of title
        $(document).find('input[id="_customize-input-archive_dir_show_title"]').each( function() {
            linkOfTitle( $(this) );

            $(this).on( 'change', function() {
                linkOfTitle( $(this) );
            });
        });

        function linkOfTitle( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_dir_archive_section').find('#customize-control-archive_dir_show_linkof_title').show();
                } else {
                    that.closest('#sub-accordion-section-ova_dir_archive_section').find('#customize-control-archive_dir_show_linkof_title').hide();
                }
            }
        } // End
    });
    
})(jQuery);