(function($) {
    $(document).ready(function () {
    
        $('.acf-feathericons-search-input').on('input', function() {   
            var search = $(this).val().toLowerCase();
            var wrap =$(this).closest('.acf-feathericons-search-wrap')
            $(wrap).find('.acf-feathericons-list-empty').hide();
            var feathericonsList = $(wrap).find('.acf-feathericons-list');
            if(search == '') {
                $(feathericonsList).find('.acf-feathericons-container').show();
                return;
            }
            $(feathericonsList).find('.acf-feathericons-container').hide();

            let searchResult = $(feathericonsList).find('.acf-feathericons-container[name*="'+search+'"]');
            if(searchResult.length == 0) {
                $(wrap).find('.acf-feathericons-list-empty .acf-invalid-feathericons-search-term').text(search);
                $(wrap).find('.acf-feathericons-list-empty').show();
                return;
            }
            searchResult.show();

        });

        $('.acf-feathericons-list .acf-feathericons-container').on('click', function() {
            var wrap =$(this).closest('.acf-feathericons-search-wrap');
            $(wrap).find('.acf-feathericons-list').find('.acf-feathericons-container').removeClass('selected');
            $(this).toggleClass('selected');
            if($(this).hasClass('selected')) {
                console.log($(wrap).find('.acf-feathericons-hidden-input'));
                $(wrap).find('.acf-feathericons-hidden-input').val($(this).find('i').attr('class'));
            }
        });

    });
})(jQuery);
