(function($) {
    'use strict';

    $(document).ready(function($) {
        // Show link of title
        $(document).find('input[id="_customize-input-archive_doc_show_title"]').each( function() {
            linkOfTitle( $(this) );

            $(this).on( 'change', function() {
                linkOfTitle( $(this) );
            });
        });

        function linkOfTitle( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_doc_archive_section').find('#customize-control-archive_doc_show_linkof_title').show();
                } else {
                    that.closest('#sub-accordion-section-ova_doc_archive_section').find('#customize-control-archive_doc_show_linkof_title').hide();
                }
            }
        } // End

        // Archive document sidebar
        $(document).find('input[id="_customize-input-archive_doc_show_sidebar"]').each( function() {
            archiveSidebar( $(this) );

            $(this).on( 'change', function() {
                archiveSidebar( $(this) );
            });
        });

        function archiveSidebar( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_doc_archive_section').find('#customize-control-archive_doc_show_menu_sidebar').show();
                    that.closest('#sub-accordion-section-ova_doc_archive_section').find('#customize-control-archive_doc_show_image_sidebar').show();
                } else {
                    that.closest('#sub-accordion-section-ova_doc_archive_section').find('#customize-control-archive_doc_show_menu_sidebar').hide();
                    that.closest('#sub-accordion-section-ova_doc_archive_section').find('#customize-control-archive_doc_show_image_sidebar').hide();
                }
            }
        } // End

        // Single document sidebar
        $(document).find('input[id="_customize-input-single_doc_show_sidebar"]').each( function() {
            singleSidebar( $(this) );

            $(this).on( 'change', function() {
                singleSidebar( $(this) );
            });
        });

        function singleSidebar( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_doc_single_section').find('#customize-control-single_doc_show_menu_sidebar').show();
                    that.closest('#sub-accordion-section-ova_doc_single_section').find('#customize-control-single_doc_show_image_sidebar').show();
                } else {
                    that.closest('#sub-accordion-section-ova_doc_single_section').find('#customize-control-single_doc_show_menu_sidebar').hide();
                    that.closest('#sub-accordion-section-ova_doc_single_section').find('#customize-control-single_doc_show_image_sidebar').hide();
                }
            }
        } // End
    });
    
})(jQuery);