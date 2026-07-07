<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:15%">Material</th>
        <th style="text-align: center; width:10%">Jenis Proses</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:15%">Dimensi</th>  
        <th style="text-align: center; width:10%">Berat (kg)</th>
        <th style="text-align: center; width:10%">Quantity</th>
        <th style="text-align: center; width:10%">Satuan</th>
        <th style="width: 3%">&nbsp;</th>
    </tr>

    <?php foreach ($saleOrder->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]order_receive_detail_id"); ?>                
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.item_name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.processType.name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_hardness')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.dimension')); ?>
            </td>
            <td style="text-align: right">
               <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'orderReceiveDetail.weight'))); ?>
            </td>
            <td style="text-align: center">
               <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'orderReceiveDetail.quantity'))); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.unit.name')); ?>
            </td>
            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $saleOrder->header->id, 'index' => $i)),
                            'update' => '#detail_receive_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>       
        
<!--     //Line bawah    -->
    <tr style="background-color: aquamarine">
        <td></td>
        <td style="text-align: right; font-weight: bold" colspan="4">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->totalWeight)); ?>
        </td>   
        <td style="text-align: center; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleOrder->totalQuantity)); ?>
        </td>
        <td colspan="2"></td>
    </tr>
</table>