<?php
$this->breadcrumbs = array(
    'Sale Order' => array('admin'),
    'Create',
);
?>

<h1>Order Sheet</h1>

<?php
echo $this->renderPartial('_form', array(
    'saleOrder' => $saleOrder,
    'materialEquivalent' => $materialEquivalent,
	'materialEquivalentDataProvider' => $materialEquivalentDataProvider,
));
?>
