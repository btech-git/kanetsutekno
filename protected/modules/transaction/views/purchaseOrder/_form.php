<script type="text/javascript">
    $(document).ready(function () {
        $('.dateClass').live("keyup", function (e) {
            var Length=$(this).attr("maxlength");

            if ($(this).val().length >= parseInt(Length)){
                $(this).next('.dateClass').focus();
            }
        });
    }
</script>

<div class="form">
    <?php echo CHtml::beginForm(); ?>
     <?php echo CHtml::errorSummary($purchaseOrder->header); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseOrder->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($purchaseOrder->header, 'date'); ?>
       
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($purchaseOrder->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchaseOrder->header, 'note'); ?>
            </div>
        </div>
<!--        <div class="row">-->
            <?php //echo CHtml::label('PPN / non-PPN', false); ?>
            <?php
//            echo CHtml::activeDropDownList($purchase->header, 'is_tax', array(
//                'empty' => '-- PPN/Non-PPN --',
//                '1' => 'Tax',
//                '0' => 'Non-tax'), array(
//                'onchange' => CHtml::ajax(array(
//                    'type' => 'POST',
//                    'dataType' => 'JSON',
//                    'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $purchase->header->id)), //index is any number
//                    'success' => 'function(data) {
//                        $("#taxPercentage").html(data.taxPercentage);
//                        $("#taxValue").html(data.taxValue);
//                        $("#grand_total").html(data.grandTotal);
//                        $("#downPaymentValue").html(data.$downPaymentValue);
//                    }',
//                )) . 'hideShowTotalAndPpn();',
//            ));
            ?>
<!--        </div>-->
<!--        Branch-->

        <div class="span-12 last">
            <!--//supllier baru-->
            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php echo CHtml::activeTextField($purchaseOrder->header, 'supplier_id', array(
                    'readonly' => true,
                    'onclick' => '$("#supplier-dialog").dialog("open"); return false;',
                    'onkeypress' => 'if (event.keyCode == 13) { $("#supplier-dialog").dialog("open"); return false; }'
                )); ?>
                <?php echo CHtml::error($purchaseOrder->header, 'supplier_id'); ?>
                <?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                    'id' => 'supplier-dialog',
                    // additional javascript options for the dialog plugin
                    'options' => array(
                        'title' => 'Supplier',
                        'autoOpen' => false,
                        'width' => 'auto',
                        'modal' => true,
                    ),
                )); ?>
                <?php $this->widget('zii.widgets.grid.CGridView', array(
                    'id' => 'supplier-grid',
                    'dataProvider' => $supplierDataProvider,
                    'filter' => $supplier,
                    'selectionChanged' => 'js:function(id) {
                        $("#' . CHtml::activeId($purchaseOrder->header, 'supplier_id') . '").val($.fn.yiiGridView.getSelection(id));
                        $("#supplier-dialog").dialog("close");
                        if ($.fn.yiiGridView.getSelection(id) == "")
                        {
                            $("#supplier_name").html("");
                            $("#supplier_company").html("");
                            $("#supplier_address").html("");

                        }
                        else
                        {
                            $.ajax({
                                type: "POST",
                                dataType: "JSON",
                                url: "' . CController::createUrl('ajaxJsonSupplier', array('id' => $purchaseOrder->header->id)) . '",
                                data: $("form").serialize(),
                                success: function(data) {
                                    $("#supplier_name").html(data.supplier_name);
                                    $("#supplier_company").html(data.supplier_company);
                                    $("#supplier_address").html(data.supplier_address);

                                },
                            });
                        }
                    }',
                    'columns' => array(
                        'code',
                        'name',
                        'company',
                    ),
                )); ?>
                <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
            </div>
                      <div class="row">
                <?php echo CHtml::label('Nama', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php echo CHtml::encode(CHtml::value($purchaseOrder->header, 'supplier.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
                <?php echo CHtml::encode(CHtml::value($purchaseOrder->header, 'supplier.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Cari Barang', array('name' => 'Search', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('ProductId'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchaseOrder' => $purchaseOrder)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<?php
$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'search-dialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Products',
        'autoOpen' => false,
        'width' => 'auto',
        'modal' => true,
    ),
));
?>
<?php echo CHtml::beginForm('', 'post'); ?>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'product-grid',
    'dataProvider' => $productDataProvider,
    'filter' => $product,
    'columns' => array(
        array(
            'id' => 'selectedIds',
            'class' => 'CCheckBoxColumn',
            'selectableRows' => '50',
         ),
        'code',
        'name',
        array(
            'header' => 'Category',
            'name' => 'product_category_id',
            'filter' => CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'),
            'value' => 'CHtml::value($data, "productCategory.name")',
        ),
    ),
));
?>
<?php echo CHtml::ajaxSubmitButton('Add Product', CController::createUrl('ajaxHtmlAddProduct', array(
    'id' => $purchaseOrder->header->id)), array(
        'type' => 'POST',
        'data' => 'js:$("form").serialize()',
        'success' => 'js:function(html) {
            $("#detail_div").html(html);
            $("#search-dialog").dialog("close");
        }'
    )
); ?>

<?php echo CHtml::endForm(); ?>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
