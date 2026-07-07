<?php 
    Yii::app()->clientScript->registerScriptFile('https://www.gstatic.com/charts/loader.js');
    Yii::app()->clientScript->registerScript('chart', "
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);

            function drawChart() {
                var data = google.visualization.arrayToDataTable([
                    ['Depth', 'HV'],
                    ['0.00', ".CHtml::encode(CHtml::value($model, 'depth_000'))."],
                    ['0.02', ".CHtml::encode(CHtml::value($model, 'depth_002'))."],
                    ['0.04', ".CHtml::encode(CHtml::value($model, 'depth_004'))."],
                    ['0.06', ".CHtml::encode(CHtml::value($model, 'depth_006'))."],
                    ['0.08', ".CHtml::encode(CHtml::value($model, 'depth_008'))."],
                    ['0.10', ".CHtml::encode(CHtml::value($model, 'depth_010'))."],
                    ['0.11', ".CHtml::encode(CHtml::value($model, 'depth_011'))."],
                    ['0.12', ".CHtml::encode(CHtml::value($model, 'depth_012'))."],
                    ['0.13', ".CHtml::encode(CHtml::value($model, 'depth_013'))."],
                    ['0.14', ".CHtml::encode(CHtml::value($model, 'depth_014'))."],
                    ['0.15', ".CHtml::encode(CHtml::value($model, 'depth_015'))."],
                    ['0.16', ".CHtml::encode(CHtml::value($model, 'depth_016'))."],
                    ['0.17', ".CHtml::encode(CHtml::value($model, 'depth_017'))."],
                    ['0.18', ".CHtml::encode(CHtml::value($model, 'depth_018'))."],
                    ['0.19', ".CHtml::encode(CHtml::value($model, 'depth_019'))."],
                    ['0.20', ".CHtml::encode(CHtml::value($model, 'depth_020'))."],
                    ['0.25', ".CHtml::encode(CHtml::value($model, 'depth_025'))."],
                    ['0.30', ".CHtml::encode(CHtml::value($model, 'depth_030'))."],
                    ['0.35', ".CHtml::encode(CHtml::value($model, 'depth_035'))."],
                    ['0.40', ".CHtml::encode(CHtml::value($model, 'depth_040'))."]
                ]);

                var options = {
                  backgroundColor: 'transparent',
                  legend: {position:'right'},
                  chartArea: {width: 990, height: 350},
                  title: 'Nitriding Graph',
                  hAxis: {title: 'Depth', titleTextStyle: {color: '#333'}},
                  vAxis: {title: 'HV', minValue: 0, count: 12, gridlines: { count: 15 }}
                };

                var chart = new google.visualization.LineChart(document.getElementById('chart_div'));
                chart.draw(data, options);
            }
    ", 2);
?>

<?php
$this->breadcrumbs = array(
	'Nitriding Lots'=>array('admin'),
	$model->id,
);

$this->menu = array(
	array('label'=>'Create NitridingLot', 'url'=>array('create')),
	array('label'=>'Update NitridingLot', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage NitridingLot', 'url'=>array('admin')),
);
?>

<h1>View NitridingLot #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		// 'id',
		// 'cn_ordinal',
		// 'cn_month',
		// 'cn_year',
        array(
            'label' => 'Nitriding LOT #',
            'value' =>  $model->getCodeNumber(NitridingLot::CN_CONSTANT),
        ),
		'temperature',
		'lead_time',
//		'surface_hardness_standard',
//		'diffusion_standard',
//		'compound_layer_standard',
//		'case_depth_standard',
//		'surface_hardness_result',
//		'diffusion_result',
//		'compound_layer_result',
//		'case_depth_result',            
		'status',
	),
)); ?>
    
<br />

