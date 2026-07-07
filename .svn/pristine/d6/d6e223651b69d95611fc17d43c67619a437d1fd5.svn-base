<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="width: 3%">&nbsp;</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:15%">Material</th>
        <th style="text-align: center; width:10%">Jenis Proses</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:15%">Dimensi</th>  
        <th style="text-align: center; width:10%">Berat (kg)</th>
        <th style="text-align: center; width:10%">Quantity</th>
        <th style="text-align: center; width:10%">Satuan</th>      
    </tr>

    <?php foreach ($saleOrder->header->orderReceiveHeader->orderReceiveDetails(array('condition' => 'is_processed = 0')) as $detail): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::checkBox("OrderReceiveDetailIsProcessedList[$detail->id]", isset($saleOrder->orderReceiveDetailIsProcessedList[$detail->id]), array('value' => 1)); ?>
            </td>
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'item_name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'material_name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'processType.name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'material_hardness')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'dimension')); ?>
            </td>
            <td style="text-align: right">
               <?php echo CHtml::encode(CHtml::value($detail, 'weight')); ?>
            </td>
            <td style="text-align: center">
               <?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'unit.name')); ?>
            </td>
        </tr>
    <?php endforeach; ?>       
        
<!--     //Line bawah    -->
    <tr style="background-color: aquamarine">
        <td></td>
        <td style="text-align: right; font-weight: bold" colspan="5">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->header->orderReceiveHeader->totalWeight)); ?>
        </td>   
        <td style="text-align: center; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleOrder->header->orderReceiveHeader->totalQuantity)); ?>
        </td>
        <td></td>
    </tr>
</table>