<div class="form">
    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($processHeating->header); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Heating #', false); ?>
                <?php if ($processHeating->header->isNewRecord) : ?>
                    <?php echo CHtml::activeTextField($processHeating->header, 'cn_ordinal'); ?>
                <?php else: ?>
                    <?php echo CHtml::encode($processHeating->header->getCodeNumber(ProcessHeating::CN_CONSTANT)); ?>
                <?php endif; ?>
                <?php echo CHtml::error($processHeating->header, 'cn_ordinal'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $processHeating->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                )); ?>
                <?php echo CHtml::error($processHeating->header, 'date'); ?>
            </div>
         
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($processHeating->header, 'note', array('rows' => 3, 'cols' => 30)); ?>
                <?php echo CHtml::error($processHeating->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Berat', ''); ?>
                <?php echo CHtml::encode(CHtml::value($processHeating->header, 'batchProcessHeader.weight')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Batch #', false); ?>
                <?php echo $processHeating->header->batchProcessHeader->getCodeNumber(BatchProcessHeader::CN_CONSTANT); ?>
            </div>
        </div>
    </div>

    <hr />

    <table style="border: 1px solid">
        <tr style="background-color: skyblue">
            <th style="text-align: center" colspan="2">Preheat 1</th>
            <th style="text-align: center" colspan="2">Preheat 2</th>
            <th style="text-align: center" colspan="2">Austenitizing</th>
        </tr>
        <tr style="background-color: azure">
            <td>Temp</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_1_temperature', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_1_temperature'); ?>
            </td>
            <td>Temp</td>            
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_2_temperature', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_2_temperature'); ?>
            </td>
            <td>Temp</td> 
            <td>
                <?php echo CHtml::activeTextField($processHeating->header, 'austenitizing_temperature', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'austenitizing_temperature'); ?>
            </td>                 
        </tr>
        <tr style="background-color: azure">
            <td>Holding Time</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_1_holding_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_1_holding_time'); ?>
            </td>
            <td>Holding Time</td>            
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_2_holding_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_2_holding_time'); ?>
            </td>
            <td>Holding Time</td> 
            <td>
                <?php echo CHtml::activeTextField($processHeating->header, 'austenitizing_holding_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'austenitizing_holding_time'); ?>
            </td>                 
        </tr>
        <tr style="background-color: azure">
            <td>Machine</td>
            <td style="border-right: 1px solid">  
                <?php echo CHtml::activeDropDownList($processHeating->header, "preheat_1_machine_id", CHtml::listData(Machine::model()->findAll(), 'id', 'name'), array(
                    'empty' => '-Pilih Mesin-'
                )); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_1_machine_id'); ?>
            </td>
            <td>Machine</td>            
            <td style="border-right: 1px solid">  
                <?php echo CHtml::activeDropDownList($processHeating->header, "preheat_2_machine_id", CHtml::listData(Machine::model()->findAll(), 'id', 'name'), array(
                    'empty' => '-Pilih Mesin-'
                )); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_2_machine_id'); ?>
            </td>
            <td>Machine</td> 
            <td>  
                <?php echo CHtml::activeDropDownList($processHeating->header, "austenitizing_machine_id", CHtml::listData(Machine::model()->findAll(), 'id', 'name'), array(
                    'empty' => '-Pilih Mesin-'
                )); ?>
                <?php echo CHtml::error($processHeating->header, 'austenitizing_machine_id'); ?>
            </td>                 
        </tr>
        <tr style="background-color: azure">
            <td>Time Start</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_1_start_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_1_start_time'); ?>
            </td>
            <td>Time Start</td>            
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_2_start_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_2_start_time'); ?>
            </td>
            <td>Time Start</td> 
            <td>
                <?php echo CHtml::activeTextField($processHeating->header, 'austenitizing_start_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'austenitizing_start_time'); ?>
            </td>                 
        </tr>
        <tr style="background-color: azure">
            <td>Time Finish</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_1_finish_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_1_finish_time'); ?>
            </td>
            <td>Time Finish</td>            
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processHeating->header, 'preheat_2_finish_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_2_finish_time'); ?>
            </td>
            <td>Time Finish</td> 
            <td>
                <?php echo CHtml::activeTextField($processHeating->header, 'austenitizing_finish_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processHeating->header, 'austenitizing_finish_time'); ?>
            </td>                 
        </tr>
        <tr style="background-color: azure">
            <td>Date</td>
            <td style="border-right: 1px solid">
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $processHeating->header,
                    'attribute' => 'preheat_1_date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                )); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_1_date'); ?>
            </td>
            <td>Date</td>            
            <td style="border-right: 1px solid">
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $processHeating->header,
                    'attribute' => 'preheat_2_date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                )); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_2_date'); ?>
            </td>
            <td>Date</td> 
            <td>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $processHeating->header,
                    'attribute' => 'austenitizing_date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                )); ?>
                <?php echo CHtml::error($processHeating->header, 'austenitizing_date'); ?>
            </td>                 
        </tr>
        <tr style="background-color: azure">
            <td>Operator</td>
            <td style="border-right: 1px solid">  
                <?php echo CHtml::activeDropDownList($processHeating->header, "preheat_1_employee_id", 
                    CHtml::listData(Employee::model()->findAllByAttributes(array(
                        'type' => Employee::PRODUCTION_OPERATOR, 
                        'is_inactive' => ActiveRecord::ACTIVE
                    )), 'id', 'name'), array(
                        'empty' => '-Pilih Operator-'
                    )
                ); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_1_employee_id'); ?>
            </td>
            <td>Operator</td>            
            <td style="border-right: 1px solid">  
                <?php echo CHtml::activeDropDownList($processHeating->header, "preheat_2_employee_id", 
                    CHtml::listData(Employee::model()->findAllByAttributes(array(
                        'type' => Employee::PRODUCTION_OPERATOR, 
                        'is_inactive' => ActiveRecord::ACTIVE
                    )), 'id', 'name'), array(
                        'empty' => '-Pilih Operator-'
                    )
                ); ?>
                <?php echo CHtml::error($processHeating->header, 'preheat_2_employee_id'); ?>
            </td>
            <td>Operator</td> 
            <td>  
                <?php echo CHtml::activeDropDownList($processHeating->header, "austenitizing_employee_id", 
                    CHtml::listData(Employee::model()->findAllByAttributes(array(
                        'type' => Employee::PRODUCTION_OPERATOR, 
                        'is_inactive' => ActiveRecord::ACTIVE
                    )), 'id', 'name'), array(
                        'empty' => '-Pilih Operator-'
                    )
                ); ?>
                <?php echo CHtml::error($processHeating->header, 'austenitizing_employee_id'); ?>
            </td>                 
        </tr>
    </table>
    
    <br />
    
    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
</div><!-- form -->