<table style="background-color: azure;border: 0px solid">
    <tr bgcolor="#d9e0e2">
        <td><strong>Diffusion Photo</strong></td>
        <td><strong>Compound Layer Photo</strong></td>
    </tr>
    <tr>
        <td>
            <?php if (isset($model->filename_diffusion)): ?>
                <?php echo CHtml::image(Yii::app()->baseUrl . '/images/nitridingLot/' . $model->filename_diffusion, '', array('hight'=>'200px','width' => '150px')); ?>
            <?php endif; ?>
        </td>
        <td>
            <?php if (isset($model->filename_compound_layer)): ?>
                <?php echo CHtml::image(Yii::app()->baseUrl . '/images/nitridingLot/' . $model->filename_compound_layer, '', array('hight'=>'200px','width' => '150px')); ?>
            <?php endif; ?>
        </td>
    </tr>
    <tr bgcolor="#e1e9eb">
        <td>
            <?php if (isset($model->filename_diffusion)): ?>
                <?php echo $model->filename_diffusion; ?>
            <?php endif; ?>
        </td>
        <td>
            <?php if (isset($model->filename_compound_layer)): ?>
                <?php echo $model->filename_compound_layer; ?>
            <?php endif; ?>
        </td>
    </tr>
</table>

<table style="background-color: azure;border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="border-bottom: 1px solid; text-align: center">Depth</th>
        <th style="border-bottom: 1px solid; text-align: center">HV 0,1 Kgf</th>
        <th style="border-bottom: 1px solid; text-align: center">Depth</th>
        <th style="border-bottom: 1px solid; text-align: center">HV 0,1 Kgf</th>
    </tr>
    <tr>
        <td style="text-align: center">0.00</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_000'); ?>
        </td>
        <td style="text-align: center">0.15</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_015'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.02</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_002'); ?>
        </td>
        <td style="text-align: center">0.16</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_016'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.04</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_004'); ?>
        </td>
        <td style="text-align: center">0.17</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_017'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.06</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_006'); ?>
        </td>
        <td style="text-align: center">0.18</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_018'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.08</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_008'); ?>
        </td>
        <td style="text-align: center">0.19</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_019'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.10</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_010'); ?>
        </td>
        <td style="text-align: center">0.20</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_020'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.11</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_011'); ?>
        </td>
        <td style="text-align: center">0.25</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_025'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.12</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_012'); ?>
        </td>
        <td style="text-align: center">0.30</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_030'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.13</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_013'); ?>
        </td>
        <td style="text-align: center">0.35</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_035'); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center">0.14</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_014'); ?>
        </td>
        <td style="text-align: center">0.40</td>
        <td style="text-align: right">
            <?php echo CHtml::value($model, 'depth_040'); ?>
        </td>
    </tr>
</table>
<table style="background-color: azure;border: 1px solid">
    <tr style="background-color: skyblue">
        <td style="border-bottom: 1px solid;"></td>        
        <td style="border-bottom: 1px solid;">Standard</td>
        <td style="border-bottom: 1px solid;">Result</td>
    </tr>
    <tr>
        <td style="text-align: center">Surface Hardness</td>
        <td>
           <?php echo CHtml::value($model, 'surface_hardness_standard'); ?>
        </td>
        <td>
           <?php echo CHtml::value($model, 'surface_hardness_result'); ?>
        </td>              
    </tr>
    <tr>
        <td style="text-align: center">Diffusion</td>
        <td>
           <?php echo CHtml::value($model, 'diffusion_standard'); ?>
        </td>
        <td>
           <?php echo CHtml::value($model, 'diffusion_result'); ?>
        </td>              
    </tr>     
    <tr>
        <td style="text-align: center">Compound Layer</td>
        <td>
           <?php echo CHtml::value($model, 'compound_layer_standard'); ?>
        </td>
        <td>
           <?php echo CHtml::value($model, 'compound_layer_result'); ?>
        </td>              
    </tr>     
    <tr>
        <td style="text-align: center">Case Depth</td>
        <td>
           <?php echo CHtml::value($model, 'case_depth_standard'); ?>
        </td>
        <td>
           <?php echo CHtml::value($model, 'case_depth_result'); ?>
        </td>              
    </tr> 
</table>
<div class="completed-left" id="chart_div" style="width: 100%; height: 500px;"></div>
