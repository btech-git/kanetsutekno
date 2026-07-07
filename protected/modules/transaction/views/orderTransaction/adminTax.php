<h1>List Tax Invoice</h1>

<center>
    <?php echo CHtml::beginForm(array(''), 'get'); ?>
    <div class="row">
        Tanggal Mulai
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'name' => 'StartDate',
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
            ),
            'htmlOptions' => array(
                'readonly' => true,
            ),
        ));
        ?>

        Sampai
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'name' => 'EndDate',
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
            ),
            'htmlOptions' => array(
                'readonly' => true,
            ),
        ));
        ?>
    </div>

    <div class="row button">
        <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;', 'name' => 'Submit')); ?>
        <?php echo CHtml::resetButton('Clear'); ?>
    </div>
    <?php
    $pageSize = Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']);
    $pageSizeDropDown = CHtml::dropDownList(
        'pageSize', $pageSize, array(10 => 10, 25 => 25, 50 => 50, 100 => 100), array(
            'class' => 'change-pagesize',
            'onchange' => "$.fn.yiiGridView.update('purchaseMaterial-grid',{data:{pageSize:$(this).val()}});",
        )
    );
    ?>
    <br/>
    <div class="page-size-wrap">
        <span>Display by:</span><?php echo $pageSizeDropDown; ?>
    </div>
</center>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-grid',
    'dataProvider' => $dataProvider,
    'filter' => $orderTransaction,
    'ajaxUpdate' => false,
    'selectableRows' => 1,
    'selectionChanged' => 'function(id){ location.href = "' . $this->createUrl('view') . '/id/"+$.fn.yiiGridView.getSelection(id);}',
    'columns' => array(
        array(
            'id' => 'selectedIds',
            'class' => 'CCheckBoxColumn',
            'selectableRows' => '50',
        ),
        array(
            'name' => 'cn_ordinal',
            'header' => 'Invoice #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($orderTransaction, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . OrderTransactionHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($orderTransaction, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($orderTransaction, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(OrderTransactionHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => false,
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($data, "date")))',
            'htmlOptions' => array('style' => 'width: 100px'),
        ),
        array(
            'header' => 'Faktur Pajak #',
            'value' => 'CHtml::encode(CHtml::value($data, "tax_invoice_number"))',
        ),
        array(
            'header' => 'Customer',
			'filter' => CHtml::textField('CustomerCompany', $customerCompany),
            'value' => 'CHtml::encode(CHtml::value($data, "customerIdBilling.company"))',
        ),
        array(
            'header' => 'Customer PO #',
            'name' => 'reference_number',
            'value' => 'CHtml::encode(CHtml::value($data, "reference_number"))',
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "grand_total")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
//        array(
//            'class' => 'CButtonColumn',
//            'updateButtonUrl' => 'CHtml::normalizeUrl(array("update", "id"=>$data->id))',
//            'template' => '{view}',
//        ),
    ),
))  ;
?>

<?php echo CHtml::submitButton('Print Selected (Excel)', array('name' => 'SaveExcel', 'style' => 'float: right;', 'class' => 'grey-btn')); ?>
<?php echo CHtml::endForm(); ?>