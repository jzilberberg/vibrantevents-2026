(function($){

    // Value -> color map (complete)
    var colorMap = {
        'transparent': 'transparent',
        'white': '#ffffff',
        'black': '#000000',
        'grey0': '#F2F2F2',
        'grey1': '#BBBCBC',
        'grey2': '#AAAAAA',
        'grey4': '#333333',
        'blue-lt': '#003DA5',
        'blue-md': '#012169',
        'blue-black': '#041E42'
    };

    //var targetKey = 'field_65a1063382f2c'; // matches your wrapper data-key

    function makeSwatch(color){
        return $('<span/>', {
            css: {
                backgroundColor: color,
                border: '1px solid #ccc',
                display: 'inline-block',
                width: 15,
                height: 15,
                marginRight: 10,
                width: 15,
                height: 15
            }
        });
    }

    // Resolve the option value for a results item robustly (ACF 6.7 + SelectWoo)
    function resolveValue($select, $item){
        // Strategy 1: parse from item id (e.g., select2-<select-id>-result-<rand>-<value>)
        var idAttr = $item.attr('id'); // e.g., select2-acf-field_...-result-xyz-green-kiwi
        if (idAttr) {
            var parts = idAttr.split('-');
            var candidate = parts[parts.length - 1];
            if (candidate && colorMap[candidate]) {
                return candidate;
            }
        }

        // Strategy 2: use attached data payload (if present)
        var data = $item.data('data');
        if (data && data.id && colorMap[data.id]) {
            return data.id;
        }

        // Strategy 3: match label text to underlying <option>
        var label = ($item.text() || '').trim();
        if (label) {
            var matched = null;
            $select.find('option').each(function(){
                var $opt = $(this);
                if ($opt.text().trim() === label) {
                    matched = $opt.val();
                    return false;
                }
            });
            if (matched && colorMap[matched]) {
                return matched;
            }
        }

        // Strategy 4: fallback to the current select value for selection decoration
        var current = $select.val();
        if (current && colorMap[current]) {
            return current;
        }

        return null;
    }

    function decorateSelection($select){
        var value = $select.val();
        var color = value ? colorMap[value] : null;
        var $container = $select.next('.select2'); // ACF/SelectWoo container
        var $rendered = $container.find('.select2-selection__rendered');
        $rendered.find('.swatch-span').remove();
        if (color) {
            $rendered.prepend(makeSwatch(color).addClass('swatch-span'));
        }
    }

    function decorateResults($select){
        var $container = $select.next('.select2');
        var $dropdown = $('.select2-container--open'); // global dropdown container SelectWoo uses
        var $results = $dropdown.find('.select2-results__options');

        if (!$results.length) return;

        $results.find('.select2-results__option').each(function(){
            var $item = $(this);
            if ($item.data('swatch')) return;

            var value = resolveValue($select, $item);
            if (!value) return;

            var color = colorMap[value];
            if (!color) return;

            $item.prepend(makeSwatch(color));
            $item.data('swatch', true);
        });
    }

    function bindField($field){
        var $select = $field.find('select');
        if (!$select.length) return;

        // Initial selection decoration (after ACF/SelectWoo has built the UI)
        setTimeout(function(){ decorateSelection($select); }, 0);

        // On open, decorate dropdown options
        $select.on('select2:open', function(){
            // Wait a tick for results to be populated
            setTimeout(function(){ decorateResults($select); }, 0);
        });

        // On change, update the selected swatch
        $select.on('change', function(){
            decorateSelection($select);
        });
    }

    // Apply to all ACF select fields (no hard‑coded key)
    $(function(){
        $('.acf-field[data-type="select"]').each(function(){
            bindField($(this));
        });
    });

    // Also catch dynamically added select fields (repeaters/clones)
    acf.addAction('new_field/type=select', function(field){
        bindField(field.$el);
    });

})(jQuery);