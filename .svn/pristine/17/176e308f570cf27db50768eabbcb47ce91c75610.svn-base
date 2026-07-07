<?php
$this->breadcrumbs = array(
	'Customers'=>array('admin'),
	'Manage',
);

$this->menu = array(
//	array('label'=>'List Customer', 'url'=>array('index')),
	array('label'=>'Create Customer', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('customer-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Customers</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'customer-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'name',
		'company',
		'phone',
		'employeeIdSalesman.name: Salesman',
        array(
			'name'=>'is_suspended',
			'filter' => array(Customer::CLEAR=>Customer::CLEAR_LITERAL, Customer::SUSPEND=>Customer::SUSPEND_LITERAL),
			'value'=>'$data->suspensionStatus',
		),
		array(
			'name'=>'is_inactive',
			'filter' => array(
                ActiveRecord::ACTIVE =>  ActiveRecord::ACTIVE_LITERAL, 
                ActiveRecord::INACTIVE =>  ActiveRecord::INACTIVE_LITERAL
            ),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
