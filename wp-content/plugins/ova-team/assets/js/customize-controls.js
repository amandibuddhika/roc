(function($) {
    'use strict';

    $(document).ready(function($) {
        // Show link of Avata
        $(document).find('input[id="_customize-input-archive_team_show_avata"]').each( function() {
            linkOfAvata( $(this) );

            $(this).on( 'change', function() {
                linkOfAvata( $(this) );
            });
        });

        function linkOfAvata( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_team_archive_section').find('#customize-control-archive_team_show_linkof_avata').show();
                } else {
                    that.closest('#sub-accordion-section-ova_team_archive_section').find('#customize-control-archive_team_show_linkof_avata').hide();
                }
            }
        } // End

        // Show link of title
        $(document).find('input[id="_customize-input-archive_team_show_name"]').each( function() {
            linkOfTitle( $(this) );

            $(this).on( 'change', function() {
                linkOfTitle( $(this) );
            });
        });

        function linkOfTitle( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-ova_team_archive_section').find('#customize-control-archive_team_show_linkof_name').show();
                } else {
                    that.closest('#sub-accordion-section-ova_team_archive_section').find('#customize-control-archive_team_show_linkof_name').hide();
                }
            }
        } // End
    });
    
})(jQuery);