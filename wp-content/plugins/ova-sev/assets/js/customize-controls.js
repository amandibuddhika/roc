(function($) {
    'use strict';

    $(document).ready(function($) {
        // Show link of title
        $(document).find('input[id="_customize-input-archive_sev_show_title"]').each( function() {
            linkOfTitle( $(this) );

            $(this).on( 'change', function() {
                linkOfTitle( $(this) );
            });
        });

        function linkOfTitle( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_sev_archive_section').find('#customize-control-archive_sev_show_linkof_title').show();
                } else {
                    that.closest('#sub-accordion-section-ova_sev_archive_section').find('#customize-control-archive_sev_show_linkof_title').hide();
                }
            }
        } // End

        // Single service sidebar
        $(document).find('input[id="_customize-input-single_sev_show_sidebar"]').each( function() {
            serviceSidebar( $(this) );

            $(this).on( 'change', function() {
                serviceSidebar( $(this) );
            });
        });

        function serviceSidebar( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_sev_single_section').find('#customize-control-single_sev_show_menu_sidebar').show();
                    that.closest('#sub-accordion-section-ova_sev_single_section').find('#customize-control-single_sev_show_file_sidebar').show();
                    that.closest('#sub-accordion-section-ova_sev_single_section').find('#customize-control-single_sev_show_image_sidebar').show();
                } else {
                    that.closest('#sub-accordion-section-ova_sev_single_section').find('#customize-control-single_sev_show_menu_sidebar').hide();
                    that.closest('#sub-accordion-section-ova_sev_single_section').find('#customize-control-single_sev_show_file_sidebar').hide();
                    that.closest('#sub-accordion-section-ova_sev_single_section').find('#customize-control-single_sev_show_image_sidebar').hide();
                }
            }
        } // End
    });
    
})(jQuery);