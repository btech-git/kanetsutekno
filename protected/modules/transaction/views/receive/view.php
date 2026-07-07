
<?php
$this->breadcrumbs = array(
    'Receive' => array('purchaseOrderHeaderList'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>
<div id="detail_div">
    <?php
    $this->widget('zii.widgets.CDetailView', array(
        'data' => $receive,
        'attributes' => array(
            array(
                'label' => 'Penerimaan #',
                'value' => $receive->getCodeNumber(ReceiveHeader::CN_CONSTANT),
            ),
            array(
                'label' => 'Tanggal',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $receive->date),
            ),
            array(
                'label' => 'PO #',
                'type' => 'raw',
                'value' => CHtml::link(CHtml::encode($receive->purchaseOrderHeader->getCodeNumber(PurchaseOrderHeader::CN_CONSTANT)), array('/transaction/purchaseOrder/view', 'id' => $receive->purchase_order_header_id), array('target' => 'blank')),
            ),
            array(
                'label' => 'Tanggal PO',
                'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($receive, 'purchaseOrderHeader.date'))),
            ),
            array(
                'label' => 'Supplier',
                'value' => $supplier->company,
            ),
            array(
                'label' => 'Catatan',
                'value' => CHtml::encode(CHtml::value($receive, 'note')),
            ),
        ),
    ));
    ?>

    <?php 
    $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'material-receive-detail-grid',
        'dataProvider' => $detailsDataProvider,
        'columns' => array(
            'purchaseOrderDetail.product.name: Nama Barang',
            array(
                'header' => 'Jumlah Order',
                'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseOrderDetail.quantity")), 0)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Belum Terima',
                'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseOrderQuantityRemaining")))',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),
            array(
                'header' => 'Quantity Terima',
                'value' => 'number_format($data->quantity, 0)',
                'htmlOptions' => array(
                    'style' => 'text-align: right',
                ),
            ),		
            'purchaseOrderDetail.product.unit.name: Satuan',
        ),
    ));
    ?>
    <table>
        <tr style="background-color: skyblue">
            <td style="text-align: right; width: 72%; font-weight: bold">Total:</td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($receive, 'subTotalQuantity')))); ?>
            </td>
             <td style="text-align: right; width: 9%; font-weight: bold"></td>
        </tr>
    </table>
    <br />

    <br />
    <div id="link">
        <?php echo CHtml::link('Create', array('purchaseOrderHeaderList')); ?>
        <?php echo CHtml::link('Manage', array('admin')); ?>
        <?php //echo CHtml::link('Print', array('memo', 'id'=>$receive->id), array('target'=>'_blank'));  ?>
    </div>
</div>

