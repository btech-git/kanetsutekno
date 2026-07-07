<?php
$this->breadcrumbs = array(
	'Stress Relieving'=>array('admin'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create Stress Relieving', 'url'=>array('create')),
);

?>

<h1>Manage Stress Relieving</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'material-grid',
	'dataProvider'=>$dataProvider,
	'filter'=>$model,
	'columns'=>array(
		'name',
		'austenite_temperature: Stress Relieving Temperature',
		array(
			'name'=>'is_inactive',
			'filter' => array(ActiveRecord::ACTIVE=>'Active', ActiveRecord::INACTIVE=>'Inactive'),
			'value'=>'$data->status',
		),
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
