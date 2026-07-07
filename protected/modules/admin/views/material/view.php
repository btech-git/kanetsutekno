<?php
$this->breadcrumbs = array(
	'Materials'=>array('admin'),
	$material->name,
);

$this->menu = array(
//	array('label'=>'List Material', 'url'=>array('index')),
	array('label'=>'Create Material', 'url'=>array('create')),
	array('label'=>'Update Material', 'url'=>array('update', 'id'=>$material->id)),
//	array('label'=>'Delete Material', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Material', 'url'=>array('admin')),
);
?>

<h1>View Material #<?php echo $material->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$material,
	'attributes'=>array(
		'id',
		'name',
		'austenite_temperature',
		'status',
	),
)); ?>

<?php 
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'detail-equivalent-grid',
    'dataProvider' => $detailEquivalentsDataProvider,
    'columns' => array(
        'name: Nama Alias',
    ),
));
?>

<?php 
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'detail-hardness-grid',
    'dataProvider' => $detailHardnessesDataProvider,
    'columns' => array(
        'hardness',
		'tempering_1',
		'tempering_2'
    ),
));
?>

<?php 
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'detail-thickness-grid',
    'dataProvider' => $detailThicknessesDataProvider,
    'columns' => array(
        'thickness',
		'preheat_650',
		'preheat_850',
		'austenite',
		'hardeningString',
		'vacuumString',
		'tempering_1',
		'tempering_2'
    ),
));
?>
