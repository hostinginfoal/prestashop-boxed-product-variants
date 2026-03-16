{if isset($box_variants) && count($box_variants) > 1}
{if !empty($box_variants_color)}
<style>
    .box-variant-item {
        border-color: {$box_variants_color};
        color: {$box_variants_color};
    }
    .box-variant-item:hover, .box-variant-item:focus, .box-variant-item.active {
        background-color: {$box_variants_color} !important;
        border-color: {$box_variants_color} !important;
        color: #ffffff !important;
    }
</style>
{/if}
<div class="box-variants-container">
    <div class="box-variants-list">
        {foreach from=$box_variants item=variant}
            <a href="{$variant.url}" class="box-variant-item {if $variant.is_current}active{/if}" title="{$variant.name|escape:'html':'UTF-8'}">
                {$variant.name|escape:'html':'UTF-8'}
            </a>
        {/foreach}
    </div>
</div>
{/if}
