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
        <th style="width: 5%"></th>
    </tr>

    <?php foreach ($orderReceive->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td style="text-align: center">
                <?php echo CHtml::activeTextfield($detail, "[$i]item_name"); ?>
                <?php echo CHtml::error($detail, "[$i]item_name"); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeTextfield($detail, "[$i]material_name"); ?>
                <?php echo CHtml::error($detail, 'material_name'); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeDropDownList($detail, "[$i]process_type_id", CHtml::listData(ProcessType::model()->findAll(array(
                    'order' => 'name'
                )), 'id', 'name'), array(
                    'empty' => '-Pilih Proses-'
                )); ?>
                <?php echo CHtml::error($detail, 'process_type_id'); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeTextfield($detail, "[$i]material_hardness", array('size' => 10, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($detail, 'material_hardness'); ?>
            </td>
            
            <td style="text-align: center">
                <?php echo CHtml::activeTextfield($detail, "[$i]dimension", array('size' => 10, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($detail, 'dimension'); ?>
            </td>
            
            <td style="text-align: center">
               <?php echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxLength' => 10,
                   'onchange' => CHtml::ajax(array(
                       'type' => 'POST',
                       'dataType' => 'JSON',
                       'url' => CController::createUrl('ajaxJsonTotal', array('id' => $orderReceive->header->id, 'index' => $i)),
                       'success' => 'function(data) {
                            $("#total_weight").html(data.totalWeight);  
                        }',
                    )),
                )); ?>
               <?php echo CHtml::error($detail, 'weight'); ?>
           </td>
           
            <td style="text-align: center">
               <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 10,
                       'onchange' => CHtml::ajax(array(
                       'type' => 'POST',
                       'dataType' => 'JSON',
                       'url' => CController::createUrl('ajaxJsonTotal', array('id' => $orderReceive->header->id, 'index' => $i)),
                       'success' => 'function(data) {
                            $("#total_quantity").html(data.totalQuantity);    
                       }',
                   )),
               )); ?>
               <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
                     
            <td style="text-align: center">
                <?php echo CHtml::activeDropDownList($detail, "[$i]unit_id", CHtml::listData(Unit::model()->findAll(array(
                    'order' => 'name'
                )), 'id', 'name'), array(
                    'empty' => '-Pilih Satuan-'
                )); ?>
                <?php echo CHtml::error($detail, 'unit_id'); ?>
            </td>
            
           <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $orderReceive->header->id, 'index' => $i)),
                            'update' => '#detail_div',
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
        <td style="text-align: right; font-weight: bold" colspan="5">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="total_weight">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderReceive->totalWeight)); ?>
            </span>
        </td>   
        <td style="text-align: center; font-weight: bold">
            <span id="total_quantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $orderReceive->totalQuantity)); ?>
            </span>
        </td>
        <td colspan="2"></td>
    </tr>
</table>