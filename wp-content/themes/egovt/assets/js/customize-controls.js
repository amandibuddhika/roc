(function($) {
    'use strict';

    $(document).ready(function($) {
        // Archive type
        $(document).find('select[id="_customize-input-blog_template"]').each( function() {
            archiveType( $(this) );

            $(this).on( 'change', function() {
                archiveType( $(this) );
            });
        });
        function archiveType( that = null ) {
            if ( that.length > 0 ) {
                var type = that.val();

                if ( 'default' == type || 'classic' == type ) {
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_date').show();
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_author').show();
                    if ( that.closest('#sub-accordion-section-blog_section').find('input[id="_customize-input-blog_show_author"]:checked').length > 0 ) {
                        that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_text_by').show();   
                    }
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_excerpt').show();
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_share').show();
                } else {
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_date').hide();
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_author').hide();
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_text_by').hide();
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_excerpt').hide();
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_share').hide();
                }
            }
        }

        // Show text "In"
        $(document).find('input[id="_customize-input-blog_show_categories"]').each( function() {
            textIn( $(this) );

            $(this).on( 'change', function() {
                textIn( $(this) );
            });
        });

        function textIn( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_text_in').show();
                } else {
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_text_in').hide();
                }
            }
        } // End
        
        // Show text "By"
        $(document).find('input[id="_customize-input-blog_show_author"]').each( function() {
            textBy( $(this) );

            $(this).on( 'change', function() {
                textBy( $(this) );
            });
        });

        function textBy( that = null ) {
            if ( that.length > 0 ) {
                if ( that.prop( 'checked' ) ) {
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_text_by').show();
                } else {
                    that.closest('#sub-accordion-section-blog_section').find('#customize-control-blog_show_text_by').hide();
                }
            }
        } // End
    });
    
})(jQuery);