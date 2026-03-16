<div class="panel">
    <div class="panel-heading">
        <i class="icon-cogs"></i> {l s='Productos de la familia' mod='box_variants'}
    </div>
    
    <div class="form-group">
        <label class="control-label col-lg-3">
            {l s='Buscar producto para añadir' mod='box_variants'}
        </label>
        <div class="col-lg-9 bvf-autocomplete-container" style="position: relative;">
            <div class="input-group">
                <input type="text" id="bvf_product_autocomplete" name="bvf_product_autocomplete" class="form-control" autocomplete="off" placeholder="{l s='Start typing product name or reference' mod='box_variants'}" />
                <span class="input-group-addon"><i class="icon-search"></i></span>
            </div>
            <div id="bvf_autocomplete_results" style="position: absolute; z-index: 1000; background: #fff; border: 1px solid #ccc; width: calc(100% - 30px); display: none; max-height: 250px; overflow-y: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 2px;">
            </div>
        </div>
    </div>

    <table class="table" id="bvf_products_table">
        <thead>
            <tr>
                <th>{l s='ID' mod='box_variants'}</th>
                <th>{l s='Producto' mod='box_variants'}</th>
                <th>{l s='Nombre a mostrar' mod='box_variants'}</th>
                <th>{l s='Eliminar' mod='box_variants'}</th>
            </tr>
        </thead>
        <tbody>
            {foreach from=$bvf_products item=product}
            <tr id="bvf_tr_{$product.id_product}">
                <td>{$product.id_product}<input type="hidden" name="family_products[]" value="{$product.id_product}" /></td>
                <td>{$product.product_name} {if !empty($product.reference)}({$product.reference}){/if}</td>
                <td><input type="text" class="form-control" name="family_custom_name[{$product.id_product}]" value="{$product.custom_name|escape:'html':'UTF-8'}" /></td>
                <td><button type="button" class="btn btn-default bvf-remove-product" data-target="{$product.id_product}"><i class="icon-trash"></i></button></td>
            </tr>
            {foreachelse}
            <tr id="bvf_empty_row">
                <td colspan="4" class="text-center">{l s='No products added yet' mod='box_variants'}</td>
            </tr>
            {/foreach}
        </tbody>
    </table>
</div>

<script type="text/javascript">
$(document).ready(function() {
    var bvf_timer = null;
    var $input = $('#bvf_product_autocomplete');
    var $results = $('#bvf_autocomplete_results');

    $input.on('keyup', function() {
        var q = $(this).val();
        if (q.length < 2) {
            $results.hide();
            return;
        }
        
        clearTimeout(bvf_timer);
        bvf_timer = setTimeout(function() {
            $.ajax({
                url: '{$ajax_products_url nofilter}',
                type: 'POST',
                dataType: 'json',
                data: { q: q },
                success: function(data) {
                    var html = '';
                    if (data && data.length > 0) {
                        html += '<ul style="list-style:none; margin:0; padding:0;">';
                        for (var i = 0; i < data.length; i++) {
                            html += '<li style="padding: 10px; cursor: pointer; border-bottom: 1px solid #f0f0f0;" class="bvf-add-product" data-id="'+data[i].id_product+'" data-name="'+data[i].name.replace(/"/g, '&quot;')+'">';
                            html += '<strong>ID: ' + data[i].id_product + '</strong> - ' + data[i].name;
                            html += '</li>';
                        }
                        html += '</ul>';
                    } else {
                        html += '<div style="padding: 10px; color: #777;">{l s='No products found matching your search' mod='box_variants'}</div>';
                    }
                    $results.html(html).show();
                },
                error: function() {
                    $results.html('<div style="padding: 10px; color: red;">{l s='Error connecting to server' mod='box_variants'}</div>').show();
                }
            });
        }, 350);
    });

    $(document).on('click', '.bvf-add-product', function() {
        var productId = $(this).data('id');
        var productName = $(this).data('name');

        if ($('#bvf_tr_' + productId).length > 0) {
            alert('{l s='Product already in family' mod='box_variants'}');
            $results.hide();
            return false;
        }

        $('#bvf_empty_row').hide();

        var html = '<tr id="bvf_tr_' + productId + '">';
        html += '<td>' + productId + '<input type="hidden" name="family_products[]" value="' + productId + '" /></td>';
        html += '<td>' + productName + '</td>';
        html += '<td><input type="text" class="form-control" name="family_custom_name[' + productId + ']" value="" placeholder="{l s='Custom name (optional)' mod='box_variants'}" /></td>';
        html += '<td><button type="button" class="btn btn-default bvf-remove-product" data-target="' + productId + '"><i class="icon-trash"></i></button></td>';
        html += '</tr>';

        $('#bvf_products_table tbody').append(html);
        $input.val('');
        $results.hide();
    });

    // Hide autocomplete list when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.bvf-autocomplete-container').length) {
            $results.hide();
        }
    });

    $(document).on('click', '.bvf-remove-product', function() {
        var id = $(this).data('target');
        $('#bvf_tr_' + id).remove();
        if ($('#bvf_products_table tbody tr').length === 0) {
            $('#bvf_empty_row').show();
        }
    });

    if ($.fn.sortable) {
        $('#bvf_products_table tbody').sortable({
            items: 'tr:not(#bvf_empty_row)',
            cursor: 'move',
            opacity: 0.6
        });
    }
});
</script>
