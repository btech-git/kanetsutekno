<?php
Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('tax-number-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Tax Numbers</h1>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'tax-number-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'code_number',
		array(
			'class'=>'CButtonColumn',
            'template' => '{view}{update}'
		),
	),
)); ?>
