<?php
$this->breadcrumbs = array(
	'Nitriding Lots'=>array('create'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create NitridingLot', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('nitriding-lot-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Nitriding Lots</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'nitriding-lot-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		//'id',
		//'cn_ordinal',
		//'cn_month',
		//'cn_year',

		array(
            'name' => 'cn_ordinal',
            'header' => 'Order Sheet #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . NitridingLot::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($model, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($model, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(NitridingLot::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
		'temperature',
		'lead_time',
		
//		'surface_hardness_standard',
//		'diffusion_standard',
//		'compound_layer_standard',
//		'case_depth_standard',
//            
//		'surface_hardness_result',
//		'diffusion_result',
//		'compound_layer_result',
//		'case_depth_result',
        /*
		'depth_000',
		'depth_002',
		'depth_004',
		'depth_006',
		'depth_008',
		'depth_010',
		'depth_011',
		'depth_012',
		'depth_013',
		'depth_014',
		'depth_015',
		'depth_016',
		'depth_017',
		'depth_018',
		'depth_019',
		'depth_020',
		'depth_025',
		'depth_030',
		'depth_035',
		'depth_040',
		'filename_diffusion',
		'filename_compound_layer',
		'is_inactive',
		*/
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
