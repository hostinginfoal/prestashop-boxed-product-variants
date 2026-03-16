<script type="text/javascript">
    $(document).ready(function() {
        if (window.location.hash) {
            var activeTab = $('.nav-tabs a[href="' + window.location.hash + '"]');
            if(activeTab.length > 0) {
                activeTab.tab('show');
            }
        }
        $('.nav-tabs a').on('shown.bs.tab', function (e) {
            window.location.hash = e.target.hash;
        });
        
        // Ensure active_tab input is updated if present in forms
        $('.nav-tabs a').on('click', function() {
            var tabId = $(this).attr('href').replace('#', '');
            $('input[name="active_tab"]').val(tabId);
        });
    });
</script>

<style>
    .bv-tabs-wrapper {
        background-color: #fff;
        border: 1px solid #d3d8db;
        border-radius: 5px;
        padding: 15px 20px 20px 20px;
        margin-top: 15px;
        box-shadow: 0 1px 1px rgba(0,0,0,.05);
    }
    .bv-tabs-wrapper .nav-tabs {
        border-bottom: 1px solid #ddd;
        margin-bottom: 20px;
    }
    .bv-tabs-wrapper .nav-tabs > li.active > a,
    .bv-tabs-wrapper .nav-tabs > li.active > a:hover,
    .bv-tabs-wrapper .nav-tabs > li.active > a:focus {
        border-color: #ddd #ddd transparent;
        background-color: transparent;
        font-weight: bold;
    }
    
    /* Strip default panel styling from nested content to integrate seamlessly */
    .bv-tabs-wrapper .tab-content .panel {
        box-shadow: none !important;
        border: none !important;
        margin-bottom: 0 !important;
    }
    
    .bv-tabs-wrapper .tab-content .panel-footer {
        display: block !important;
        background-color: #fafbfc !important;
        border-top: 1px solid #d3d8db !important;
        margin-top: 15px !important;
        padding: 15px !important;
        text-align: right;
    }
    
    .bv-tabs-wrapper .tab-content .panel-footer .btn {
        display: inline-block !important;
    }
    
    /* Ensure any embedded headers feel natural */
    .bv-tabs-wrapper .tab-content .panel-heading {
        margin: -10px -10px 15px -10px !important;
        border-top: none;
        border-radius: 0;
    }
</style>

<div class="bv-tabs-wrapper">
    <ul class="nav nav-tabs" id="boxVariantsTabs">
        <li class="{if $active_tab == 'families' || empty($active_tab)}active{/if}">
            <a href="#families" data-toggle="tab"><i class="icon-list"></i> {l s='Familias' d='Modules.Boxvariants.Admin'}</a>
        </li>
        <li class="{if $active_tab == 'config'}active{/if}">
            <a href="#config" data-toggle="tab"><i class="icon-cogs"></i> {l s='Configuración' d='Modules.Boxvariants.Admin'}</a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane {if $active_tab == 'families' || empty($active_tab)}active{/if}" id="families">
            {if isset($list_html)}{$list_html nofilter}{/if}
        </div>
        <div class="tab-pane {if $active_tab == 'config'}active{/if}" id="config">
            {if isset($config_html)}{$config_html nofilter}{/if}
        </div>
    </div>
</div>
