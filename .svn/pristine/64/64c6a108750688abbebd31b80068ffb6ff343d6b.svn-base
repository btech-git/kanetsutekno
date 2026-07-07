<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#StartDate").val("' . $startDate . '");
	$("#EndDate").val("' . $endDate . '");
	$("#PageSize").val("' . $certificateSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($certificateSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">

        <?php echo CHtml::beginForm(array(''), 'get'); ?>
        
        <div class="row">
            <?php echo CHtml::label('Customer', ''); ?>
            <?php
            $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
//                'model' => $transactionOrder,
//                'attribute' => 'customer_id',
                'name' => 'CustomerId',
                'source' => 'js:function(request, response) {
                        $.ajax({
                                type: "GET",
                                dataType: "JSON",
                                url: "' . CController::createUrl('/completion/customerByCompany') . '",
                                data: {"term": request["term"]},
                                success: function(data) {
                                        response(data);
                                },
                                error: function(data) {
                                        response("");
                                },
                        });
                }',
                //additional javascript options for the autocomplete plugin
                'options' => array(
                    'minLength' => '2',
                    'select' => 'js:function(event, ui) {
                            $("#supplier_name").html(ui.item.id);
                        }',
                )
            ));
            ?>
            

        </div>
		

        <div class="row">
            Tanggal Mulai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'StartDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>

            Sampai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'EndDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>
        </div>

        <div class="row">
            <?php echo CHtml::hiddenField('sort', '', array('id' => 'CurrentSort')); ?>
        </div>

        <div class="row button">
            <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;')); ?>
            <?php echo CHtml::resetButton('Clear'); ?>
        </div>

        <?php echo CHtml::endForm(); ?>
    </div>

    <hr />

    <div class="right"><?php echo ReportHelper::summaryText($certificateSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php echo ReportHelper::sortText($certificateSummary->dataProvider->sort, array('Tanggal', 'Customer', 'No. Faktur')); ?></div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array('certificateSummary' => $certificateSummary, 'startDate' => $startDate, 'endDate' => $endDate)); ?>
</div>

<div class="hide">
    <div class="right">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $certificateSummary->dataProvider->pagination->itemCount,
            'pageSize' => $certificateSummary->dataProvider->pagination->pageSize,
            'currentPage' => $certificateSummary->dataProvider->pagination->getCurrentPage(false),
        )); ?>
    </div>
    <div class="clear"></div>
</div>