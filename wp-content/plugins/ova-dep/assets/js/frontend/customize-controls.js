(function($) {
    'use strict';

    $(document).ready(function($) {
        // Show link of thumbnail
        $(document).find('input[id="_customize-input-archive_dep_show_thumbnail"]').each( function() {
            linkOfThumbnail( $(this) );

            $(this).on( 'change', function() {
                linkOfThumbnail( $(this) );
            });
        });

        function linkOfThumbnail( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_dep_archive_section').find('#customize-control-archive_dep_show_linkof_thumbnail').show();
                } else {
                    that.closest('#sub-accordion-section-ova_dep_archive_section').find('#customize-control-archive_dep_show_linkof_thumbnail').hide();
                }
            }
        } // End
        
        // Show link of title
        $(document).find('input[id="_customize-input-archive_dep_show_title"]').each( function() {
            linkOfTitle( $(this) );

            $(this).on( 'change', function() {
                linkOfTitle( $(this) );
            });
        });

        function linkOfTitle( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_dep_archive_section').find('#customize-control-archive_dep_show_linkof_title').show();
                } else {
                    that.closest('#sub-accordion-section-ova_dep_archive_section').find('#customize-control-archive_dep_show_linkof_title').hide();
                }
            }
        } // End

        // Single department sidebar
        $(document).find('input[id="_customize-input-single_dep_show_sidebar"]').each( function() {
            departmentSidebar( $(this) );

            $(this).on( 'change', function() {
                departmentSidebar( $(this) );
            });
        });

        function departmentSidebar( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_dep_single_section').find('#customize-control-single_dep_show_menu_sidebar').show();
                    that.closest('#sub-accordion-section-ova_dep_single_section').find('#customize-control-single_dep_show_file_sidebar').show();
                    that.closest('#sub-accordion-section-ova_dep_single_section').find('#customize-control-single_dep_show_image_sidebar').show();
                } else {
                    that.closest('#sub-accordion-section-ova_dep_single_section').find('#customize-control-single_dep_show_menu_sidebar').hide();
                    that.closest('#sub-accordion-section-ova_dep_single_section').find('#customize-control-single_dep_show_file_sidebar').hide();
                    that.closest('#sub-accordion-section-ova_dep_single_section').find('#customize-control-single_dep_show_image_sidebar').hide();
                }
            }
        } // End
    });
    
})(jQuery);